@extends('layouts.base')

@section('title', 'Privacy policy')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php
    // The admin writes this at Settings > Front Page Content > Terms and
    // Privacy (terms_privacies.description). Until they do, the row holds the
    // seed placeholder, and the built-in policy below is shown instead.
    $custom = isset($terms) ? trim(strip_tags($terms->description ?? '')) : '';
    $useCustom = $custom !== '' && $custom !== 'Terms and privacy placeholder.';
@endphp

<x-page-hero image="legal" size="sm" crumb="Privacy policy" eyebrow="Legal"
             title="Privacy" highlight="policy"
             :intro="'How ' . $settings->site_name . ' collects, uses and protects your information.'" />

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <article data-animate class="legal-prose mx-auto max-w-[860px] rounded-[30px] bg-[#f5f5f5] p-6 sm:p-12">
            @if ($useCustom)
                {!! $terms->description !!}
            @else
                @include('home.legal.privacy-body')
            @endif
        </article>

        <p data-animate class="mx-auto mt-8 max-w-[860px] text-center text-[15px] text-gray-600">
            See also our <a href="{{ url('/terms') }}" class="font-medium text-accent-700 hover:text-accent-800">terms of service</a>,
            or <a href="{{ url('/contact') }}" class="font-medium text-accent-700 hover:text-accent-800">contact us</a> about your data.
        </p>
    </div>
</section>

@endsection
