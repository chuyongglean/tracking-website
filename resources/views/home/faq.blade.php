@extends('layouts.base')

@section('title', 'Frequently asked questions')

@section('content')

<!-- Header -->
<section class="bg-primary-900 pt-16 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block rounded-full bg-accent-400 px-4 py-1.5 text-sm font-bold text-primary-900">Support</span>

        <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-medium leading-[1.1] tracking-tight text-white">
            Questions, answered
        </h1>

        <p class="mt-5 mx-auto max-w-2xl text-lg text-primary-100">
            Everything about booking, tracking and delivering a shipment with {{ $settings->site_name }}
        </p>
    </div>
</section>

<!-- Questions -->
<section class="bg-white pb-20 lg:pb-28">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="-mt-12 rounded-2xl bg-white border border-gray-200 shadow-xl p-2 sm:p-3">

            {{-- Every entry comes from the database, so each one can be edited or
                 removed from Admin, Front page management. --}}
            <div x-data="{ open: 0 }" class="divide-y divide-gray-100">
                @forelse ($faqs as $index => $item)
                    <div>
                        <button type="button"
                                @click="open === {{ $index }} ? open = null : open = {{ $index }}"
                                class="w-full flex items-start justify-between gap-6 text-left px-4 sm:px-6 py-5 rounded-xl hover:bg-gray-50 transition"
                                :aria-expanded="open === {{ $index }}">
                            <span class="text-base sm:text-lg font-semibold text-gray-900">{{ $item->question }}</span>

                            <span class="mt-0.5 shrink-0 flex h-8 w-8 items-center justify-center rounded-full transition"
                                  :class="open === {{ $index }} ? 'bg-accent-400 text-primary-900 rotate-180' : 'bg-gray-100 text-gray-500'">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </span>
                        </button>

                        <div x-show="open === {{ $index }}" x-collapse x-cloak>
                            <p class="px-4 sm:px-6 pb-6 -mt-1 text-gray-600 leading-relaxed">
                                {{ $item->answer }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="px-6 py-10 text-center text-gray-500">
                        No questions have been published yet
                    </p>
                @endforelse
            </div>
        </div>

        <!-- Still stuck -->
        <div class="mt-12 rounded-2xl bg-primary-900 px-8 py-10 text-center">
            <h2 class="text-2xl font-semibold text-white">Still need a hand?</h2>
            <p class="mt-3 text-primary-100">
                Our team answers shipping questions around the clock
            </p>

            <div class="mt-7 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ url('/contact') }}"
                   class="group inline-flex items-center justify-center gap-3 rounded-full bg-accent-400 hover:bg-accent-300 pl-6 pr-2 py-2.5 font-bold text-primary-900 transition">
                    Contact support
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-900 text-accent-400 group-hover:translate-x-0.5 transition">
                        <i class="fas fa-arrow-right text-xs"></i>
                    </span>
                </a>

                <a href="{{ url('/order') }}"
                   class="inline-flex items-center justify-center rounded-full border border-white/30 px-7 py-3 font-semibold text-white hover:bg-white/10 transition">
                    Track a shipment
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
