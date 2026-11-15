@extends('layouts.base')

@section('title', 'Request a quote')

{{-- The hero renders the nav inside itself. --}}
@section('own_header', 'hero')

@section('content')
@php
    $field = 'w-full rounded-lg border-0 bg-white px-4 py-3 text-[15px] text-gray-900 ring-1 ring-inset ring-gray-200 placeholder-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-500';
    $label = 'mb-1.5 block text-sm font-medium text-gray-700';
@endphp

<x-page-hero image="quote" size="sm" crumb="Get a quote" eyebrow="Get a quote"
             title="Tell us what" highlight="you are shipping"
             intro="Send the details and we will come back to you with a price and the best way to send it." />

<section class="py-20 lg:py-[120px] bg-white">
    <div class="max-w-[1372px] mx-auto px-4 sm:px-6 lg:px-8 grid gap-12 lg:grid-cols-12 lg:gap-16">

        {{-- Form: field names, validation and messages are the controller's
             (HomePageController::sendquote), unchanged. --}}
        <div class="lg:col-span-7" data-animate="left">
            <div class="rounded-[30px] bg-[#f5f5f5] p-6 sm:p-10">
                <h2 class="font-heading text-2xl sm:text-3xl font-normal tracking-[-0.03em] text-gray-900">Shipment details</h2>

                @if (session('success'))
                    <p class="mt-5 flex items-start gap-3 rounded-xl bg-green-50 p-4 text-green-800 ring-1 ring-inset ring-green-200" role="status">
                        <i class="fas fa-circle-check mt-0.5" aria-hidden="true"></i>{{ session('success') }}
                    </p>
                @endif
                @if (session('error'))
                    <p class="mt-5 flex items-start gap-3 rounded-xl bg-red-50 p-4 text-red-800 ring-1 ring-inset ring-red-200" role="alert">
                        <i class="fas fa-circle-exclamation mt-0.5" aria-hidden="true"></i>{{ session('error') }}
                    </p>
                @endif
                @if ($errors->any())
                    <ul class="mt-5 space-y-1 rounded-xl bg-red-50 p-4 text-sm text-red-800 ring-1 ring-inset ring-red-200" role="alert">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form method="POST" action="{{ route('sendquote') }}" class="mt-6 grid gap-5 sm:grid-cols-2">
                    @csrf
                    <div>
                        <label for="name" class="{{ $label }}">Your name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="email" class="{{ $label }}">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="phone" class="{{ $label }}">Phone <span class="font-normal text-gray-400">(optional)</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="freight_type" class="{{ $label }}">Freight type</label>
                        <select id="freight_type" name="freight_type" required class="{{ $field }}">
                            @foreach (['Air Freight', 'Ocean Freight', 'Road Freight', 'Warehousing', 'Packaging and Storage'] as $type)
                                <option value="{{ $type }}" @selected(old('freight_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="departure_country" class="{{ $label }}">Collecting from</label>
                        <input type="text" id="departure_country" name="departure_country" value="{{ old('departure_country') }}" required placeholder="City and country" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="recipient_country" class="{{ $label }}">Delivering to</label>
                        <input type="text" id="recipient_country" name="recipient_country" value="{{ old('recipient_country') }}" required placeholder="City and country" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="weight" class="{{ $label }}">Total weight</label>
                        <input type="text" id="weight" name="weight" value="{{ old('weight') }}" required placeholder="e.g. 450 kg or 3 pallets" class="{{ $field }}">
                    </div>
                    <div>
                        <label for="expected_delivery_date" class="{{ $label }}">Needed by <span class="font-normal text-gray-400">(optional)</span></label>
                        <input type="date" id="expected_delivery_date" name="expected_delivery_date" value="{{ old('expected_delivery_date') }}" class="{{ $field }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="details" class="{{ $label }}">What are you shipping? <span class="font-normal text-gray-400">(optional)</span></label>
                        <textarea id="details" name="details" rows="4" maxlength="2000" placeholder="Contents, dimensions, anything fragile or time sensitive" class="{{ $field }}">{{ old('details') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <x-button icon="fa-paper-plane">Send request</x-button>
                    </div>
                </form>
            </div>
        </div>

        {{-- What happens next --}}
        <div class="lg:col-span-5">
            <x-section-heading align="left" eyebrow="What happens next" title="A price, then you decide" />

            <ol class="mt-8 space-y-4" data-animate-group="110">
                @foreach ([
                    ['We review the details', 'We check the route, the freight type and what you need, and ask if anything is missing.'],
                    ['You get a quote', 'A price and the best way to send it, with how long each option takes.'],
                    ['We book and collect', 'Say yes and we arrange collection; your tracking number comes with the booking.'],
                ] as $i => [$title, $body])
                    <li data-animate class="flex gap-4 rounded-2xl bg-[#f5f5f5] p-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-400 font-heading font-semibold text-primary-900">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="font-heading text-lg font-medium text-gray-900">{{ $title }}</h3>
                            <p class="mt-1 text-[15px] leading-relaxed text-gray-600">{{ $body }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <p data-animate class="mt-6 text-[15px] text-gray-600">
                Prefer email? Write to
                <a href="mailto:{{ $settings->contact_email }}" class="font-medium text-accent-700 hover:text-accent-800">{{ $settings->contact_email }}</a>.
            </p>
        </div>
    </div>
</section>

@endsection
