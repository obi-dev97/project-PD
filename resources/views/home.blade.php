@extends('layout.app')

@section('title', 'Home - Matcha Café')

@section('content')
    <section class="min-h-[85vh] rounded-[2rem] bg-[#EEF2D4] p-6 shadow-[0_18px_40px_rgba(138,148,99,0.15)] sm:p-8">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:gap-10">
            <div class="flex-1 space-y-4">
                <span class="inline-flex rounded-full bg-[#7D8E52] px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.24em] text-[#F4F5E5]">Berita Matcha Terbaru</span>
                <h1 class="text-3xl font-semibold tracking-tight text-[#233418] sm:text-4xl">Selamat datang di Matcha Café</h1>
                <p class="max-w-3xl text-base leading-7 text-[#475537]">Temukan berita terkini tentang matcha, sajian baru, dan inspirasi gaya hidup hijau yang lembut untuk acara santai ataupun momen bekerja.</p>
            </div>

            <div class="flex-1 overflow-hidden rounded-[2rem] bg-white shadow-[0_15px_30px_rgba(182,192,155,0.25)]">
                <img
                    src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=600&q=80"
                    alt="Ilustrasi matcha"
                    class="h-full w-full min-h-[320px] object-cover"
                />
            </div>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @forelse ($articles as $article)
                <article class="card rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)] transition hover:shadow-[0_20px_40px_rgba(182,192,155,0.4)]">
                    @if ($article->image_url)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="mb-4 h-40 w-full rounded-lg object-cover" />
                    @endif
                    <h2 class="mb-3 text-xl font-semibold text-[#344724]">{{ $article->title }}</h2>
                    <p class="text-sm leading-6 text-[#5B6B3B]">{{ Str::limit($article->description, 100) }}</p>
                </article>
            @empty
                <div class="col-span-3 rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)] text-center">
                    <p class="text-[#5B6B3B]">Belum ada artikel. Kembali lagi nanti!</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Events Section -->
    <section class="mt-12 space-y-6">
        <div class="space-y-2">
            <span class="inline-flex rounded-full bg-[#7D8E52] px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.24em] text-[#F4F5E5]">Event Mendatang</span>
            <h2 class="text-3xl font-semibold tracking-tight text-[#233418]">Event Matcha Café</h2>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @forelse ($events as $event)
                <div class="rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)] transition hover:shadow-[0_20px_40px_rgba(182,192,155,0.4)]">
                    @if ($event->image_url)
                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="mb-4 h-40 w-full rounded-lg object-cover" />
                    @else
                        <div class="mb-4 h-40 w-full rounded-lg bg-[#EEF2D4] flex items-center justify-center text-[#7D8E52]">
                            <span class="text-sm">Tidak ada gambar</span>
                        </div>
                    @endif
                    <h3 class="mb-2 text-lg font-semibold text-[#344724]">{{ $event->title }}</h3>
                    <div class="space-y-2 mb-3 text-sm text-[#5B6B3B]">
                        <div class="flex items-center gap-2">
                            <span>📅</span>
                            <span>{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span>🕐</span>
                            <span>{{ $event->time }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span>📍</span>
                            <span>{{ $event->location }}</span>
                        </div>
                    </div>
                    <p class="text-sm leading-6 text-[#5B6B3B]">{{ Str::limit($event->description, 100) }}</p>
                </div>
            @empty
                <div class="col-span-3 rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)] text-center">
                    <p class="text-[#5B6B3B]">Belum ada event. Kembali lagi nanti!</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
