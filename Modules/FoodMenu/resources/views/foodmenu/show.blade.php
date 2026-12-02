@extends('layouts.app-tw')
@section('title', __('foodmenu::message.view_foodmenu'))
@section('nav-module', 'foodmenu')
@section('breadcrumb', 'Home > Food Menu > View')

@section('pagecss')
<style>
    @media print {
        .no-print { display: none !important; }
    }
</style>
@endsection

@section('content')
@php
    $weekDays = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
    $mealTimes = ['breakfast','lunch','dinner'];
    $mealIcons = ['breakfast' => 'fa-mug-hot', 'lunch' => 'fa-bowl-food', 'dinner' => 'fa-moon'];
    $mealColors = ['breakfast' => 'text-amber-600', 'lunch' => 'text-emerald-600', 'dinner' => 'text-blue-600'];
    $items = $foodMenu->items->sortBy([['day','asc'],['meal_time','asc'],['sort_order','asc']]);
    $totalItems = $items->count();
    $mealCounts = collect($mealTimes)->mapWithKeys(fn ($meal) => [$meal => $items->where('meal_time', $meal)->count()]);
    $isSpecial = $foodMenu->menu_type === 'special';
    $menuDate = $isSpecial ? $foodMenu->special_date : $foodMenu->week_start_date;
    $isActive = strtolower((string) $foodMenu->status) === 'active';
