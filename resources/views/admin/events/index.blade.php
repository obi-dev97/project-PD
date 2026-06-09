@extends('layout.app')

@section('title', 'Kelola Event - Admin')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-semibold text-[#233418]">Kelola Event</h1>
            <a href="{{ route('events.create') }}" class="rounded-full bg-[#7D8E52] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Tambah Event</a>
        </div>

        @if (session('success'))
            <div class="rounded-lg bg-green-50 p-4">
                <p class="text-sm text-green-700">{{ session('success') }}</p>
            </div>
        @endif

        @if ($events->count())
            <div class="grid gap-6">
                @foreach ($events as $event)
                    <div class="overflow-hidden rounded-[2rem] bg-white shadow-[0_15px_30px_rgba(182,192,155,0.3)] hover:shadow-[0_20px_40px_rgba(182,192,155,0.4)] transition">
                        <div class="flex gap-6 p-6">
                            @if($event->image_url)
                                <div class="flex-shrink-0">
                                    <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="h-32 w-32 rounded-lg object-cover">
                                </div>
                            @else
                                <div class="flex-shrink-0 h-32 w-32 rounded-lg bg-[#EEF2D4] flex items-center justify-center text-[#7D8E52]">
                                    <span class="text-sm">Tidak ada gambar</span>
                                </div>
                            @endif
                            
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg font-semibold text-[#233418]">{{ $event->title }}</h3>
                                <div class="mt-2 flex flex-wrap gap-4 text-sm text-[#5B6B3B]">
                                    <div class="flex items-center gap-1">
                                        📅 {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                                    </div>
                                    <div class="flex items-center gap-1">
                                        🕐 {{ $event->time }}
                                    </div>
                                    <div class="flex items-center gap-1">
                                        📍 {{ $event->location }}
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-[#5B6B3B] line-clamp-2">{{ $event->description }}</p>
                                <div class="mt-4 flex gap-3">
                                    <a href="{{ route('events.edit', $event) }}" class="inline-block rounded-full bg-[#7D8E52] px-6 py-2 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Edit</a>
                                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-block rounded-full bg-red-100 px-6 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-200">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-[2rem] bg-white p-12 text-center shadow-[0_15px_30px_rgba(182,192,155,0.3)]">
                <p class="text-[#5B6B3B] mb-4">Tidak ada event.</p>
                <a href="{{ route('events.create') }}" class="inline-block rounded-full bg-[#7D8E52] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Buat Event Baru</a>
            </div>
        @endif

        <a href="{{ route('admin') }}" class="inline-block text-sm text-[#7D8E52] hover:text-[#6F7D47] font-semibold">← Kembali ke Dashboard</a>
    </div>
@endsection
