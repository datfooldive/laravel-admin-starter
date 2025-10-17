@extends('adminlte::page')
@php($menuTitle = $menu->header ?? $menu->text)
@section('title', "Roles for {$menuTitle}")

@section('content_header')
    <h1>Roles for {{ $menu->header ?? $menu->text }}</h1>
@stop

@section('content')
    {{ html()->modelForm($menu, 'PUT', route('menu.roles.update', $menu->id))->open() }}
    <x-adminlte-card theme="primary" theme-mode="outline">
        <div class="form-group">
            <div class="row">
                @foreach ($roles as $role)
                    <div class="col-md-3">
                        <div class="form-check icheck-primary">
                            <input class="form-check-input" type="checkbox" name="roles[]" value="{{ $role->name }}"
                                id="role_{{ $role->id }}"
                                {{ in_array($role->name, (array) $menu->role) ? 'checked' : '' }}>
                            <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <x-slot name="footerSlot">
            <a href="{{ route('menu.index') }}" class="btn btn-flat btn-default" title="Cancel">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <x-adminlte-button class="btn-flat" type="submit" label="Save" theme="success" icon="fas fa-save" />
        </x-slot>
    </x-adminlte-card>
    {{ html()->form()->close() }}
@stop
