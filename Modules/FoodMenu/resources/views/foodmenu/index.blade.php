@extends('layouts.app-tw')
@section('title', __('foodmenu::message.foodmenus'))
@section('nav-module', 'foodmenu')
@section('breadcrumb', 'Home > Food Menu')

@section('content')

{{-- Page Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h5 class="text-lg font-semibold text-zinc-900">{{ __('foodmenu::message.foodmenu_master') }}</h5>
        <p class="text-sm text-zinc-500 mt-0.5">{{ __('foodmenu::message.foodmenu_list') }}</p>
    </div>
    @can('foodmenu-create')
    <a href="{{ route('foodmenu.create') }}" class="h-9 px-4 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 whitespace-nowrap inline-flex items-center self-start">
        <i class="fa-solid fa-plus mr-1.5 text-xs"></i> {{ __('foodmenu::message.add_foodmenu') }}
    </a>
    @endcan
</div>

{{-- Filter Bar --}}
<form id="filter_form" class="mb-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
        <div class="lg:col-span-4">
            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.title') }}</label>
            <div class="flex h-9 rounded-md border border-zinc-200 bg-white overflow-hidden focus-within:border-zinc-500 focus-within:ring-1 focus-within:ring-zinc-500">
                <span class="inline-flex items-center px-3 bg-zinc-50 border-r border-zinc-200 text-zinc-400 text-xs"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="filterSearch" name="filter_search" placeholder="{{ __('foodmenu::message.search_placeholder') }}" class="flex-1 min-w-0 bg-transparent px-3 text-sm text-zinc-700 placeholder:text-zinc-400 focus:outline-none">
            </div>
        </div>
        <div class="lg:col-span-3">
            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.pg') }}</label>
            <select name="filter_pg_id" id="filterPgId" class="h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm text-zinc-700 focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500">
                <option value="">{{ __('message.common.select') }}</option>
                @foreach ($pgList as $pg)
                    <option value="{{ $pg->id }}">{{ $pg->pg_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-3">
            <label class="block text-xs font-medium text-zinc-500 mb-1">{{ __('foodmenu::message.menu_type') }}</label>
            <select name="filter_menu_type" id="filterMenuType" class="h-9 w-full rounded-md border border-zinc-200 bg-white px-3 text-sm text-zinc-700 focus:border-zinc-500 focus:ring-1 focus:ring-zinc-500">
                <option value="">{{ __('message.common.select') }}</option>
                <option value="weekly">{{ __('foodmenu::message.weekly') }}</option>
                <option value="special">{{ __('foodmenu::message.special') }}</option>
            </select>
        </div>
        <div class="lg:col-span-2 flex items-center gap-2 justify-end">
            <button type="button" class="search h-9 px-4 rounded-md bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800">{{ __('foodmenu::message.apply') }}</button>
            <button type="button" class="reset h-9 px-3 rounded-md border border-zinc-200 bg-white text-sm text-zinc-500 hover:bg-zinc-50">{{ __('foodmenu::message.reset') }}</button>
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
                    <th>{{ __('foodmenu::message.title') }}</th>
                    <th>{{ __('foodmenu::message.pg') }}</th>
                    <th>{{ __('foodmenu::message.menu_type') }}</th>
                    <th>{{ __('foodmenu::message.menu_date') }}</th>
                    <th>{{ __('message.common.status') }}</th>
                    <th>{{ __('message.common.action') }}</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>
@endsection

@section('pagescript')
<script>
'use strict';
window.URL_ROUTE = @json(route('foodmenu.index'));
$(function() {
    var table = initErpTable('#table', {
        ajax: {
            url: window.URL_ROUTE,
            data: function (d) {
                d.filter_search = $('#filterSearch').val();
                d.filter_pg_id = $('#filterPgId').val();
                d.filter_menu_type = $('#filterMenuType').val();
            }
        },
        processing: true,
        serverSide: true,
        scrollX: true,
        order: [[0, 'desc']],
        columns: [
            { data: 'id', render: function(data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; }, orderable: false, width: '50px' },
            { data: 'title', name: 'title' },
            { data: 'pg_name', name: 'pg_name', orderable: false, searchable: false },
            { data: 'menu_type', name: 'menu_type', render: function(data) { return data ? data.charAt(0).toUpperCase() + data.slice(1) : '-'; } },
            { data: 'menu_date', name: 'menu_date', orderable: false, searchable: false, render: function(data) { return data || '-'; } },
            { data: 'status', name: 'status', render: function(data) {
                var v = (data || '').toLowerCase();
                var cls = v === 'active' ? 'text-green-700 bg-green-50 border-green-200' : 'text-zinc-700 bg-zinc-50 border-zinc-200';
                return '<span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium border '+cls+'">'+(data ? data.charAt(0).toUpperCase()+data.slice(1) : '-')+'</span>';
            } },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px' }
        ]
    });

    $(document).on('click', '#filter_form .search', function() { table.ajax.reload(); });
    $(document).on('click', '#filter_form .reset', function() {
        $('#filter_form')[0].reset();
        table.ajax.reload();
    });
});
</script>
@endsection
