@extends('adminlte::page')

@section('title', "Permissions for {$item->name}")

@section('content_header')
    <h1>Permissions for {{ $item->name }}</h1>
@stop

@section('content')
    {{ html()->modelForm($item, 'PUT', route('role.permissions.update', $item->id))->open() }}
    <x-adminlte-card theme="primary" theme-mode="outline">
        <div class="form-group">
            <div class="row">
                @foreach ($permissions as $permission)
                    <div class="col-md-3">
                        <div class="form-check icheck-primary">
                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                {{ $item->hasPermissionTo($permission->name) ? 'checked' : '' }}> <label
                                class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <x-slot name="footerSlot">
            <a href="{{ route('role.index') }}" class="btn btn-flat btn-default" title="Cancel">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <x-adminlte-button class="btn-flat" type="submit" label="Save" theme="success"
                icon="fas fa-save" />
        </x-slot>
    </x-adminlte-card>
    {{ html()->form()->close() }}
@stop
