<div class="row">
    <div class="col-md-6">
        <x-adminlte-input name="name" placeholder="Name" :value="old('name', $item->name ?? null)" required>
            <x-slot name="label">
                Name <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-6">
        <x-adminlte-select name="category_id" required>
            <x-slot name="label">
                Category <span class="text-danger">*</span>
            </x-slot>
            <x-adminlte-options :options="$categories" placeholder="Select Category" :selected="old('category_id', $item->category_id ?? null)" />
        </x-adminlte-select>
    </div>
    <div class="col-md-6">
        <x-adminlte-input name="price" type="number" step="0.01" placeholder="Price" :value="old('price', $item->price ?? 0)" required>
            <x-slot name="label">
                Price <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-6">
        <x-adminlte-input name="stock" type="number" placeholder="Stock" :value="old('stock', $item->stock ?? 0)" required>
            <x-slot name="label">
                Stock <span class="text-danger">*</span>
            </x-slot>
        </x-adminlte-input>
    </div>
    <div class="col-md-12">
        <x-adminlte-textarea name="description" label="Description" placeholder="Description" rows=3>
            {{ old('description', $item->description ?? null) }}
        </x-adminlte-textarea>
    </div>
</div>