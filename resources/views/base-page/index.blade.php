@extends('adminlte::page')
@section('title', "List of {$title}")

@section('content_header')
    <h1>List of {{ $title }}</h1>
@stop

@section('content')
    <x-adminlte-card theme="primary" theme-mode="outline">
        <x-slot name="toolsSlot">
            @if (isset($route) && view()->exists($route . '.filter'))
                <x-adminlte-button class="mb-4" label="Filter" theme="primary" icon="fas fa-filter" data-toggle="modal"
                    data-target="#filterModal" />
            @endif
            @can($permission_add)
                @if (Route::has($route . '.create'))
                    <a href="{{ route($route . '.create') }}">
                        <x-adminlte-button class="mb-4" label="Add {{ $title }}" theme="success" icon="fas fa-plus" />
                    </a>
                @endif
            @endcan
        </x-slot>
        <x-slot name="footerSlot">
            @if (Route::has($route . '.export'))
                <a href="{{ route($route . '.export', request()->query()) }}">
                    <x-adminlte-button class="mb-4" label="Export" theme="info" icon="fas fa-file-export" />
                </a>
            @endif
        </x-slot>
        @isset($heads)
            <x-adminlte-datatable id="role_table" :heads="$heads" :config="$config" striped hoverable bordered compressed />
        @endisset
    </x-adminlte-card>

    @if (isset($route) && view()->exists($route . '.filter'))
        <x-adminlte-modal id="filterModal" title="Filter {{ $title }}" icon="fas fa-filter">
            {{ html()->form('GET', route($route . '.index'))->id('filterForm')->open() }}
            @include($route . '.filter')
            <x-slot name="footerSlot">
                <a href="{{ route($route . '.index') }}">
                    <x-adminlte-button label="Reset" theme="default" icon="fas fa-sync-alt" />
                </a>
                <x-adminlte-button type="button" label="Apply" theme="primary" icon="fas fa-check"
                    onclick="document.getElementById('filterForm').submit();" />
            </x-slot>
            {{ html()->form()->close() }}
        </x-adminlte-modal>
    @endif
@stop

@section('js')
    <script>
        $(function() {
            @if (session('success'))
                toastr.success('{{ session('success') }}');
            @endif
            @if (session('error'))
                toastr.error('{{ session('error') }}');
            @endif
        });
    </script>
@stop
