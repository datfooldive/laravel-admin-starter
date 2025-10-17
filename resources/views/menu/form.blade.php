<div class="row">
    <div class="col-md-4">
        <x-adminlte-input name="name" label="Name" placeholder="Name" value="{{ old('name', $name ?? null) }}" required />
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="icon" label="Icon" placeholder="fas fa-fw fa-home" value="{{ old('icon', $item->icon ?? null) }}" />
    </div>
    <div class="col-md-4">
        <x-adminlte-input name="order" type="number" label="Order" placeholder="Order" value="{{ old('order', $item->order ?? 0) }}" required />
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <div class="form-check icheck-primary">
                <input type="checkbox" name="is_header" id="is_header" value="1" {{ old('is_header', $is_header ?? false) ? 'checked' : '' }}>
                <label for="is_header">Is Header</label>
            </div>
        </div>
    </div>
</div>
