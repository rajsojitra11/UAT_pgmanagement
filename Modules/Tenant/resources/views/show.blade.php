@extends('layouts.app-tw')
@section('title', __('tenant::message.detail'))
@section('nav-module', 'tenant')
@section('breadcrumb', 'Home > Tenant > View')

@section('pagecss')
<style>
    @media print {
        .no-print { display: none !important; }
    }
</style>
@endsection

@php
    $currency = __('message.common.currency_symbol');
    $money = fn ($value) => $value !== null && $value !== '' ? $currency.number_format((float) $value, 2) : '-';
    $date = fn ($value) => $value ? formatDisplayDate($value) : '-';
    $isActive = strtolower((string) $tenant->status) === 'active';
    $initials = strtoupper(substr(trim((string) ($tenant->name ?? 'T')), 0, 2));
@endphp

@section('content')
<div class="space-y-4">

    {{-- Compact page header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            @can('tenant-list')
            <a href="{{ route('tenant.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 hover:bg-zinc-50 no-print" title="{{ __('message.common.back') }}">
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
            @endcan
            <div class="min-w-0">
                <h1 class="truncate text-lg font-bold text-zinc-900">{{ __('tenant::message.detail') }}</h1>
                <p class="text-xs text-zinc-500">{{ $tenant->name ?? '-' }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 no-print">
            @can('tenant-show')
            <a href="{{ route('tenant.payment-history', $tenant->public_id ?: $tenant->id) }}" class="inline-flex h-8 items-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50">
                <i class="fa-solid fa-receipt mr-1.5"></i>{{ __('tenant::message.payment_history') }}
            </a>
            @endcan
            <button type="button" onclick="window.print()" class="inline-flex h-8 items-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50">
                <i class="fa-solid fa-print mr-1.5"></i>{{ __('tenant::message.print') }}
            </button>
            @can('tenant-edit')
            <a href="{{ route('tenant.edit', $tenant->public_id ?: $tenant->id) }}" class="inline-flex h-8 items-center rounded-md bg-zinc-900 px-3 text-xs font-medium text-white hover:bg-zinc-800">
                <i class="fa-solid fa-pen mr-1.5"></i>{{ __('message.common.edit') }}
            </a>
            @endcan
        </div>
    </div>

    {{-- Profile + key stats --}}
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
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.monthly_rent') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ $money($tenant->monthly_rent) }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.security_deposit') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ $money($tenant->security_deposit) }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('tenant::message.checkin_date') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ $date($tenant->checkin_date) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Compact detail cards --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        {{-- Stay details --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-emerald-50 text-xs text-emerald-600"><i class="fa-solid fa-door-open"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('tenant::message.section_stay_payment') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.pg') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->pg?->pg_name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.room') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->room?->room_no ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.bed_no') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->bed_no ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.checkin_date') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $date($tenant->checkin_date) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.expected_checkout_date') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $date($tenant->expected_checkout_date) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.payment_method') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->payment_method ? ucfirst(str_replace('_', ' ', $tenant->payment_method)) : '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Rent & identity --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-amber-50 text-xs text-amber-600"><i class="fa-solid fa-wallet"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('tenant::message.section_rent_identity') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.monthly_rent') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $money($tenant->monthly_rent) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.security_deposit') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $money($tenant->security_deposit) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.id_proof_type') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->id_proof_type ? ucfirst(str_replace('_', ' ', $tenant->id_proof_type)) : '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.id_proof_number') }}</dt>
                    <dd class="break-all text-right font-medium text-zinc-900">{{ $tenant->id_proof_number ?? '-' }}</dd>
                </div>
                @if ($tenant->id_proof_file)
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.id_proof_file') }}</dt>
                    <dd class="text-right">
                        <a href="{{ Storage::url($tenant->id_proof_file) }}" target="_blank" class="inline-flex items-center gap-1 rounded-md border border-zinc-200 bg-white px-2 py-1 text-[11px] font-medium text-zinc-700 hover:bg-zinc-50">
                            <i class="fa-solid fa-file-arrow-down text-[10px]"></i>{{ __('message.common.view') }}
                        </a>
                    </dd>
                </div>
                @endif
            </dl>
        </div>

        {{-- Personal info --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-blue-50 text-xs text-blue-600"><i class="fa-solid fa-user"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('tenant::message.personal_details') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.date_of_birth') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $date($tenant->date_of_birth) }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.gender') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->gender ? ucfirst($tenant->gender) : '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.occupation') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->occupation ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.email') }}</dt>
                    <dd class="break-all text-right font-medium text-zinc-900">{{ $tenant->email ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.mobile') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->phone ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Emergency contact & address --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm lg:col-span-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-rose-50 text-xs text-rose-600"><i class="fa-solid fa-location-dot"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('tenant::message.section_emergency_address') }}</h3>
            </div>
            <dl class="mt-3 grid grid-cols-1 gap-x-6 gap-y-1 text-sm sm:grid-cols-2">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.emergency_contact_name') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->emergency_contact_name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.emergency_relation') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->emergency_relation ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.emergency_contact_number') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->emergency_contact_number ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.permanent_state') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->permanentState?->name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.permanent_city') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->permanentCity?->name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 sm:col-span-2">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.permanent_address') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->permanent_address ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3 sm:col-span-2">
                    <dt class="shrink-0 text-zinc-500">{{ __('tenant::message.additional_notes') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->additional_notes ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Record info --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-zinc-100 text-xs text-zinc-600"><i class="fa-solid fa-clock-rotate-left"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('message.common.record_details') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.created_at') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->created_at ? $tenant->created_at->format('d-m-Y H:i') : '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.created_by') }}</dt>
                    <dd class="break-all text-right font-medium text-zinc-900">{{ $tenant->createdBy?->email ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.updated_at') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $tenant->updated_at ? $tenant->updated_at->format('d-m-Y H:i') : '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.updated_by') }}</dt>
                    <dd class="break-all text-right font-medium text-zinc-900">{{ $tenant->updatedBy?->email ?? '-' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
