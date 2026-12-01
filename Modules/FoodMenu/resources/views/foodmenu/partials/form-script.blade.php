<script>
function initFoodMenuForm(opts){
    opts = opts || {};
    var $form = $('#foodMenuForm');
    var $btn = $('#saveFoodMenu');

    function initDatePickers(){
        if (typeof flatpickr !== 'function') return;
        var cfg = Object.assign({}, window.APP_FLATPICKR_DATE || { dateFormat: 'Y-m-d', altInput:true, altFormat: window.APP_DATE_FORMAT || 'd-m-Y', allowInput:true });
        if ($('#week_start_date').length && !$('#week_start_date')[0]._flatpickr) flatpickr('#week_start_date', cfg);
        if ($('#special_date').length && !$('#special_date')[0]._flatpickr) flatpickr('#special_date', cfg);
    }

    function renderCol($col){
        var items = $col.data('items') || [];
        var prefix = $col.data('prefix');
        var $chips = $col.find('.fm-chips').empty();
        $col.find('.fm-hidden').remove();
        items.forEach(function(item, i){
            var $chip = $('<div class="inline-flex items-center gap-1 rounded-md border border-zinc-200 bg-white px-2 py-1 text-xs text-zinc-700"></div>');
            $chip.append($('<span></span>').text(item.item_name));
            $chip.append($('<button type="button" class="text-zinc-400 hover:text-zinc-700"><i class="fa-solid fa-pen text-[10px]"></i></button>').on('click', function(e){ e.preventDefault(); editItem($col,i); }));
            $chip.append($('<button type="button" class="text-zinc-400 hover:text-red-500"><i class="fa-solid fa-xmark"></i></button>').on('click', function(e){ e.preventDefault(); items.splice(i,1); $col.data('items',items); renderCol($col); }));
            $chips.append($chip);
        });
        items.forEach(function(item,i){
            if(item.id){ $('<input type="hidden" class="fm-hidden">').attr('name', prefix+'['+i+'][id]').val(item.id).appendTo($col); }
            $('<input type="hidden" class="fm-hidden">').attr('name', prefix+'['+i+'][item_name]').val(item.item_name).appendTo($col);
            $('<input type="hidden" class="fm-hidden">').attr('name', prefix+'['+i+'][description]').val(item.description || '').appendTo($col);
        });
    }

    function addItem(prefix, item){
        var $col = $('.fm-col[data-prefix="'+prefix+'"]');
        if(!$col.length) return;
        var items = $col.data('items') || [];
        items.push({id:item.id||'', item_name:item.item_name||'', description:item.description||''});
        $col.data('items', items); renderCol($col);
    }

    function editItem($col, i){
        var items=$col.data('items')||[]; var item=items[i];
        var name=prompt(@json(__('foodmenu::message.item_name')), item.item_name||'');
        if(name===null) return; name=name.trim(); if(!name) return;
        var desc=prompt(@json(__('foodmenu::message.description')), item.description||'');
        if(desc===null) desc=item.description||'';
        items[i]={id:item.id||'', item_name:name, description:desc};
        $col.data('items',items); renderCol($col);
    }

    $('.fm-col').each(function(){ $(this).data('items', []); renderCol($(this)); });
    (window.FOODMENU_INITIAL_ITEMS || []).forEach(function(item){
        if(item.day && item.meal_time) addItem('week_items['+item.day+']['+item.meal_time+']', item);
        else if(item.meal_time) addItem('special_items['+item.meal_time+']', item);
    });

    $(document).on('click', '.fm-item-add', function(e){
        e.preventDefault();
        var $col=$(this).closest('.fm-col'); var $input=$col.find('.fm-item-input');
        var text=$input.val().trim(); if(!text) return;
        var items=$col.data('items')||[]; items.push({id:'',item_name:text,description:''});
        $col.data('items',items); renderCol($col); $input.val('').focus();
    });
    $(document).on('keydown','.fm-item-input', function(e){ if(e.key==='Enter'){ e.preventDefault(); $(this).closest('.fm-col').find('.fm-item-add').click(); }});

    $(document).on('change', 'input[name="menu_type"]', function(){
        var special = $(this).val()==='special';
        $('#special_date_field').toggleClass('hidden', !special);
        $('#week_start_date_field').toggleClass('hidden', special);
        $('#special_items_section').toggleClass('hidden', !special);
        $('#weekly_items_section').toggleClass('hidden', special);
    });

    initDatePickers();

    $form.on('submit', function(e){
        e.preventDefault();
        if(typeof validateFormFields==='function'){
            var errs=validateFormFields($form);
            if(errs.length){ if(typeof setButtonError==='function') setButtonError($btn); return; }
        }
        $form.find('.erp-field-error').text('');
        $form.find('.border-red-500').removeClass('border-red-500');
        if(typeof setButtonLoading==='function') setButtonLoading($btn);
        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: new FormData(this),
            processData:false, contentType:false, dataType:'json',
            headers: { 'X-Requested-With':'XMLHttpRequest', 'Accept':'application/json' },
            success: function(res){
                if(res.status_code==200){
                    if(typeof erpToast==='function') erpToast({type:'success', title:'Success', message:res.message});
                    setTimeout(function(){ window.location.href = opts.redirectUrl || @json(route('foodmenu.index')); }, 400);
                } else {
                    if(typeof setButtonError==='function') setButtonError($btn);
                    if(res.errors){
                        $.each(res.errors, function(k,v){ $('#error_'+k.replace(/\./g,'_')).text(Array.isArray(v)?v[0]:v); var $f=$form.find('[name="'+k+'"]'); if($f.length) $f.addClass('border-red-500'); });
                    }
                    if(typeof showFormError==='function' && res.message) showFormError($form,res.message);
                }
            },
            error: function(xhr){
                if(typeof setButtonError==='function') setButtonError($btn);
                if(xhr.status===422 && xhr.responseJSON && xhr.responseJSON.errors){
                    $.each(xhr.responseJSON.errors, function(k,v){ $('#error_'+k.replace(/\./g,'_')).text(Array.isArray(v)?v[0]:v); var $f=$form.find('[name="'+k+'"]'); if($f.length) $f.addClass('border-red-500'); });
                } else if(typeof showFormError==='function') {
                    showFormError($form, (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong.');
                }
            }
        });
    });
}
</script>
