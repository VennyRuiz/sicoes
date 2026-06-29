<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <!-- Styles -->
    @livewireStyles

    <link rel="canonical" href="https://flowbite.com/docs/components/accordion/">

</head>

<body class="font-sans antialiased">
    <x-banner />

    <div class="min-h-screen bg-gray-100">
        @livewire('navigation-menu')

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    @stack('modals')

    @livewireScripts

    <!-- Script al final de la plantilla app.blade.php -->
    <script>
        Livewire.on('showalert', () => {
            Swal.fire({
                title: "Felicitaciones!",
                text: "El registro se ha agregado exitosamente!",
                icon: "success",
                timer: 1500
            });
        });
    </script>

    <script>
            Livewire.on('deleteNote', notaId => {
                Swal.fire({
                    title: "Está seguro de Eliminar el Reporte?",
                    text: "Una vez eliminado no podrá recuperarlo!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#1F2937",
                    confirmButtonText: "Si, bórralo!",
                    cancelButtonText: "Cancelar"
                }).then((result) => {
                    if (result.isConfirmed) {                        
                        
                        Livewire.dispatchTo('bad-notes.eval-notes', 'destroynote', {notaId: notaId});

                        Swal.fire({
                            title: "Eliminado!",
                            text: "El Registro ha sido exitosamente borrado.",
                            icon: "success"
                   
                    });
                }
                });
            })

        </script>

</body>

</html>
