<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Módulo de Reportes

        </h2>
    </x-slot>

    <div class="py-5">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg leading-tight px-12">

                <h5 class="text-xl font-medium text-green-900 dark:text-white py-4 px-4">Datos del Alumno: </h5>
                <div class="flex px-6 py-6">
                    <div class="card w-64 h-auto">
                        @if (Storage::exists('/' . $active_school_year . '/' . $student->id . '.jpg'))
                            <img class="w-full h-auto rounded-md object-cover object-center shadow-xl"
                                src="{{ asset('storage/' . $active_school_year . '/' . $student->id . '.jpg') }}"
                                alt="Foto" />
                        @else
                            @if ($sexo == 'H')
                                <img class="w-full h-auto rounded-md object-cover object-center shadow-xl"
                                    src="{{ asset('storage/siluetah.jpg') }}" alt="Silueta" />
                            @else
                                <img class="w-full h-auto rounded-md object-cover object-center shadow-xl"
                                    src="{{ asset('storage/siluetam.jpg') }}" alt="Silueta" />
                            @endif
                        @endif

                    </div>

                    <div class="continer sm:px-6 lg:px-8 bg-gray-400 flex flex-col w-full">
                        <span class="flex-row py-3">
                            <h2 class="text-xl font-bold">
                                {{ $student->id }}
                            </h2>
                        </span>
                        <span class="py-1 text-xl font-bold">
                            {{ $student->name }}
                        </span>
                        <span class="py-1">
                            {{ $student->priap }}
                        </span>
                        <span class="py-1 ">
                            {{ $student->segap }}
                        </span>
                    </div>
                    <div class="flex items-end justify-end w-full">
                        @can('badnotes.create')
                            <x-danger-button class="mx-6" wire:click="$set('badnotemodal', true)">Nuevo Reporte</x-button>
                        @endcan
                            <!-- Modal para la creación de Notas -->
                            <x-dialog-modal class="grid h-screen place-items-center" wire:model.live="badnotemodal">

                                <x-slot name="title">
                                    Capturar Nueva Nota
                                </x-slot>

                                <x-slot name="content">
                                    <div class="mb-4">
                                        <div class="mb-4">
                                            <form class="max-w-sm mx-auto">
                                                <label for="countries"
                                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipo
                                                    de Nota:</label>
                                                <select id="countries" wire:model="notetype_id"
                                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    <option selected disabled>Seleccione el tipo de Nota</option>
                                                    @foreach ($notetypes as $notetype)
                                                        <option value="{{ $notetype->id }}">{{ $notetype->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>

                                        </div>

                                        <x-label value="Título de la Nota" />
                                        <x-input type="text" class="w-full" wire:model="title" />
                                        <x-input-error for="title" />
                                    </div>

                                    <div class="mb-4">
                                        <label for="body"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Descripción
                                            de la Nota</label>
                                        <textarea id="body" wire:model="body" rows="5"
                                            class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                            placeholder="Descripción de la situación en la que incurrió el alumno(a)..."></textarea>
                                        <x-input-error for="body" />
                                    </div>

                                </x-slot>

                                <x-slot name="footer">

                                    <x-secondary-button wire:click="$set('badnotemodal', false)" class="mr-4">
                                        Cancelar
                                    </x-secondary-button>

                                    <x-button class="ml-4" wire:click="newnote">
                                        Registrar
                                    </x-button>

                                </x-slot>

                            </x-dialog-modal>

                    </div>
                </div>


            </div>
        </div>
    </div>

    @if ($notes->count())
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg leading-tight px-12">
                <div class="py-3">
                    @foreach ($notes as $note => $studentNotes)
                        <div class="overflow-hidden rounded-lg border border-gray-200 shadow-md m-5">
                            <h5 class="px-3 py-2 mb-2 text-slate-800 text-xl font-semibold">
                                {{ $notetypes->get($note - 1)->name }}
                            </h5>
                            <hr>

                            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                                <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                                    <thead
                                        class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                        <tr>
                                            <th scope="col" class="px-6 py-3">
                                                Fecha
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Nota
                                            </th>
                                            <th scope="col" class="px-6 py-3">
                                                Repoprtó
                                            </th>

                                            <th scope="col" class="px-6 py-3">
                                                Acciones
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($studentNotes as $oneNote)
                                            <tr
                                                class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                                <td scope="row"
                                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    {{ $oneNote->created_at->format('d-M-Y') }}
                                                    <br/>
                                                    {{ $oneNote->created_at->format('H:i:s') }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="text-base font-semibold text-gray-900">
                                                        {{ $oneNote->title }}</div>
                                                    <div class="font-normal text-gray-500">{{ $oneNote->body }}</div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    {{ $oneNote->user->name }}
                                                </td>

                                                <td class="px-6 py-4">
                                                    <!-- <button type="button" class="text-gray-700 border border-gray-700 hover:bg-gray-600 hover:text-white focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:focus:ring-blue-800 dark:hover:bg-blue-500">
                                                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5"/>
                                                    </svg>
                                                </button> -->

                                                    <a x-data="{ tooltip: 'Editar' }" href="#">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="h-6 w-6"
                                                            x-tooltip="tooltip">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                                        </svg>
                                                    </a>

                                                    <!--  <button type="button" class="ml-2 text-gray-700 border border-gray-700 hover:bg-gray-600 hover:text-white focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center dark:border-blue-500 dark:text-blue-500 dark:hover:text-white dark:focus:ring-blue-800 dark:hover:bg-blue-500">
                                                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                                                    </svg>
                                                </button> -->


                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg leading-tight px-12">
                <div class="py-3">
                    <h5 class="px-3 py-2 mb-2 text-slate-800 text-xl font-semibold">
                        No existen Notas que mostrar
                    </h5>
                </div>
            </div>
        </div>
    @endif

</div>
