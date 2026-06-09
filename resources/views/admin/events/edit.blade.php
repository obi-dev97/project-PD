@extends('layout.app')

@section('title', 'Edit Event - Admin')

@section('content')
    <div class="space-y-6">
        <h1 class="text-3xl font-semibold text-[#233418]">Edit Event</h1>

        <div class="mx-auto max-w-2xl rounded-[2rem] bg-[#EEF2D4] p-8 shadow-[0_18px_40px_rgba(138,148,99,0.15)]">
            <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <label class="block">
                    <span class="text-sm font-semibold text-[#344724]">Judul Event</span>
                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $event->title) }}"
                        required
                        class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        placeholder="Nama event"
                    />
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-[#344724]">Deskripsi</span>
                    <textarea
                        name="description"
                        required
                        rows="6"
                        class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        placeholder="Deskripsi event..."
                    >{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="text-sm font-semibold text-[#344724]">Tanggal</span>
                        <input
                            type="date"
                            name="date"
                            value="{{ old('date', $event->date) }}"
                            required
                            class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        />
                        @error('date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </label>

                    <label class="block">
                        <span class="text-sm font-semibold text-[#344724]">Jam</span>
                        <input
                            type="time"
                            name="time"
                            value="{{ old('time', $event->time) }}"
                            required
                            class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        />
                        @error('time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm font-semibold text-[#344724]">Lokasi</span>
                    <input
                        type="text"
                        name="location"
                        value="{{ old('location', $event->location) }}"
                        required
                        class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        placeholder="Tempat event"
                    />
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-[#344724]">URL Gambar</span>
                    <input
                        type="url"
                        id="image_url"
                        name="image_url"
                        value="{{ old('image_url', $event->image_url) }}"
                        class="mt-2 w-full rounded-[1.5rem] border border-[#CBD5A6] bg-white px-4 py-3 text-sm text-[#2F451E] focus:border-[#7D8E52] focus:outline-none"
                        placeholder="https://example.com/image.jpg"
                    />
                    @error('image_url')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    @if($event->image_url)
                        <div class="mt-4 rounded-[1.5rem] overflow-hidden bg-white border border-[#CBD5A6]">
                            <img id="image_preview" src="{{ $event->image_url }}" alt="Preview" class="w-full h-48 object-cover">
                        </div>
                    @else
                        <div id="image_preview_container" class="mt-4 rounded-[1.5rem] overflow-hidden bg-white border border-[#CBD5A6] hidden">
                            <img id="image_preview" src="" alt="Preview" class="w-full h-48 object-cover">
                        </div>
                    @endif
                </label>

                <div class="flex gap-4">
                    <button type="submit" class="rounded-full bg-[#7D8E52] px-8 py-3 text-sm font-semibold text-white transition hover:bg-[#6F7D47]">Perbarui Event</button>
                    <a href="{{ route('events.index') }}" class="rounded-full border border-[#CBD5A6] px-8 py-3 text-sm font-semibold text-[#2F451E] hover:bg-[#F0F3D9]">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const imageInput = document.getElementById('image_url');
        const imagePreview = document.getElementById('image_preview');
        const imagePreviewContainer = document.getElementById('image_preview_container');

        if (imageInput) {
            imageInput.addEventListener('change', function() {
                if (this.value) {
                    imagePreview.src = this.value;
                    if (imagePreviewContainer) imagePreviewContainer.classList.remove('hidden');
                    imagePreview.onload = function() {
                        if (imagePreviewContainer) imagePreviewContainer.classList.remove('hidden');
                    };
                } else {
                    if (imagePreviewContainer) imagePreviewContainer.classList.add('hidden');
                }
            });
        }
    </script>
@endsection