@endphp
<div class="space-y-4">

    {{-- Compact page header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            @can('foodmenu-list')
            <a href="{{ route('foodmenu.index') }}" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-zinc-200 bg-white text-zinc-500 hover:bg-zinc-50 no-print" title="{{ __('message.common.back') }}">
                <i class="fa-solid fa-arrow-left text-xs"></i>
            </a>
            @endcan
            <div class="min-w-0">
                <h1 class="truncate text-lg font-bold text-zinc-900">{{ __('foodmenu::message.view_foodmenu') }}</h1>
                <p class="truncate text-xs text-zinc-500">{{ $foodMenu->title }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 no-print">
            <button type="button" onclick="window.print()" class="inline-flex h-8 items-center rounded-md border border-zinc-200 bg-white px-2.5 text-xs font-medium text-zinc-700 hover:bg-zinc-50">
                <i class="fa-solid fa-print mr-1.5"></i>{{ __('foodmenu::message.print') }}
            </button>
            @can('foodmenu-edit')
            <a href="{{ route('foodmenu.edit', $foodMenu->public_id ?: $foodMenu->id) }}" class="inline-flex h-8 items-center rounded-md bg-zinc-900 px-3 text-xs font-medium text-white hover:bg-zinc-800">
                <i class="fa-solid fa-pen mr-1.5"></i>{{ __('message.common.edit') }}
            </a>
            @endcan
        </div>
    </div>

    {{-- Summary --}}
    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-zinc-900 text-lg text-white">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="truncate text-base font-bold text-zinc-900">{{ $foodMenu->title }}</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2 py-0.5 text-[11px] font-medium {{ $isActive ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-zinc-200 bg-zinc-50 text-zinc-600' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-zinc-400' }}"></span>
                            {{ $foodMenu->status ? ucfirst($foodMenu->status) : '-' }}
                        </span>
                    </div>
                    <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-zinc-500">
                        <span class="inline-flex items-center"><i class="fa-solid fa-building mr-1"></i>{{ $foodMenu->pg?->pg_name ?? '-' }}</span>
                        <span class="inline-flex items-center"><i class="fa-regular fa-calendar mr-1"></i>{{ formatDisplayDate($menuDate) }}</span>
                    </div>
                </div>
            </div>
            <div class="grid shrink-0 grid-cols-3 divide-x divide-zinc-200 rounded-lg border border-zinc-200 bg-zinc-50">
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('foodmenu::message.menu_type') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ $foodMenu->menu_type ? ucfirst($foodMenu->menu_type) : '-' }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('foodmenu::message.menu_date') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ formatDisplayDate($menuDate) }}</p>
                </div>
                <div class="px-3 py-2">
                    <p class="text-[10px] uppercase tracking-wide text-zinc-500">{{ __('foodmenu::message.items') }}</p>
                    <p class="mt-0.5 whitespace-nowrap text-sm font-bold text-zinc-900">{{ $totalItems }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Compact detail cards --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">

        {{-- Menu information --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-emerald-50 text-xs text-emerald-600"><i class="fa-solid fa-list"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.foodmenu_detail') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('foodmenu::message.title') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $foodMenu->title }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('foodmenu::message.pg') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $foodMenu->pg?->pg_name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('foodmenu::message.menu_type') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $isSpecial ? __('foodmenu::message.special') : __('foodmenu::message.weekly') }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ $isSpecial ? __('foodmenu::message.special_date') : __('foodmenu::message.week_start_date') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ formatDisplayDate($menuDate) }}</dd>
                </div>
            </dl>
        </div>

        {{-- Record information --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-zinc-100 text-xs text-zinc-600"><i class="fa-solid fa-clock-rotate-left"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('message.common.record_details') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.created_by') }}</dt>
                    <dd class="break-all text-right font-medium text-zinc-900">{{ $foodMenu->user?->name ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.created_at') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $foodMenu->created_at ? $foodMenu->created_at->format('d-m-Y H:i') : '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="shrink-0 text-zinc-500">{{ __('message.common.updated_at') }}</dt>
                    <dd class="text-right font-medium text-zinc-900">{{ $foodMenu->updated_at ? $foodMenu->updated_at->format('d-m-Y H:i') : '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Meal summary --}}
        <div class="rounded-lg border border-zinc-200 bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-amber-50 text-xs text-amber-600"><i class="fa-solid fa-bowl-food"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.meal_summary') }}</h3>
            </div>
            <dl class="mt-3 space-y-2 text-sm">
                @foreach ($mealTimes as $meal)
                <div class="flex items-center justify-between gap-3">
                    <dt class="inline-flex items-center text-zinc-500"><i class="fa-solid {{ $mealIcons[$meal] }} mr-2 text-xs {{ $mealColors[$meal] }}"></i>{{ __('foodmenu::message.'.$meal) }}</dt>
                    <dd class="inline-flex items-center justify-center rounded-full border border-zinc-200 bg-zinc-50 px-2 py-0.5 text-xs font-semibold text-zinc-700">{{ $mealCounts[$meal] }}</dd>
                </div>
                @endforeach
            </dl>
        </div>
    </div>

    {{-- Menu items --}}
    <div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-200 px-4 py-3">
            <div class="flex items-center gap-2">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-md bg-amber-50 text-xs text-amber-600"><i class="fa-solid fa-utensils"></i></span>
                <h3 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.items') }}</h3>
                <span class="inline-flex items-center rounded-full bg-zinc-100 px-2 py-0.5 text-[11px] font-medium text-zinc-600">{{ $totalItems }}</span>
            </div>
            <span class="text-xs text-zinc-500">{{ $isSpecial ? __('foodmenu::message.special') : __('foodmenu::message.weekly') }}</span>
        </div>
        <div class="p-4">
            @if($items->isEmpty())
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-zinc-100 text-zinc-400"><i class="fa-solid fa-utensils"></i></span>
                    <p class="mt-2 text-sm text-zinc-500">{{ __('foodmenu::message.no_items') }}</p>
                </div>
            @elseif($isSpecial)
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    @foreach($mealTimes as $meal)
                        <div class="rounded-lg border border-zinc-200">
                            <div class="flex items-center justify-between gap-2 border-b border-zinc-100 bg-zinc-50 px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid {{ $mealIcons[$meal] }} text-xs {{ $mealColors[$meal] }}"></i>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-zinc-600">{{ __('foodmenu::message.'.$meal) }}</p>
                                </div>
                                <span class="inline-flex items-center justify-center rounded-full border border-zinc-200 bg-white px-2 py-0.5 text-[11px] font-semibold text-zinc-600">{{ $mealCounts[$meal] }}</span>
                            </div>
                            <div class="space-y-2 p-3">
                                @forelse($items->where('meal_time',$meal) as $item)
                                    <div>
                                        <p class="text-sm font-medium text-zinc-900">{{ $item->item_name }}</p>
                                        @if($item->description)
                                            <p class="text-xs text-zinc-500">{{ $item->description }}</p>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-sm text-zinc-400">-</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-zinc-200 text-left text-zinc-500">
                                <th class="py-2 pr-3 font-medium">{{ __('foodmenu::message.day') }}</th>
                                @foreach($mealTimes as $meal)
                                    <th class="py-2 px-2 font-medium">
                                        <span class="inline-flex items-center"><i class="fa-solid {{ $mealIcons[$meal] }} mr-1.5 text-xs {{ $mealColors[$meal] }}"></i>{{ __('foodmenu::message.'.$meal) }}</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($weekDays as $day)
                            <tr class="border-b border-zinc-100 align-top">
                                <td class="whitespace-nowrap py-2 pr-3 font-medium text-zinc-700">{{ __('foodmenu::message.'.$day) }}</td>
                                @foreach($mealTimes as $meal)
                                    @php $cell = $items->where('day',$day)->where('meal_time',$meal); @endphp
                                    <td class="py-2 px-2">
                                        @forelse($cell as $item)
                                            <div class="mb-1.5">
                                                <span class="inline-flex rounded-md bg-zinc-100 px-2 py-0.5 text-xs text-zinc-700">{{ $item->item_name }}</span>
                                                @if($item->description)
                                                    <div class="mt-0.5 text-[11px] text-zinc-500">{{ $item->description }}</div>
                                                @endif
                                            </div>
                                        @empty
                                            <span class="text-zinc-400">-</span>
                                        @endforelse
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
