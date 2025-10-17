<div class="dropdown d-inline">
    <x-adminlte-button icon="fas fa-ellipsis-v" class="btn-xs dropdown-toggle bg-transparent border-0 text-secondary"
        title="More" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" />

    <div class="dropdown-menu dropdown-menu-right shadow-sm">

        @if (isset($route) && view()->exists($route . '.show'))
            @can($permission_show)
                @if (Route::has($route . '.show'))
                    <a href="{{ route($route . '.show', $model->id) }}" class="dropdown-item">
                        <i class="fas fa-eye fa-sm"></i> Show
                    </a>
                @endif
            @endcan
        @endif

        @if (isset($route) && view()->exists($route . '.edit'))
            @can($permission_edit)
                @if (Route::has($route . '.edit'))
                    <a href="{{ route($route . '.edit', $model->id) }}" class="dropdown-item">
                        <i class="fas fa-edit fa-sm"></i> Edit
                    </a>
                @endif
            @endcan
        @endif

        @can($permission_delete)
            @if (Route::has($route . '.destroy'))
                {{ html()->form('DELETE', route($route . '.destroy', $model->id))->attributes(['onsubmit' => 'return confirm("Are you sure you want to delete this item?")'])->open() }}
                <button type="submit" class="dropdown-item text-danger">
                    <i class="fas fa-trash fa-sm"></i> Delete
                </button>
                {{ html()->form()->close() }}
            @endif
        @endcan

        @yield('action_buttons')
    </div>
</div>
