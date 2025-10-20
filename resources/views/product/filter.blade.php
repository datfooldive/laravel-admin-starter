<div class="row">
    <div class="col-md-4">
        <x-adminlte-select name="category_id" label="Category">
            <x-adminlte-options :options="array_merge(['' => 'All'], $categories)" :selected="request()->query('category_id')" />
        </x-adminlte-select>
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="min_price" label="Min Price" type="number" step="0.01" placeholder="Min Price" :value="request()->query('min_price')" />
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="max_price" label="Max Price" type="number" step="0.01" placeholder="Max Price" :value="request()->query('max_price')" />
    </div>
</div>
