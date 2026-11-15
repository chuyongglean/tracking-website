@php
    if ($settings->redirect_url != null or !empty($settings->redirect_url)) {
        header("Location: $settings->redirect_url", true, 301);
        exit();
    }
@endphp
@extends('layouts.base')

@section('title', 'Terms of service')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')

<x-page-hero image="legal" size="sm" crumb="Terms of service" eyebrow="Legal"
             title="Terms of" highlight="service"
             :intro="'The terms that apply when you use the ' . $settings->site_name . ' website.'" />

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8">
        <article data-animate class="legal-prose mx-auto max-w-[860px] rounded-[30px] bg-[#f5f5f5] p-6 sm:p-12">
            @include('home.legal.terms-body')
        </article>

        <p data-animate class="mx-auto mt-8 max-w-[860px] text-center text-[15px] text-gray-600">
            See also our <a href="{{ url('/privacy') }}" class="font-medium text-accent-700 hover:text-accent-800">privacy policy</a>,
            or <a href="{{ url('/contact') }}" class="font-medium text-accent-700 hover:text-accent-800">contact us</a> with any question.
        </p>
    </div>
</section>

@endsection
