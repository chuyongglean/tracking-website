@extends('layouts.base')

@section('title', 'Frequently asked questions')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')

<x-page-hero image="faq" size="sm" crumb="FAQ" eyebrow="FAQ"
             title="Questions," highlight="answered"
             :intro="'Everything about booking, tracking and delivering a shipment with ' . $settings->site_name . '.'" />

{{-- The admin-managed FAQs (Settings > Front Page Content), numbered rows like
     the home page so every answer is readable without a click. --}}
<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        @if (($faqs ?? collect())->isNotEmpty())
            <ol data-steps>
                @foreach ($faqs->values() as $i => $faq)
                    <li class="grid gap-3 py-8 lg:grid-cols-2 lg:gap-16 {{ $loop->last ? '' : 'border-b border-gray-200' }}" style="transition-delay: {{ min($i, 8) * 80 }}ms">
                        <div class="flex items-start gap-5">
                            <span data-step-marker class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-medium text-gray-600">{{ $i + 1 }}</span>
                            <h2 class="pt-1.5 font-heading text-lg sm:text-xl font-semibold text-gray-900">{{ $faq->question }}</h2>
                        </div>
                        <p class="pl-[60px] text-base leading-relaxed text-gray-700 lg:pl-0 lg:pt-1.5">{{ $faq->answer }}</p>
                    </li>
                @endforeach
            </ol>
        @else
            <p data-animate class="text-center text-gray-600">No questions have been added yet. <a href="{{ url('/contact') }}" class="font-medium text-accent-700 hover:text-accent-800">Ask us directly</a>.</p>
        @endif
    </div>
</section>

{{-- Still stuck --}}
<div class="p-2">
<section class="panel-dark relative overflow-hidden rounded-[24px]">
    <div class="relative z-10 max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid items-center gap-8 lg:grid-cols-2">
        <div>
            <h2 data-reveal="0" class="font-heading text-4xl sm:text-5xl font-light leading-[1.12] sm:leading-[1.12] tracking-[-0.045em] text-white">Still need a hand?</h2>
            <p data-animate class="mt-4 max-w-[46ch] text-base leading-relaxed text-white/75" style="--d: 150ms">Send us your question and the team will get back to you, or look up a shipment yourself.</p>
        </div>
        <div data-animate class="flex flex-wrap gap-3 lg:justify-end" style="--d: 250ms">
            <x-button href="{{ url('/contact') }}">Contact us</x-button>
            <x-button href="{{ url('/order') }}" variant="ghost-dark">Track a shipment</x-button>
        </div>
    </div>
</section>
</div>

@endsection
