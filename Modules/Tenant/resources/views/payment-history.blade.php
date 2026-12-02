@extends('layouts.app-tw')
@section('title', __('tenant::message.payment_history'))
@section('nav-module', 'tenant')
@section('breadcrumb', 'Home > Tenant > Payment History')

@php
    $currency = __('message.common.currency_symbol');
    $initials = strtoupper(substr(trim((string) ($tenant->name ?? 'T')), 0, 2));
    $isActive = strtolower((string) $tenant->status) === 'active';
@endphp

@section('content')
<div class="space-y-4">

    {{-- Compact page header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <a href="{{ route('tenant.show', $tenant->public_id ?: $tenant->id) }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 hover:bg-zinc-50" title="{{ __('tenant::message.detail') }}">
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
            <div class="min-w-0">
                <h1 class="truncate text-lg font-bold text-zinc-900">{{ __('tenant::message.payment_history') }}</h1>
                <p class="text-xs text-zinc-500">{{ $tenant->name ?? '-' }}</p>
            </div>
        </div>
        @can('tenant-list')
        <a href="{{ route('tenant.index') }}" class="inline-flex h-8 items-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50">
            <i class="fa-solid fa-list mr-1.5"></i>{{ __('tenant::message.all_tenants') }}
        </a>
        @endcan
    </div>

    {{-- Tenant summary + payment totals --}}
    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-zinc-900 text-lg font-bold text-white">{{ $initials }}</div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="truncate text-base font-bold text-zinc-900">{{ $tenant->name ?? '-' }}</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium {{ $isActive ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-zinc-200 bg-zinc-50 text-zinc-600' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                            {{ $tenant->status ? ucfirst($tenant->status) : '-' }}
                        </span>
                    </div>
                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-zinc-500">
                        <span class="inline-flex items-center"><i class="fa-solid fa-building mr-1"></i>{{ $tenant->pg?->pg_name ?? '-' }}</span>
                        <span class="inline-flex items-center"><i class="fa-solid fa-door-open mr-1"></i>{{ $tenant->room?->room_no ?? '-' }}</span>
                        @if ($tenant->bed_no)
                        <span class="inline-flex items-center"><i class="fa-solid fa-bed mr-1"></i>{{ $tenant->bed_no }}</span>
                        @endif
                        @if ($tenant->email)
                        <span class="inline-flex items-center"><i class="fa-regular fa-envelope mr-1"></i>{{ $tenant->email }}</span>
                        @endif
                        @if ($tenant->phone)
                        <span class="inline-flex items-center"><i class="fa-solid fa-phone mr-1"></i>{{ $tenant->phone }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="grid shrink-0 grid-cols-3 divide-x divide-zinc-200 rounded-lg border border-zinc-200 bg-zinc-50">
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.total_payments') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ number_format($summary['total']) }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.total_paid') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-emerald-600">{{ $currency }}{{ number_format((float) $summary['paid'], 2) }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.pending_amount') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-amber-600">{{ $currency }}{{ number_format((float) $summary['pending'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment records table --}}
    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200 px-4 py-3">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-emerald-50 text-xs text-emerald-600"><i class="fa-solid fa-receipt"></i></span>
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">{{ __('tenant::message.payment_records') }}</h3>
                    <p class="text-[11px] text-zinc-500">{{ __('tenant::message.payment_records_hint') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <label for="filterVerified" class="text-[11px] font-medium uppercase tracking-wide text-zinc-500">{{ __('message.common.status') }}</label>
                <select id="filterVerified" name="filter_verified" data-no-select2 class="h-8 rounded-md border border-zinc-200 bg-white px-2.5 text-xs text-zinc-700 focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500">
                    <option value="">{{ __('message.common.all') }}</option>
                    <option value="verified">{{ __('tenant::message.verified') }}</option>
                    <option value="pending">{{ __('tenant::message.pending') }}</option>
                </select>
            </div>
        </div>
        <div class="p-4 overflow-x-auto">
            <table id="table" class="display responsive nowrap w-full">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('tenant::message.payment_date') }}</th>
                        <th>{{ __('tenant::message.amount') }}</th>
                        <th>{{ __('tenant::message.payment_method') }}</th>
                        <th>{{ __('tenant::message.reference_no') }}</th>
                        <th>{{ __('message.common.status') }}</th>
                        <th>{{ __('tenant::message.remarks') }}</th>
                        <th>{{ __('tenant::message.receipt') }}</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('pagescript')
<script>
    'use strict';
    window.PAYMENT_HISTORY_ROUTE = "{{ route('tenant.payment-history.data', $tenant->public_id ?: $tenant->id) }}";

    $(function() {
        var table = initErpTable('#table', {
            ajax: {
                url: window.PAYMENT_HISTORY_ROUTE,
                data: function (d) {
                    d.filter_verified = $('#filterVerified').val();
                }
            },
            processing: true,
            serverSide: true,
            scrollX: true,
            aLengthMenu: [
                [15, 30, 50, 100, -1],
                [15, 30, 50, 100, "All"]
            ],
            order: [[1, 'desc']],
            columns: [
                { data: 'DT_RowIndex', orderable: false, searchable: false, width: '50px' },
                { data: 'payment_date', name: 'payment_date' },
                { data: 'amount', name: 'amount', className: 'text-right' },
                { data: 'payment_method', name: 'payment_method' },
                { data: 'reference_no', name: 'reference_no' },
                { data: 'status', name: 'verified', orderable: false, searchable: false },
                { data: 'remarks', name: 'remarks', orderable: false, searchable: false },
                { data: 'receipt', name: 'receipt', orderable: false, searchable: false, width: '150px' }
            ]
        });

        $('#filterVerified').on('change', function () {
            table.ajax.reload();
        });
    });
</script>
@endsection
