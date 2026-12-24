@props(['entity', 'editing' => false, 'model' => 'showForm', 'submit' => 'save'])

<flux:modal wire:model.self="{{ $model }}" {{ $attributes->class('w-full md:w-[36rem]') }}>
    <form wire:submit="{{ $submit }}" class="flex flex-col gap-5">
        <flux:heading size="lg">{{ $editing ? 'Ubah' : 'Tambah' }} {{ $entity }}</flux:heading>

        {{ $slot }}

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <x-button variant="outline">Batal</x-button>
            </flux:modal.close>
            <x-button type="submit">Simpan</x-button>
        </div>
    </form>
</flux:modal>
