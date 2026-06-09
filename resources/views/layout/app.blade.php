<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>@yield('title', config('app.name', 'Matcha Shop'))</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#F6F5E9] text-[#2E3B1E] antialiased">
        @include('layout.navbar')

        <main class="px-4 py-10 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-6xl">
                @yield('content')
            </div>
        </main>

        @include('layout.footer')
    </body>
</html>
