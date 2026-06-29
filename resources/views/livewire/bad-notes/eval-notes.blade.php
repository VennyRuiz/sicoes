<div>
    <div class="mt-6">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Revisión de Reportes
            </h2>
        </x-slot>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Modal para la creación de Notas -->
            <x-dialog-modal class="grid h-screen place-items-center" wire:model.live="evalnotemodal">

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

                    <x-secondary-button wire:click="$set('evalnotemodal', false)" class="mr-4">
                        Cancelar
                    </x-secondary-button>

                    <x-button class="ml-4" wire:click="editnote">
                        Registrar
                    </x-button>

                </x-slot>

            </x-dialog-modal>

            @forelse($notes as $tipoNota => $listaNotas)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg leading-tight px-12 mb-6">
                    <div class="card-header bg-primary text-white">
                    </div>
                    <div class="card-body p-0 mb-3 px-3 py-3">
                        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <h4 class="py-6 text-lg font-semibold">Tipo de Nota: {{ $tipoNota }}</h4>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Foto</th>
                                    <th>Alumno</th>
                                    <th>Nota</th>
                                    <th>Reportó</th>
                                    <th>Acciones</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($listaNotas as $nota)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600"
                                        wire:key="enote-{{ $nota->id }}">
                                        <td class="px-3 w-20">
                                            {{ $nota->created_at->format('d/m/Y') }} <br />
                                            {{ $nota->created_at->format('H:i') }}
                                        </td>

                                        <td class="px-3 w-12">
                                            <div class="relative h-12 w-12">

                                                @if (Storage::exists('/' . $active_school_year . '/' . $nota->student->id . '.jpg'))
                                                    <img class="h-full w-full rounded-full object-cover object-center"
                                                        src="{{ asset('storage/' . $active_school_year . '/' . $nota->student->id . '.jpg') }}"
                                                        alt="Foto" />
                                                @else
                                                    @if (substr($nota->student->curp, 10, 1) == 'H')
                                                        <img class="h-full w-full rounded-full object-cover object-center"
                                                            src="{{ asset('storage/siluetah.jpg') }}" alt="Silueta" />
                                                    @else
                                                        <img class="h-full w-full rounded-full object-cover object-center"
                                                            src="{{ asset('storage/siluetam.jpg') }}" alt="Silueta" />
                                                    @endif
                                                @endif

                                            </div>

                                        </td>

                                        <td class="px-3">
                                            <div class="flex justify-center">

                                                {{-- Accedemos a la relación student --}}
                                                <div class="flex-1">
                                                    <span
                                                        class="font-semibold">{{ $nota->student->id ?? 'Sin asignar' }}</span>
                                                    <br />
                                                    <span
                                                        class="text-xs">{{ $nota->student->curp ?? 'Sin asignar' }}</span>
                                                    <br />
                                                    <span
                                                        class="font-semibold">{{ $nota->student->name ?? 'Sin asignar' }}</span>
                                                    <br />
                                                    <span>{{ $nota->student->priap . ' ' . $nota->student->segap ?? 'Sin asignar' }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-3">
                                            <span class="text-base font-semibold text-gray-900">{{ $nota->title }}
                                            </span>
                                            <br />
                                            <span class="text-xs"> {{ $nota->body }} </span>
                                        </td>
                                        <td class="px-3">
                                            <span class="badge bg-info text-dark">
                                                {{ $nota->user->name }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-end gap-4">
                                                <a x-data="{ tooltip: 'Aprobar' }" href="#"
                                                    wire:click = "editnote({{ $nota->id }})"
                                                    wire:key="btn-edit-{{ $nota->id }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="h-6 w-6" x-tooltip="tooltip">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                                    </svg>
                                                </a>
                                                {{-- @can(evalnotes . destroy) --}}
                                                <a x-data="{ tooltip: 'Delete' }" href="#"
                                                    {{-- wire:confirm="¿Estás seguro de que deseas eliminar este registro?" --}}
                                                    wire:click = "$dispatch('deleteNote', {{ $nota->id }})" class="mx-6" >
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="#dc2626"
                                                        class="h-6 w-6 !stroke-red-800 !text-red-800"
                                                        hover:!text-red-800 x-tooltip="Eliminar">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                </a>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                    {{-- <div class="card-footer text-muted mb-6">
                        Total de notas en esta categoría: <strong>{{ $listaNotas->count() }}</strong>
                    </div> --}}
                </div>
            @empty
                {{-- Este bloque se ejecuta si la colección $notes está vacía --}}
                <div class="alert bg-red-800 text-white py-3 alert-warning text-center sm:rounded-lg">
                    <h4>No tiene notas pendientes por revisar</h4>
                </div>
            @endforelse
        </div>

        <x-dialog-modal wire:model.live="enotemodal">
            <x-slot name="title">
                Editar nota
            </x-slot>

            <x-slot name="content">
                <form wire:submit = "update">
                    <x-label> Titulo de la Nota </x-label>
                    <x-input wire:model="noteEdit.title" class="w-full"></x-input>
                    <x-input-error for="noteEdit.title" />
                    <div class="mb-4">
                        <label for="body"
                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Descripción
                            de la Nota</label>
                        <textarea id="body" wire:model="noteEdit.body" rows="5"
                            class="disabled block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Descripción de la situación en la que incurrió el alumno(a)..."></textarea>
                        <x-input-error for="body" />
                    </div>
                    <x-label> Puntos Menos </x-label>
                    <x-select id="minuspoints" class="w-full rounded border-gray-300 p-2" wire:model="noteEdit.minuspoints">
                        <option value = "" selected disabled>Asigne puntos menos</option>
                        @for ($i = 0; $i <= 5; $i++)
                            <option value="{{ $i }}">
                                {{ $i }}
                            </option>
                        @endfor
                    </x-select>
                    <x-input-error for="noteEdit.minuspoints" />

                </form>
            </x-slot>
            <x-slot name="footer">
                <div class="flex justify-between">
                    <div></div>
                    <div class="class="mr-4"">
                        <x-danger-button wire:click="$set('enotemodal', false)">
                            Cancelar
                        </x-danger-button>
                    </div>
                    <div class="w-4"></div>
                    <div>
                        <x-button wire:click="updatenote({{ $unoteId }})">
                            Autorizar
                        </x-button>
                    </div>
                </div>
            </x-slot>

        </x-dialog-modal>
    </div>

</div>
