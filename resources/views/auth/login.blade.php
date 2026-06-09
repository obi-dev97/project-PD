<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Login - Matcha Café</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="flex items-center justify-center min-h-screen bg-[#F6F5E9] text-[#2E3B1E]">
        <div class="w-full max-w-md px-4">
            <section class="mx-auto rounded-[2rem] bg-[#EEF2D4] p-8 shadow-[0_18px_40px_rgba(138,148,99,0.15)]">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-semibold tracking-tight text-[#233418]">Login</h1>
                    <p class="mt-2 text-sm text-[#5B6B3B]">Masuk untuk mengakses dashboard admin</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-lg bg-red-50 p-4">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm text-red-700">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf
                    <label class="block">
                        <span class="text-sm font-semibold text-[#344724]">Username</span>
                        <input
                            type="text"
                            name="name"
                            placeholder="admin"
                            value="{{ old('name') }}"
                            required
                            class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        />
                    </label>
                    <label class="block">
                        <span class="text-sm font-semibold text-[#344724]">Password</span>
                        <input
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        />
                    </label>
                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#7D8E52] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#6F7D47]"
                    >
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[#5B6B3B]">
                    Kembali ke
                    <a href="{{ route('home') }}" class="font-semibold text-[#7D8E52] hover:text-[#6F7D47]">
                        halaman utama
                    </a>
                </p>
            </section>
        </div>
    </body>
</html>
