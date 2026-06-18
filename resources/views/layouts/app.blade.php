<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'THE MATRIX – Pharmacy')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'matrix-green': '#10B981',
                        'matrix-green-dark': '#059669',
                        'matrix-blue': '#3B82F6',
                        'matrix-blue-dark': '#2563EB',
                    }
                }
            }
        }
    </script>
    <link href="{{ asset('css/matrix.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-50 font-['Inter'] antialiased">
@include('partials.navbar')

<div class="flex">
    @auth
        @include('partials.sidebar')
        <main class="flex-1 lg:ml-64 p-6">
            @else
                <main class="flex-1">
                    @endauth
                    @yield('content')
                </main>
</div>

@guest
    @include('partials.footer')
@endguest

<script src="{{ asset('js/matrix.js') }}"></script>
@stack('scripts')
</body>
</html>
