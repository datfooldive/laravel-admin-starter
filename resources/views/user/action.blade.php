@extends('base-page.action')

@section('action_buttons')
    @can('login_as_user')
        <a href="{{ route('user.login-as', $model->id) }}" class="dropdown-item">
            <i class="fas fa-sign-in-alt fa-sm"></i> Login As
        </a>
    @endcan
@endsection
