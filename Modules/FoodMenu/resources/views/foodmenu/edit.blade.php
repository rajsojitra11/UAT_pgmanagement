@extends('layouts.app-tw')
@section('title', __('foodmenu::message.edit_foodmenu'))
@section('nav-module', 'foodmenu')
@section('breadcrumb', 'Home > Food Menu > Edit')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h5 class="text-lg font-semibold text-zinc-900">{{ __('foodmenu::message.edit_foodmenu') }}</h5>
    <a href="{{ route('foodmenu.index') }}" class="h-9 px-4 rounded-md border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 inline-flex items-center">
        <i class="fa-solid fa-arrow-left mr-1.5 text-xs"></i> {{ __('message.common.back') }}
    </a>
</div>

<form id="foodMenuForm" action="{{ route('foodmenu.update', $foodMenu->public_id ?: $foodMenu->id) }}" method="POST" novalidate>
    @csrf
    @method('PUT')
    <input type="hidden" name="id" value="{{ $foodMenu->public_id ?: $foodMenu->id }}">
    <div class="rounded-lg border border-zinc-200 bg-white shadow-sm">
        <div class="p-6">@include('foodmenu::foodmenu.partials.form')</div>
        <div class="flex items-center justify-end gap-2 p-6 pt-0 border-t border-zinc-100">
            <a href="{{ route('foodmenu.index') }}" class="h-9 px-4 rounded-md border border-zinc-200 bg-white text-sm font-medium text-zinc-700 hover:bg-zinc-50 inline-flex items-center">{{ __('message.common.cancel') }}</a>
            <button type="submit" id="saveFoodMenu" class="h-9 px-6 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 inline-flex items-center">
                <i class="fa-solid fa-check mr-1.5 text-xs"></i> {{ __('message.common.update') }}
            </button>
        </div>
    </div>
</form>
@stack('foodmenu-form-data')
@endsection

@section('pagescript')
@include('foodmenu::foodmenu.partials.form-script')
<script>
$(function(){
    initFoodMenuForm({ redirectUrl: @json(route('foodmenu.index')) });
});
</script>
@endsection
