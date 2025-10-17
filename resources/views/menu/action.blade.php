@section('action_buttons')
    @if (Route::has('menu.roles.edit'))
        <a href="{{ route('menu.roles.edit', $model->id) }}" class="dropdown-item">
            <i class="fas fa-fw fa-user-shield"></i> Roles
        </a>
    @endif
@endsection

@include('base-page.action')
