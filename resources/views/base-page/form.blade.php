<x-adminlte-input name="name" placeholder="Name" :value="old('name', $item->name ?? null)" required>
    <x-slot name="label">
        Nama <span class="text-danger">*</span>
    </x-slot>
</x-adminlte-input>
