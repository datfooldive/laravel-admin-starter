<div class="row">
    <div class="col-md-4">
        <x-adminlte-input name="name" placeholder="Name" :value="old('name', $item->name ?? null)" required>
            <x-slot name="label">
                Name <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="email" type="email" placeholder="Email" :value="old('email', $item->email ?? null)" required>
            <x-slot name="label">
                Email <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="password" type="password" placeholder="Password" :required="!isset($item)">
            <x-slot name="label">
                Password
                @if (!isset($item))
                    <span class="text-danger">*</span>
                @endif
            </x-slot>
        </x-adminlte-input>
    </div>

    <div class="col-md-4">
        <x-adminlte-input name="phone_number" label="Phone Number" placeholder="Phone Number" :value="old('phone_number', $item->phone_number ?? null)" />
    </div>
    <div class="col-md-4">
        <x-adminlte-select name="roles" required>
            <x-slot name="label">
                Access Role <span class="text-danger">*</span>
            </x-slot>
            <x-adminlte-options :options="$roles" :selected="old('roles', $userRole ?? null)" />
        </x-adminlte-select>
    </div>
    <div class="col-md-4">
        <x-adminlte-select name="is_active" required>
            <x-slot name="label">
                Status <span class="text-danger">*</span>
            </x-slot>

            <option value="1" {{ old('is_active', isset($item) ? $item->is_active : 1) == 1 ? 'selected' : '' }}>
                Active
            </option>
            <option value="0" {{ old('is_active', isset($item) ? $item->is_active : 1) == 0 ? 'selected' : '' }}>
                Inactive
            </option>
        </x-adminlte-select>
    </div>

    <div class="col-md-6">
        <x-adminlte-textarea name="address" label="Address" placeholder="Address" rows=3>
            {{ old('address', $item->address ?? null) }}
        </x-adminlte-textarea>
    </div>
    <div class="col-md-6">
        <x-adminlte-textarea name="description" label="Description" placeholder="Description" rows=3>
            {{ old('description', $item->description ?? null) }}
        </x-adminlte-textarea>
    </div>
</div>
