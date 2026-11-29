<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ Qs::getSystemName() }} - Bagde School Manager</title>
    <link rel="icon" type="image/png" href="{{ asset('images/bagde_public_school_logo_round.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (Modern ERP styling) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="h-full antialiased font-sans bg-gradient-to-br from-slate-100 via-sky-50 to-indigo-50 min-h-screen flex flex-col justify-between text-slate-800">

    <!-- Header Navigation -->
    <header class="w-full bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-4 lg:px-8 py-3 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <img src="{{ asset('images/bagde_public_school_logo_round.png') }}" alt="Bagde Public School" class="h-10 w-auto object-contain transition-transform group-hover:scale-105">
                <span class="text-xl font-bold bg-gradient-to-r from-blue-700 to-indigo-800 bg-clip-text text-transparent">
                    {{ Qs::getSystemName() }}
                </span>
            </a>
            <div class="flex items-center space-x-4 text-sm font-medium text-slate-600">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                    India ERP Ready
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow flex items-center justify-center p-4 sm:p-6 lg:p-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full bg-white/70 backdrop-blur border-t border-slate-200/60 py-4 px-4 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} <strong>Bagde School Manager</strong>. Built for Indian Education Institutions. Authorized Access Only.</p>
    </footer>

</body>
</html>
