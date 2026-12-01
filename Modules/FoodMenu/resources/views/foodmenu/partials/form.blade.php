@php
    $isEdit = isset($foodMenu);
    $menuType = old('menu_type', $foodMenu->menu_type ?? 'weekly');
    $weekDays = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
    $mealTimes = ['breakfast','lunch','dinner'];
    $items = $isEdit ? $foodMenu->items->map(fn($i)=>['id'=>$i->id,'day'=>$i->day,'meal_time'=>$i->meal_time,'item_name'=>$i->item_name,'description'=>$i->description])->values()->all() : [];
@endphp

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('foodmenu::message.pg') }} <span class="text-red-500">*</span></label>
            <select name="pg_id" id="pg_id" required class="h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2">
                <option value="">{{ __('message.common.select') }}</option>
                @foreach($pgList as $pg)
                    <option value="{{ $pg->id }}" @selected((string)old('pg_id', $foodMenu->pg_id ?? '') === (string)$pg->id)>{{ $pg->pg_name }}</option>
                @endforeach
            </select>
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_pg_id"></div>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('foodmenu::message.title') }} <span class="text-red-500">*</span></label>
            <input type="text" name="title" id="title" required value="{{ old('title', $foodMenu->title ?? '') }}" class="h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2" placeholder="{{ __('foodmenu::message.enter_title') }}">
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_title"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('foodmenu::message.menu_type') }} <span class="text-red-500">*</span></label>
            <div class="flex items-center gap-4 h-9">
                <label class="inline-flex items-center gap-2 text-sm text-zinc-700"><input type="radio" name="menu_type" value="weekly" class="menu-type-radio" @checked($menuType==='weekly')> {{ __('foodmenu::message.weekly') }}</label>
                <label class="inline-flex items-center gap-2 text-sm text-zinc-700"><input type="radio" name="menu_type" value="special" class="menu-type-radio" @checked($menuType==='special')> {{ __('foodmenu::message.special') }}</label>
            </div>
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_menu_type"></div>
        </div>
        <div id="week_start_date_field" class="{{ $menuType==='special' ? 'hidden' : '' }}">
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('foodmenu::message.week_start_date') }} <span class="text-red-500">*</span></label>
            <input type="text" name="week_start_date" id="week_start_date" value="{{ old('week_start_date', isset($foodMenu?->week_start_date) ? formatDisplayDate($foodMenu->week_start_date) : '') }}" class="h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 text-sm flatpickr-date focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2" placeholder="DD-MM-YYYY" autocomplete="off">
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_week_start_date"></div>
        </div>
        <div id="special_date_field" class="{{ $menuType==='special' ? '' : 'hidden' }}">
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('foodmenu::message.special_date') }} <span class="text-red-500">*</span></label>
            <input type="text" name="special_date" id="special_date" value="{{ old('special_date', isset($foodMenu?->special_date) ? formatDisplayDate($foodMenu->special_date) : '') }}" class="h-9 w-full rounded-md border border-zinc-200 bg-transparent px-3 text-sm flatpickr-date focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2" placeholder="DD-MM-YYYY" autocomplete="off">
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_special_date"></div>
        </div>
        <div>
            <label class="block text-sm font-medium text-zinc-700 mb-1.5">{{ __('message.common.status') }}</label>
            <select name="status" id="status" class="h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2">
                <option value="active" @selected(old('status', $foodMenu->status ?? 'active')==='active')>{{ __('message.common.active') }}</option>
                <option value="inactive" @selected(old('status', $foodMenu->status ?? 'active')==='inactive')>{{ __('message.common.inactive') }}</option>
            </select>
            <div class="mt-1 text-xs text-red-500 erp-field-error" id="error_status"></div>
        </div>
    </div>

    <div class="rounded-lg border border-zinc-200">
        <div class="px-4 py-3 border-b border-zinc-200 bg-zinc-50 flex items-center justify-between">
            <h6 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.items') }}</h6>
            <p class="text-xs text-zinc-500">{{ __('foodmenu::message.items_help') }}</p>
        </div>
        <div class="p-4 space-y-4">
            <div id="weekly_items_section" class="{{ $menuType==='special' ? 'hidden' : '' }} space-y-3">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="text-left text-zinc-500 border-b border-zinc-200">
                                <th class="py-2 pr-3 font-medium w-28">{{ __('foodmenu::message.day') }}</th>
                                @foreach($mealTimes as $meal)
                                    <th class="py-2 px-2 font-medium">{{ __('foodmenu::message.'.$meal) }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($weekDays as $day)
                                <tr class="border-b border-zinc-100 align-top">
                                    <td class="py-2 pr-3 font-medium text-zinc-700">{{ __('foodmenu::message.'.$day) }}</td>
                                    @foreach($mealTimes as $meal)
                                        <td class="py-2 px-2">
                                            <div class="fm-col rounded-md border border-zinc-200 bg-zinc-50 p-2" data-section="week_items" data-prefix="week_items[{{ $day }}][{{ $meal }}]">
                                                <div class="fm-chips flex flex-wrap gap-1.5 mb-2 min-h-6"></div>
                                                <div class="flex gap-1">
                                                    <input type="text" class="fm-item-input h-8 w-full rounded-md border border-zinc-200 bg-white px-2 text-xs focus:outline-none focus:ring-1 focus:ring-zinc-900" placeholder="{{ __('foodmenu::message.enter_item_name') }}">
                                                    <button type="button" class="fm-item-add h-8 w-8 shrink-0 rounded-md bg-zinc-900 text-white hover:bg-zinc-800"><i class="fa-solid fa-plus text-[10px]"></i></button>
                                                </div>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="special_items_section" class="{{ $menuType==='special' ? '' : 'hidden' }}">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @foreach($mealTimes as $meal)
                        <div>
                            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.'.$meal) }}</label>
                            <div class="fm-col rounded-md border border-zinc-200 bg-zinc-50 p-2" data-section="special_items" data-prefix="special_items[{{ $meal }}]">
                                <div class="fm-chips flex flex-wrap gap-1.5 mb-2 min-h-6"></div>
                                <div class="flex gap-1">
                                    <input type="text" class="fm-item-input h-8 w-full rounded-md border border-zinc-200 bg-white px-2 text-xs focus:outline-none focus:ring-1 focus:ring-zinc-900" placeholder="{{ __('foodmenu::message.enter_item_name') }}">
                                    <button type="button" class="fm-item-add h-8 w-8 shrink-0 rounded-md bg-zinc-900 text-white hover:bg-zinc-800"><i class="fa-solid fa-plus text-[10px]"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

@push('foodmenu-form-data')
<script>
    window.FOODMENU_INITIAL_ITEMS = @json($items);
    window.FOODMENU_MENU_TYPE = @json($menuType);
</script>
@endpush
