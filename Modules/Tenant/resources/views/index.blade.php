@extends('layouts.app-tw')
@section('title', __('tenant::message.tenant_master'))
@section('nav-module', 'tenant')
@section('breadcrumb', 'Home > Tenant')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold text-zinc-900">{{ __('tenant::message.list') }}</h1>
    </div>
    <div class="flex items-center gap-2">
        @can('tenant-create')
        <a href="{{ route('tenant.create') }}" class="h-9 px-4 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 whitespace-nowrap inline-flex items-center">
            <i class="fa-solid fa-plus mr-1.5 text-xs"></i> {{ __('message.common.addNew') }}
        </a>
        @endcan
    </div>
</div>

{{-- Filter Bar --}}
<form id="filter_form" class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm mb-4" onsubmit="return false;">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:items-end">
        <div class="lg:col-span-4">
            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('message.common.search') }}</label>
            <div class="flex h-9 rounded-md border border-zinc-200 bg-white focus-within:ring-2 focus-within:ring-zinc-900 focus-within:ring-offset-2 overflow-hidden">
                <span class="inline-flex items-center px-3 bg-zinc-50 border-r border-zinc-200 text-zinc-400 text-xs"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="filterSearch" name="filter_search" placeholder="{{ __('tenant::message.search_placeholder') }}" class="flex-1 min-w-0 bg-transparent px-3 text-sm text-zinc-700 placeholder:text-zinc-400 focus:outline-none">
            </div>
        </div>
        <div class="lg:col-span-4">
            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('tenant::message.room') }}</label>
            <select id="filterRoom" name="filter_room"
                    class="w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-700 focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500">
                <option value="">{{ __('message.common.all') }}</option>
                @foreach ($roomList as $room)
                <option value="{{ $room->id }}">{{ $room->room_no }}@if ($room->pg) ({{ $room->pg->pg_name }})@endif</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-4 flex items-center gap-2 justify-end lg:col-start-9">
            <button type="button" class="search h-9 px-4 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800">{{ __('tenant::message.apply') }}</button>
            <button type="button" class="reset h-9 px-3 rounded-md border border-zinc-200 bg-white text-sm text-zinc-500 hover:bg-zinc-50">{{ __('tenant::message.reset') }}</button>
        </div>
    </div>
</form>

