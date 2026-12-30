
@extends('layouts.app')

@section('title', 'Home | Digital Innovation Summit')

@section('content')

<style>
    .hero-bg {
        background-image:
            linear-gradient(
                90deg,
                rgba(0, 15, 20, 0.82),
                rgba(0, 15, 20, 0.35),
                rgba(0, 0, 0, 0.15)
            ),
            url('{{ asset("asset/hero.jpg") }}');

        background-size: cover;
        background-position: right;
    }

    .event-card {
        background: linear-gradient(
            145deg,
            #233bff,
            #3110bd 60%,
            #08005c
        );
    }

    .support-card {
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(15px);
    }
</style>

<section class="hero-bg relative min-h-screen overflow-hidden">

    <!-- Navbar -->
    <nav class="absolute top-0 z-20 flex w-full items-center justify-between px-6 py-6 md:px-16">

        <a href="{{ route('home') }}"
           class="text-xl font-extrabold tracking-wider text-white">
            KAIRAVPARAMA<span class="text-blue-400">.</span>
        </a>

        <div class="hidden items-center gap-8 text-sm font-medium text-white md:flex">
            <a href="{{ route('home') }}" class="hover:text-blue-400">Home</a>
            <a href="{{ route('about') }}" class="hover:text-blue-400">About</a>
            <a href="{{route('product')}}" class="hover:text-blue-400">Product</a>
            <a href="{{route('product')}}" class="hover:text-blue-400">contact</a>
        </div>

        <a href="#event"
           class="rounded-full border border-white/50 px-6 py-3 text-xs font-bold text-white hover:bg-white hover:text-black">
            REGISTER NOW
        </a>

    </nav>

    <!-- Hero Content -->
    <div class="relative z-10 flex min-h-screen items-center px-6 pb-48 pt-32 md:px-16">

        <div class="max-w-2xl">

            <p class="mb-5 text-xs font-bold tracking-widest text-white/80">
                PT. KAIRAV PRAMA GROUP
            </p>

            <h1 class="text-5xl font-black uppercase leading-tight tracking-tight text-white md:text-7xl">
                MEMUDAHKAN<br>
                PENGADAAAN<br>
                ANDA
            </h1>

            <div class="mt-8 flex flex-col items-start gap-5 sm:flex-row sm:items-center">

                <a href="{{ route('about') }}"
                   class="flex items-center gap-5 rounded-full bg-gradient-to-r from-blue-700 to-violet-600 py-2 pl-6 pr-2 text-xs font-bold text-white transition hover:scale-105">

                    Discover Now

                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-lg text-blue-700">
                        ↗
                    </span>
                </a>

                <p class="max-w-xs text-xs leading-relaxed text-white">
                    Perusahaan yang bergerak dibidang IT, Alkes dan elektronik
                </p>

            </div>

        </div>

    </div>

    <!-- Information Cards -->
    <div id="event"
         class="absolute bottom-12 right-6 z-20 flex flex-col gap-3 sm:right-12 sm:flex-row md:right-16">

        <!-- Date -->
        <div class="event-card flex h-36 w-52 flex-col justify-between rounded-2xl p-5 shadow-2xl transition hover:-translate-y-2">

            <h3 class="text-L font-extrabold leading-tight text-white">
                PROMO TAHUN BARU<br>
                DISKON 10% INSTALLASI <BR>
                CCTV
            </h3>

            <p class="text-[10px] text-white/80">
                Las Vegas, NV, USA
            </p>

        </div>

        <!-- Support -->
        <div id="contact"
             class="support-card flex h-36 w-52 flex-col justify-between rounded-2xl border border-white/10 p-5 shadow-2xl">

            <p class="text-[10px] font-bold text-white/70">
                24/7 SUPPORT
            </p>

            <div>
                <h3 class="text-sm font-extrabold text-white">
                    +1890 123 4567
                </h3>

                <p class="mt-2 text-[10px] text-white/70">
                    support@example.com
                </p>
            </div>

        </div>

    </div>

    <!-- Slider Indicator -->
    <div class="absolute bottom-8 left-6 z-20 flex gap-4 md:left-16">

        <span class="h-2 w-2 rounded-full bg-violet-500"></span>
        <span class="h-2 w-2 rounded-full bg-white/50"></span>
        <span class="h-2 w-2 rounded-full bg-white/50"></span>

    </div>

</section>
<section>

</section>

@endsection
