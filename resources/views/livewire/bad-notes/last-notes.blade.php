<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <!-- {{ __('Dashboard') }} -->
            Listado de Notas de los últimos {{ $days }} días
        </h2>
    </x-slot>

    {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8"> --}}
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">

        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg leading-tight px-12">
            <div class="py-3">

                {{-- Filtros --}}
                <div class="overflow-hidden rounded-lg border border-gray-200 shadow-md m-5 px-3">
                    {{-- <h5 class="px-3 py-2 mb-2 text-slate-800 text-xl font-semibold"></h5> --}}

                    {{-- Lista desplegable para filtrado --}}
                    <form class="max-w-sm mx-auto gap-4 items-end py-3">
                        <div class="flex w-full gap-4 py-3">
                            <div class="flex-1">
                                <label for="days"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Antiguedad:
                                </label>
                                <select id="days" wire:model.live.lazy="days"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="1">1 DÍA
                                    <option value="5">5 DÍAS</option>
                                    <option value="10">10 DÍAS</option>
                                    <option value="15">15 DÍAS</option>
                                    <option value="30">1 MES</option>
                                </select>
                            </div>

                            {{-- <div class="flex gap-4 py-3"> --}}
                            <div class="flex-1">
                                <label for="notetypes"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tipo de Nota:
                                </label>
                                <select id="notetypes" wire:model.live.lazy="notetype_id"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="0">TODOS LOS TIPOS DE NOTAS
                                        @foreach ($notetypes as $notetype)
                                    <option value="{{ $notetype->id }}">{{ $notetype->name }} </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="flex-1">
                                <label for="shift"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Turno:
                                </label>
                                <select id="groups" wire:model="groups"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option selected>AMBOS TURNOS</option>
                                    <option value="1">MATUTINO</option>
                                    <option value="2">VESPERTINO</option>
                                </select>
                            </div>

                            <div class="flex-1">
                                <label for="grades"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Grado:
                                </label>
                                <select id="grades" wire:model="grades"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="0">TODOS LOS GRADOS</option>
                                    <option value="1">PRIMER GRADO</option>
                                    <option value="2">SEGUNDO GRADO</option>
                                    <option value="3">TERCER GRADO</option>
                                </select>
                            </div>
                            <div class="flex-1">
                                <label for="groups"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Grupo:
                                </label>
                                <select id="groups" wire:model="groups"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option selected>TODOS LOS GRUPOS</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                    <option value="E">E</option>
                                    <option value="F">F</option>
                                </select>
                            </div>
                    </form>
                    <br />
                </div>

                <hr>
            </div>
        </div>
    </div>

    <div class="mx-auto mt-6">

        <div class="">

            {{-- {{ $notes }} --}}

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

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($listaNotas as $nota)
                                    <tr
                                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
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
                                                                src="{{ asset('storage/siluetah.jpg') }}"
                                                                alt="Silueta" />
                                                        @else
                                                            <img class="h-full w-full rounded-full object-cover object-center"
                                                                src="{{ asset('storage/siluetam.jpg') }}"
                                                                alt="Silueta" />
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
                <div class="alert alert-warning text-center">
                    <h4>No existen notas de este tipo</h4>
                    <p>creadas en los últimos {{ $days }} días.</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- <x-centercontent> --}}
</div>
