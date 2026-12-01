@extends('layouts.app-tw')
@section('title', __('foodmenu::message.view_foodmenu'))
@section('nav-module', 'foodmenu')
@section('breadcrumb', 'Home > Food Menu > View')

@section('content')
@php
    $weekDays = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
    $mealTimes = ['breakfast','lunch','dinner'];
    $items = $foodMenu->items->sortBy([['day','asc'],['meal_time','asc'],['sort_order','asc']]);
@endphp
<div class="flex items-center justify-between mb-6">
    <h5 class="text-lg font-semibold text-zinc-900">{{ __('foodmenu::message.view_foodmenu') }}</h5>
    <div class="flex items-center gap-2">
        @can('foodmenu-edit')
        <a href="{{ route('foodmenu.edit', $foodMenu->public_id ?: $foodMenu->id) }}" class="h-9 px-4 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 inline-flex items-center"><i class="fa-solid fa-pen mr-1.5 text-xs"></i>{{ __('message.common.edit') }}</a>
        @endcan
        <a href="{{ route('foodmenu.index') }}" class="h-9 px-4 rounded-md border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 inline-flex items-center"><i class="fa-solid fa-arrow-left mr-1.5 text-xs"></i>{{ __('message.common.back') }}</a>
    </div>
</div>

<div class="space-y-5">
    <div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="px-5 py-3 border-b border-zinc-200"><h6 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.foodmenu_detail') }}</h6></div>
        <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.title') }}</p><p class="font-semibold text-zinc-900">{{ $foodMenu->title }}</p></div>
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.pg') }}</p><p class="text-zinc-900">{{ $foodMenu->pg?->pg_name ?? '-' }}</p></div>
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.menu_type') }}</p><p class="text-zinc-900">{{ $foodMenu->menu_type === 'special' ? __('foodmenu::message.special') : __('foodmenu::message.weekly') }}</p></div>
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ $foodMenu->menu_type === 'special' ? __('foodmenu::message.special_date') : __('foodmenu::message.week_start_date') }}</p><p class="text-zinc-900">{{ formatDisplayDate($foodMenu->menu_type === 'special' ? $foodMenu->special_date : $foodMenu->week_start_date) }}</p></div>
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ __('message.common.status') }}</p><p><span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium border {{ $foodMenu->status === 'active' ? 'text-green-700 bg-green-50 border-green-200' : 'text-zinc-700 bg-zinc-50 border-zinc-200' }}">{{ ucfirst($foodMenu->status ?? '-') }}</span></p></div>
            <div><p class="text-xs font-medium text-zinc-500 mb-1">{{ __('message.common.created_by') }}</p><p class="text-zinc-900">{{ $foodMenu->user?->name ?? '-' }}</p></div>
        </div>
    </div>

    <div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="px-5 py-3 border-b border-zinc-200"><h6 class="text-sm font-semibold text-zinc-900">{{ __('foodmenu::message.items') }}</h6></div>
        <div class="p-5">
            @if($items->isEmpty())
                <p class="text-sm text-zinc-500">{{ __('foodmenu::message.no_items') }}</p>
            @elseif($foodMenu->menu_type === 'special')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($mealTimes as $meal)
                        <div class="rounded-md border border-zinc-200 p-3">
                            <p class="text-xs font-semibold text-zinc-500 uppercase mb-2">{{ __('foodmenu::message.'.$meal) }}</p>
                            @php $mealItems = $items->where('meal_time',$meal); @endphp
                            @forelse($mealItems as $item)
                                <div class="mb-2 last:mb-0"><p class="text-sm font-medium text-zinc-900">{{ $item->item_name }}</p>@if($item->description)<p class="text-xs text-zinc-500">{{ $item->description }}</p>@endif</div>
                            @empty
                                <p class="text-sm text-zinc-400">-</p>
                            @endforelse
                        </div>
                    @endforeach
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead><tr class="border-b border-zinc-200 text-left text-zinc-500"><th class="py-2 pr-3 font-medium">{{ __('foodmenu::message.day') }}</th>@foreach($mealTimes as $meal)<th class="py-2 px-2 font-medium">{{ __('foodmenu::message.'.$meal) }}</th>@endforeach</tr></thead>
                        <tbody>
                        @foreach($weekDays as $day)
                            <tr class="border-b border-zinc-100 align-top">
                                <td class="py-2 pr-3 font-medium text-zinc-700">{{ __('foodmenu::message.'.$day) }}</td>
                                @foreach($mealTimes as $meal)
                                    @php $cell = $items->where('day',$day)->where('meal_time',$meal); @endphp
                                    <td class="py-2 px-2">
                                        @forelse($cell as $item)
                                            <div class="mb-1.5 last:mb-0"><span class="inline-flex rounded-md bg-zinc-100 px-2 py-0.5 text-xs text-zinc-700">{{ $item->item_name }}</span>@if($item->description)<div class="text-[11px] text-zinc-500 mt-0.5">{{ $item->description }}</div>@endif</div>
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
