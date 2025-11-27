<div>
    <x-button wire:click="$set('openmodal', true)">
        Inscribir alumno
    </x-button>

    <x-dialog-modal class="" wire:model.live="openmodal">

        <x-slot name="title">
            Registrar nuevo alumno
        </x-slot>

        <x-slot name="content">

            <div class="mb-4">

                <x-label value="CURP del Alumno" />
                <x-input type="text" class="w-full" wire:model="curp" />
                <x-input-error for="curp" />
            </div>

            <div class="mb-4">

                <x-label value="Nombre del Alumno" />
                <x-input type="text" class="w-full" wire:model="name" />
                <x-input-error for="name" />
            </div>

            <div class="mb-4">

                <x-label value="Apellido Paterno" />
                <x-input type="text" class="w-full" wire:model="priap" />
                <x-input-error for="priap" />
            </div>

            <div class="mb-4">

                <x-label value="Apellido Materno" />
                <x-input type="text" class="w-full" wire:model="segap" />

            </div>

        </x-slot>

        <x-slot name="footer">

            <x-secondary-button wire:click="$set('openmodal', false)" class="mr-4">
                Cancelar
            </x-secondary-button>

            <x-button class="ml-4" wire:click="save">
                Inscribir
            </x-button>

        </x-slot>

    </x-dialog-modal>
</div>