{{-- DataTable Card --}}
<div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
    <div class="p-4 overflow-x-auto">
        <table id="table" class="display responsive nowrap w-full">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('tenant::message.full_name') }}</th>
                    <th>{{ __('tenant::message.pg') }}</th>
                    <th>{{ __('tenant::message.room') }}</th>
                    <th>{{ __('tenant::message.checkin_date') }}</th>
                    <th>{{ __('tenant::message.monthly_rent') }}</th>
                    <th>{{ __('tenant::message.phone') }}</th>
                    <th>{{ __('message.common.status') }}</th>
                    <th>{{ __('message.common.action') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

{{-- View Modal --}}
<div id="viewModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 erp-inline-modal-close"></div>
    <div class="relative flex items-center justify-center min-h-screen p-4">
        <div class="relative w-full max-w-3xl rounded-xl border border-zinc-200 bg-white shadow-xl">
            <div class="flex items-center justify-between p-4 border-b border-zinc-200">
                <h3 class="text-lg font-semibold text-zinc-900" id="viewModalTitle">{{ __('tenant::message.tenant') }}</h3>
                <button type="button" class="text-zinc-400 hover:text-zinc-600 erp-inline-modal-close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="max-h-[70vh] overflow-y-auto">
                {{-- Profile header --}}
                <div class="border-b border-zinc-200">
                    <div class="h-20 bg-gradient-to-r from-zinc-900 via-zinc-800 to-zinc-700"></div>
                    <div class="px-5 pb-5 -mt-9">
                        <div class="flex items-end justify-between gap-3">
                            <div class="flex min-w-0 items-end gap-3">
                                <div class="h-16 w-16 shrink-0 rounded-2xl bg-white p-1 shadow">
                                    <div id="view_avatar" class="flex h-full w-full items-center justify-center rounded-xl bg-zinc-900 text-lg font-bold text-white">-</div>
                                </div>
                                <div class="min-w-0 pb-1">
                                    <p id="view_name" class="truncate text-base font-bold text-zinc-900">-</p>
                                    <p id="view_email" class="truncate text-xs text-zinc-500">-</p>
                                </div>
                            </div>
                            <span id="view_status" class="inline-flex shrink-0 items-center rounded-full border border-zinc-200 bg-zinc-50 px-2.5 py-1 text-xs font-medium text-zinc-600">-</span>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-zinc-500">
                            <span class="inline-flex items-center"><i class="fa-solid fa-phone mr-1.5"></i><span id="view_phone">-</span></span>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 p-5">
                    {{-- Assignment --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50/60 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ __('tenant::message.pg') }}</p>
                            <p class="mt-1 text-sm font-semibold text-zinc-900" id="view_pg">-</p>
                        </div>
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50/60 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ __('tenant::message.room') }}</p>
                            <p class="mt-1 text-sm font-semibold text-zinc-900" id="view_room">-</p>
                        </div>
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50/60 p-3">
                            <p class="text-xs font-medium uppercase tracking-wide text-zinc-500">{{ __('tenant::message.bed_no') }}</p>
                            <p class="mt-1 text-sm font-semibold text-zinc-900" id="view_bed_no">-</p>
                        </div>
                    </div>

                    {{-- Stay & Payment --}}
                    <div>
                        <h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('tenant::message.section_stay_payment') }}</h4>
                        <dl class="divide-y divide-zinc-100 text-sm">
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.checkin_date') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_checkin">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.expected_checkout_date') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_checkout">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.monthly_rent') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_rent">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.security_deposit') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_deposit">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.payment_method') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_payment_method">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.id_proof_type') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_id_proof_type">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.id_proof_number') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_id_proof_number">-</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Personal --}}
                    <div>
                        <h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('tenant::message.section_pg_personal') }}</h4>
                        <dl class="divide-y divide-zinc-100 text-sm">
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.gender') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_gender">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.date_of_birth') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_dob">-</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('tenant::message.occupation') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_occupation">-</dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Address --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('tenant::message.permanent_address') }}</h4>
                            <p class="text-sm text-zinc-900" id="view_address">-</p>
                        </div>
                        <div>
                            <h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('tenant::message.additional_notes') }}</h4>
                            <p class="text-sm text-zinc-900" id="view_notes">-</p>
                        </div>
                    </div>

                    {{-- Record --}}
                    <div>
                        <h4 class="mb-1 text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ __('message.common.record_details') }}</h4>
                        <dl class="divide-y divide-zinc-100 text-sm">
                            <div class="flex items-center justify-between gap-3 py-2">
                                <dt class="text-zinc-500">{{ __('message.common.created_at') }}</dt>
                                <dd class="text-right font-medium text-zinc-900" id="view_created_at">-</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 p-4 border-t border-zinc-200">
                <button type="button" class="h-9 px-4 rounded-md border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 whitespace-nowrap inline-flex items-center erp-inline-modal-close">
                    {{ __('message.common.close') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('pagescript')
<script>
    'use strict';
    window.URL_ROUTE = "{{ route('tenant.index') }}";
    var currencySymbol = @json(__('message.common.currency_symbol'));

    function formatMoney(value) {
        return (value === null || value === undefined || value === '') ? '-' : currencySymbol + Number(value).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    var table = '';

    $(function() {
        table = initErpTable('#table', {
            ajax: {
                url: window.URL_ROUTE,
                data: function (d) {
                    d.filter_search = $('#filterSearch').val();
                    d.filter_room = $('#filterRoom').val();
                }
            },
            processing: true,
            serverSide: true,
            scrollX: true,
            aLengthMenu: [
                [15, 30, 50, 100, -1],
                [15, 30, 50, 100, "All"]
            ],
            order: [[0, 'desc']],
            columns: [
                { data: 'id', render: function(data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; }, orderable: false, width: '50px' },
                { data: 'name', name: 'name', render: function(data) { return data || '—'; } },
                { data: 'pg_name', name: 'pg_name', orderable: false, searchable: false },
                { data: 'room_no', name: 'room_no', orderable: false, searchable: false },
                { data: 'checkin_date', name: 'checkin_date', render: function(data) { return window.erpDate ? window.erpDate(data) : (data || '-'); } },
                { data: 'monthly_rent', name: 'monthly_rent', render: function(data) { return formatMoney(data); } },
                { data: 'phone', name: 'phone' },
                { data: 'status', name: 'status', render: function(data) { return data ? data.charAt(0).toUpperCase() + data.slice(1) : '-'; } },
                { data: 'action', name: 'action', orderable: false, sortable: false, width: '160px' }
            ]
        });

        $(document).on('click', '#filter_form .search', function() {
            table.ajax.reload();
        });

        $(document).on('click', '#filter_form .reset', function() {
            $('#filter_form')[0].reset();
            $('#filter_form').find('select').each(function () {
                if (this._erpSelectInst) this._erpSelectInst.setValue('');
            });
            table.ajax.reload();
        });
    });

    $(document).on('click', '.erp-inline-modal-close', function(e) {
        e.preventDefault();
        resetViewModal();
    });

    function resetViewModal() {
        $('#viewModal').addClass('hidden');
    }

    $(document).on('click', '.view', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        var url = "{{ route('tenant.show', ':id') }}".replace(':id', id);
        $.ajax({
            type: "GET",
            url: url,
            dataType: 'json',
            success: function(response) {
                if (response.status_code == 200) {
                    var d = response.result;
                    var viewName = (d.name || '').trim();
                    $('#view_avatar').text(viewName ? viewName.substring(0, 2).toUpperCase() : '-');
                    $('#view_name').text(d.name || '-');
                    $('#view_email').text(d.email || '-');
                    $('#view_phone').text(d.phone || '-');
                    $('#view_pg').text(d.pg ? d.pg.pg_name : '-');
                    $('#view_room').text(d.room ? d.room.room_no : '-');
                    $('#view_bed_no').text(d.bed_no || '-');
                    $('#view_checkin').text(window.erpDate ? window.erpDate(d.checkin_date) : (d.checkin_date || '-'));
                    $('#view_checkout').text(window.erpDate ? window.erpDate(d.expected_checkout_date) : (d.expected_checkout_date || '-'));
                    $('#view_rent').text(formatMoney(d.monthly_rent));
                    $('#view_deposit').text(formatMoney(d.security_deposit));
                    $('#view_payment_method').text(d.payment_method || '-');
                    $('#view_id_proof_type').text(d.id_proof_type || '-');
                    $('#view_id_proof_number').text(d.id_proof_number || '-');
                    $('#view_gender').text(d.gender || '-');
                    $('#view_dob').text(window.erpDate ? window.erpDate(d.date_of_birth) : (d.date_of_birth || '-'));
                    $('#view_occupation').text(d.occupation || '-');
                    $('#view_address').text(d.permanent_address || '-');
                    $('#view_notes').text(d.additional_notes || '-');
                    var viewStatus = d.status ? d.status.toString() : '';
                    $('#view_status')
                        .text(viewStatus ? viewStatus.charAt(0).toUpperCase() + viewStatus.slice(1) : '-')
                        .removeClass('border-emerald-200 bg-emerald-50 text-emerald-700 border-zinc-200 bg-zinc-50 text-zinc-600')
                        .addClass(viewStatus.toLowerCase() === 'active' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-zinc-200 bg-zinc-50 text-zinc-600');
                    $('#view_created_at').text(window.erpDate ? window.erpDate(d.created_at) : (d.created_at || '-'));
                    $('#viewModal').removeClass('hidden');
                } else {
                    erpToast({ title: 'Error', message: response.message || 'Something went wrong', type: 'error' });
                }
            }
        });
    });
</script>
@endsection
