@extends('layout.app')

@section('title', 'About Us - Matcha Café')

@section('content')
    <section class="rounded-[2rem] bg-[#F0F3D9] p-6 shadow-[0_18px_40px_rgba(142,155,97,0.15)] sm:p-8">
        <h1 class="text-3xl font-semibold tracking-tight text-[#2B3A1D] sm:text-4xl">About Us</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-[#4D5C33]">Matcha Café adalah tempat matcha, yang menghadirkan minuman hijau dan sajian manis dengan nuansa alami. Kami percaya setiap cangkir matcha bisa membawa ketenangan dan energi hangat untuk hari Anda.</p>

        <div class="mt-10 grid gap-6 lg:grid-cols-2">
            <div class="rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)]">
                <h2 class="mb-3 text-xl font-semibold text-[#344724]">Menu Spesial</h2>
                <p class="text-sm leading-6 text-[#5B6B3B]">Dari matcha latte klasik hingga pastry hijau, setiap menu dirancang untuk menciptakan rasa segar dan menenangkan.</p>
            </div>
            <div class="rounded-[1.75rem] bg-white p-6 shadow-[0_15px_30px_rgba(182,192,155,0.3)]">
                <h2 class="mb-3 text-xl font-semibold text-[#344724]">Tempat Nyaman</h2>
                <p class="text-sm leading-6 text-[#5B6B3B]">Interior kami memakai warna matcha lembut dan material kayu untuk suasana yang hangat dan ramah untuk bersantai.</p>
            </div>
        </div>
    </section>
@endsection
