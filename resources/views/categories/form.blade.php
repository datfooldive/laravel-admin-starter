<div class="row">
    <div class="col-md-6">
        <x-adminlte-input name="name" placeholder="Name" :value="old('name', $item->name ?? null)" required>
            <x-slot name="label">
                Name <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-6">
        <x-adminlte-input name="slug" placeholder="Slug" :value="old('slug', $item->slug ?? null)" required>
            <x-slot name="label">
                Slug <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-12">
        <x-adminlte-textarea name="description" label="Description" placeholder="Description" rows=3>
            {{ old('description', $item->description ?? null) }}
        </x-adminlte-textarea>
    </div>
</div>