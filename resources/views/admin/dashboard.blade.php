<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Admin Dashboard - Matcha Café</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#F6F5E9] text-[#2E3B1E]">
        <div class="flex h-screen flex-col md:flex-row">
            <aside class="w-full border-b border-[#AEB38B] bg-[#D7E5B4] p-6 md:w-64 md:border-b-0 md:border-r">
                <div class="mb-8">
                    <h1 class="text-2xl font-semibold text-[#233418]">Matcha Café</h1>
                    <p class="text-sm text-[#475537]">Admin Dashboard</p>
                </div>
                <nav class="space-y-3">
                    <a href="{{ route('admin') }}" class="block rounded-lg bg-[#7D8E52] px-4 py-2 text-sm font-semibold text-white">Dashboard</a>
                    <a href="{{ route('articles.index') }}" class="block rounded-lg border border-[#7D8E52] px-4 py-2 text-sm font-semibold text-[#2F451E] hover:bg-[#EDF1C5]">Kelola Artikel</a>
                    <a href="{{ route('events.index') }}" class="block rounded-lg border border-[#7D8E52] px-4 py-2 text-sm font-semibold text-[#2F451E] hover:bg-[#EDF1C5]">Kelola Event</a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-[#7D8E52] px-4 py-2 text-sm font-semibold text-[#2F451E] hover:bg-[#EDF1C5]">Logout</button>
                    </form>
                </nav>
            </aside>
            <main class="flex-1 overflow-auto p-6 sm:p-8">
                <div class="mx-auto max-w-4xl">
                    <h2 class="text-3xl font-semibold text-[#233418]">Selamat datang, {{ Auth::user()->name }}!</h2>
                    <p class="mt-2 text-[#475537]">Anda berhasil login ke dashboard admin.</p>

                    <div class="mt-8 grid gap-6 sm:grid-cols-2">
                        <div class="rounded-[2rem] bg-[#EEF2D4] p-8 shadow-[0_18px_40px_rgba(138,148,99,0.15)]">
                            <h3 class="text-xl font-semibold text-[#2B3A1D]">Kelola Artikel</h3>
                            <p class="mt-2 text-sm text-[#5B6B3B]">Buat, edit, dan hapus artikel yang ditampilkan di halaman utama.</p>
                            <a href="{{ route('articles.index') }}" class="mt-4 inline-block rounded-full bg-[#7D8E52] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Kelola Artikel</a>
                        </div>

                        <div class="rounded-[2rem] bg-[#EEF2D4] p-8 shadow-[0_18px_40px_rgba(138,148,99,0.15)]">
                            <h3 class="text-xl font-semibold text-[#2B3A1D]">Kelola Event</h3>
                            <p class="mt-2 text-sm text-[#5B6B3B]">Buat, edit, dan hapus event yang ditampilkan di halaman utama.</p>
                            <a href="{{ route('events.index') }}" class="mt-4 inline-block rounded-full bg-[#7D8E52] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Kelola Event</a>
                        </div>

                        <div class="rounded-[2rem] bg-[#EEF2D4] p-8 shadow-[0_18px_40px_rgba(138,148,99,0.15)]">
                            <h3 class="text-xl font-semibold text-[#2B3A1D]">Informasi Akun</h3>
                            <div class="mt-4 space-y-2 text-sm">
                                <p><span class="font-semibold text-[#344724]">Nama:</span> <span class="text-[#5B6B3B]">{{ Auth::user()->name }}</span></p>
                                <p><span class="font-semibold text-[#344724]">Email:</span> <span class="text-[#5B6B3B]">{{ Auth::user()->email }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
