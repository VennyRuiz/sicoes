<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <!-- {{ __('Dashboard') }} -->
            Listado de Alumnos
        </h2>
    </x-slot>

    <x-centercontent>
        <div class="px-6 py-4 flex items-center">
            <!-- <input type="text" wire:model.live.debounce="search"> -->
            <x-input class="flex-1 mr-4" type="text" placeholder="Escriba la Matricula o el Nombre del alumno que está buscando, después presione ENTER!" wire:model.live.lazy="search" />
            <div class="ml-4">
                @can('students.create')
                    @livewire('Students.create-student')
                @endcan
            </div>

        </div>
        
        <!-- component -->
         @if($students->count())
            <div class="overflow-hidden rounded-lg border border-gray-200 shadow-md m-5">
                <table class="w-full border-collapse bg-white text-left text-sm text-gray-500">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-4 font-medium text-gray-900">Matricula</th>
                            <th scope="col" class="px-6 py-4 font-medium text-gray-900">Nombre del Alumno</th>
                            <th scope="col" class="px-6 py-4 font-medium text-gray-900">Grupo</th>
                            <th scope="col" class="px-6 py-4 font-medium text-gray-900"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 border-t border-gray-100">
                        @foreach($students as $student)
                        <tr class="hover:bg-gray-50" wire:key="student-{{$student->id}}">
                            <td class="px-6 py-4 flex-1">
                                <span class="inline-flex items-center gap-1 px-2 py-1 font-semibold">
                                    {{$student->id}}
                                </span>
                            </td>

                            <th scope="row" class="flex items-center px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                {{-- @foreach($student->classroom as $classroom) --}}
                                    <div class="relative h-10 w-10">
                                        @if (Storage::exists('/' . $active_school_year . '/' . $student->id . '.jpg'))
                                            <img class="h-full w-full rounded-full object-cover object-center" src="{{ asset('storage/' . $active_school_year . '/' . $student->id . '.jpg')}}" alt="Foto" />
                                        @else
                                            @if ( substr($student->curp, 10, 1) == "H")
                                                <img class="h-full w-full rounded-full object-cover object-center" src="{{ asset('storage/siluetah.jpg') }}" alt="Silueta" />
                                            @else
                                                <img class="h-full w-full rounded-full object-cover object-center" src="{{ asset('storage/siluetam.jpg') }}" alt="Silueta" />    
                                            @endif

                                            {{-- <img class="h-full w-full rounded-full object-cover object-center" src="{{ asset('storage/siluetah.jpg') }}" alt="Silueta" /> --}}
                                        @endif
                                        {{-- <img class="h-full w-full rounded-full object-cover object-center" src="/storage/{{$active_school_year}}/{{$student->id}}.jpg" alt="" /> --}}
                                    </div>
                                {{-- @endforeach --}}
                                
                                <div class="ps-3">
                                    <div class="text-base font-semibold text-gray-900">{{$student->full_name}}</div>
                                    <div class="font-normal text-gray-500">{{$student->curp}}</div>
                                </div>
                            </th>

                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    @foreach($student->classroom as $classroom)
                                    <div class="relative h-10 w-10">
                                        {{$classroom->grade}}º{{$classroom->group}}
                                    </div>
                                    @endforeach
                                </div>

                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-4">

                                    @can('badnotes.index')
                                        <a x-data="{ tooltip: 'Reportes' }" href="{{ route('badnotes', ['studentid' => $student->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6" x-tooltip="tooltip">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                        </a>
                                    @endcan

                                    <a x-data="{ tooltip: 'Delete' }" href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6 fc-red-800" x-tooltip="tooltip">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </a>

                                    <a x-data="{ tooltip: 'Edit' }" href="#">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6" x-tooltip="tooltip">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                                        </svg>
                                    </a>
                                    
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            @if ($search)
                <div class="overflow-hidden rounded-lg border border-gray-200 shadow-md m-5">
                    <h1>No hay registros que coincidan con los criterios proporcionados!</h1>
                </div>
            @endif
        @endif


    </x-centercontent>

</div>