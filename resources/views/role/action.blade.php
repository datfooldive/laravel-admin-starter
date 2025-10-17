@extends('base-page.action')

@section('action_buttons')
    @can('edit_role_permissions')
        <a href="{{ route('role.permissions.edit', $model->id) }}" class="dropdown-item">
            <i class="fas fa-user-shield fa-sm"></i> Permission
        </a>
    @endcan
@endsection
