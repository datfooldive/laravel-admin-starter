<div class="row">
    <div class="col-md-6">
        <x-adminlte-select name="is_active" label="Status">
            <x-adminlte-options :options="['' => 'All', '1' => 'Active', '0' => 'Inactive']" :selected="request()->query('is_active')" />
        </x-adminlte-select>
    </div>
    <div class="col-md-6">
        <x-adminlte-select name="role" label="Role">
            <x-adminlte-options :options="array_merge(['' => 'All'], $roles)" :selected="request()->query('role')" />
        </x-adminlte-select>
    </div>
</div>
