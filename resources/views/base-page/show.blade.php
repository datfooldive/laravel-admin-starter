@extends('adminlte::page')
@section('plugins.Datatables', true)
@section('title', "Detail {$title}")

@section('content_header')
    <h1>Detail {{ $title }}</h1>
@stop

@section('content')
    <x-adminlte-card theme="primary" theme-mode="outline">
        @hasSection('show_content')
            @yield('show_content')
        @else
            <dl>
                <dt>Nama</dt>
                <dd>{{ $item->name }}</dd>

                <dt>Created At</dt>
                <dd>{{ $item->created_at }}</dd>

                <dt>Updated At</dt>
                <dd>{{ $item->updated_at }}</dd>
            </dl>
        @endif

        <x-slot name="toolsSlot">
            <a href="{{ route($route . '.index') }}">
                <x-adminlte-button class="mt-2" label="Back" theme="default" icon="fas fa-arrow-left" />
            </a>
        </x-slot>
    </x-adminlte-card>
@stop
