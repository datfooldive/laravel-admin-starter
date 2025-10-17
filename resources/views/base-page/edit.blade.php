@extends('adminlte::page')
@section('title', "Edit {$title}")

@section('content_header')
    <h1>Edit {{ $title }}</h1>
@stop

@section('content')
    {{ html()->form('PUT', route($route . '.update', $item->id))->attribute('enctype', 'multipart/form-data')->open() }}
    <x-adminlte-card theme="primary" theme-mode="outline">
        {{ html()->hidden('id', $item->id) }}
        @if (isset($route) && view()->exists($route . '.form'))
            @include($route . '.form')
        @else
            @include('base-page.form')
        @endif
        <x-slot name="footerSlot">
            <a href="{{ route($route . '.index') }}">
                <x-adminlte-button class="mt-2" label="Cancel" theme="default" icon="fas fa-times" />
            </a>
            <x-adminlte-button class="mt-2" type="submit" label="Submit" theme="primary" icon="fas fa-save" />
        </x-slot>
    </x-adminlte-card>
    {{ html()->form()->close() }}
@stop
