/**
 * erp-select2.js
 *
 * Centralized Select2 rollout for every module page.
 *
 * It upgrades native <select> elements that are not already managed by the
 * custom ERP searchable select (initErpSelect / erpSearchSelect / cascade
 * engine) or by Select2 itself. New selects added later (modals, repeater
 * rows, dynamic fields) are picked up through a MutationObserver.
 *
 * Opt a <select> out with: data-no-select2
 */
(function () {
    'use strict';

    var INIT_DELAY = 300;

    function isExcluded(el) {
        if (!el || el.tagName !== 'SELECT') return true;
        if (el.disabled) return true;
        if (el.hasAttribute('data-no-select2')) return true;
        if (el.classList.contains('select2-hidden-accessible')) return true;
        if (el._erpSelectWrapper || el._erpSelectInst || el._erpSelectDropdown) return true;
        if (el.getAttribute('data-fresh-prefetch')) return true; // ERP autocascade owns this
        if (el.hidden) return true;
        if (el.classList.contains('hidden')) return true;
        if (el.style && el.style.display === 'none') return true;
        if (window.jQuery && window.jQuery(el).data('select2')) return true;
        return false;
    }

    function placeholderFor(el) {
        var ph = el.getAttribute('data-placeholder');
        if (ph) return ph;
        if (el.options && el.options.length) {
            var first = el.options[0];
            if (!first.value && first.textContent.trim() !== '') {
                return first.textContent.trim();
            }
        }
        return null;
    }

    function initSelect(el) {
        if (isExcluded(el)) return;

        var $ = window.jQuery;
        if (!$ || !$.fn || !$.fn.select2) return;

        var hasEmpty = false;
        for (var i = 0; i < el.options.length; i++) {
            if (!el.options[i].value) {
                hasEmpty = true;
                break;
            }
        }

        var placeholder = placeholderFor(el);
        var opts = {
            width: '100%',
            allowClear: !el.required && hasEmpty && !!placeholder
        };

        if (placeholder) opts.placeholder = placeholder;
        if (el.multiple) opts.closeOnSelect = false;

        try {
            $(el).select2(opts);
        } catch (e) {
            /* Leave the native select untouched if Select2 rejects it. */
        }
    }

    function initAll(container) {
        var root = container || document;
        var selects = root.querySelectorAll ? root.querySelectorAll('select') : [];
        for (var i = 0; i < selects.length; i++) initSelect(selects[i]);
        if (root.tagName === 'SELECT') initSelect(root);
    }

    var observer = null;

    function startObserver() {
        if (observer || !window.MutationObserver || !document.body) return;

        observer = new MutationObserver(function (mutations) {
            var found = false;

            for (var i = 0; i < mutations.length && !found; i++) {
                var m = mutations[i];
                if (m.type !== 'childList') continue;

                for (var j = 0; j < m.addedNodes.length; j++) {
                    var node = m.addedNodes[j];
                    if (node.nodeType !== 1) continue;
                    if (node.tagName === 'SELECT' ||
                        (node.querySelector && node.querySelector('select'))) {
                        found = true;
                        break;
                    }
                }
            }

            if (found) {
                window.setTimeout(function () { initAll(document); }, 30);
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    function boot() {
        window.setTimeout(function () {
            initAll(document);
            startObserver();
        }, INIT_DELAY);
    }

    // Programmatic jQuery .val() updates (common in edit modals) must refresh
    // the visible Select2 selection. Only acts on selects already enhanced.
    function installValSync() {
        var $ = window.jQuery;
        if (!$ || !$.fn || $.fn.__erpSelect2ValSync) return;

        var originalVal = $.fn.val;

        $.fn.val = function () {
            var result = originalVal.apply(this, arguments);

            if (arguments.length > 0) {
                this.each(function () {
                    if (this.tagName === 'SELECT' && $(this).data('select2')) {
                        $(this).trigger('change.select2');
                    }
                });
            }

            return result;
        };

        $.fn.val.__erpSelect2ValSync = true;
    }

    installValSync();

    function syncReset(form) {
        if (!window.jQuery) return;
        var $ = window.jQuery;

        window.setTimeout(function () {
            $(form).find('select.select2-hidden-accessible').each(function () {
                $(this).trigger('change.select2');
            });
        }, 0);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    // Keep Select2's visible value in sync with native form resets.
    document.addEventListener('reset', function (e) {
        if (e.target && e.target.tagName === 'FORM') syncReset(e.target);
    }, true);

    // Catch selects rendered by late-loading partials.
    window.addEventListener('load', function () {
        window.setTimeout(function () { initAll(document); }, 0);
    });

    window.initErpSelect2 = initAll;
})();
