{{-- Pantallas sin sesión (recuperación de contraseña) con la misma presentación que el inicio de sesión. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">
    <title>@yield('title') · SEIBI</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-seibi-workspace text-seibi-ink antialiased">
    <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-4 py-8 sm:px-6 sm:py-12">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[linear-gradient(to_right,rgb(23_43_64_/_3%)_1px,transparent_1px),linear-gradient(to_bottom,rgb(23_43_64_/_3%)_1px,transparent_1px)] bg-[size:56px_56px]" aria-hidden="true"></div>

        <section class="w-full max-w-[28rem]" data-motion="enter" aria-labelledby="page-title">
            @if (session('status'))
                <x-ui.alert variant="success" class="mb-4">{{ session('status') }}</x-ui.alert>
            @endif

            <x-ui.card padding="p-0" class="overflow-hidden">
                <div class="h-1 w-full bg-seibi-navy" aria-hidden="true">
                    <div class="mx-auto h-full w-16 bg-seibi-orange"></div>
                </div>

                <div class="px-6 pb-7 pt-8 sm:px-9 sm:pb-9">
                    <header class="mb-6 text-center">
                        <span class="mx-auto grid size-11 place-items-center rounded-xl bg-seibi-navy text-white shadow-sm">
                            <i data-lucide="@yield('icon', 'lock-keyhole')" class="size-5" aria-hidden="true"></i>
                        </span>
                        <h1 id="page-title" class="mt-4 text-2xl font-bold leading-tight text-seibi-ink">@yield('heading')</h1>
                        <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-600">@yield('description')</p>
                    </header>

                    @yield('content')
                </div>
            </x-ui.card>

            <p class="mt-5 text-center text-sm">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-seibi-navy underline-offset-2 hover:underline">
                    <i data-lucide="arrow-left" class="size-4" aria-hidden="true"></i>
                    Volver a iniciar sesión
                </a>
            </p>
        </section>
    </main>
</body>
</html>
