@extends('layouts.base')

@section('title', 'Request a quote')

@section('content')

<!-- Header -->
<section class="bg-primary-900 pt-16 pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block rounded-full bg-accent-400 px-4 py-1.5 text-sm font-bold text-primary-900">Quote</span>

        <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl font-medium leading-[1.1] tracking-tight text-white">
            Tell us what you are shipping
        </h1>

        <p class="mt-5 mx-auto max-w-2xl text-lg text-primary-100">
            Send the details and we will come back with a price, usually the same business day
        </p>
    </div>
</section>

<!-- Form -->
<section class="bg-white pb-20 lg:pb-28">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="-mt-12 rounded-2xl bg-white border border-gray-200 shadow-xl p-6 sm:p-10">

            @if (session('success'))
                <div class="mb-8 flex items-start gap-3 rounded-xl bg-green-50 border-l-4 border-green-500 p-4">
                    <i class="fas fa-check-circle text-green-600 mt-0.5"></i>
                    <p class="text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-8 flex items-start gap-3 rounded-xl bg-red-50 border-l-4 border-red-500 p-4">
                    <i class="fas fa-exclamation-triangle text-red-600 mt-0.5"></i>
                    <p class="text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-8 rounded-xl bg-red-50 border-l-4 border-red-500 p-4">
                    <p class="font-semibold text-red-800 mb-1">Please check the form</p>
                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('sendquote') }}" class="space-y-6">
                @csrf

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Your name <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="freight_type" class="block text-sm font-semibold text-gray-900 mb-2">Freight type <span class="text-red-500">*</span></label>
                        <select id="freight_type" name="freight_type" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition bg-white">
                            @foreach (['Air Freight', 'Ocean Freight', 'Road Freight', 'Warehousing', 'Packaging and Storage'] as $type)
                                <option value="{{ $type }}" {{ old('freight_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="departure_country" class="block text-sm font-semibold text-gray-900 mb-2">Collecting from <span class="text-red-500">*</span></label>
                        <input type="text" id="departure_country" name="departure_country" value="{{ old('departure_country') }}" required
                               placeholder="City and country"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="recipient_country" class="block text-sm font-semibold text-gray-900 mb-2">Delivering to <span class="text-red-500">*</span></label>
                        <input type="text" id="recipient_country" name="recipient_country" value="{{ old('recipient_country') }}" required
                               placeholder="City and country"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="weight" class="block text-sm font-semibold text-gray-900 mb-2">Total weight <span class="text-red-500">*</span></label>
                        <input type="text" id="weight" name="weight" value="{{ old('weight') }}"
                               placeholder="e.g. 40 kg or 2 pallets" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="expected_delivery_date" class="block text-sm font-semibold text-gray-900 mb-2">Needed by</label>
                        <input type="date" id="expected_delivery_date" name="expected_delivery_date" value="{{ old('expected_delivery_date') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>
                </div>

                <div>
                    <label for="details" class="block text-sm font-semibold text-gray-900 mb-2">What are you shipping?</label>
                    <textarea id="details" name="details" rows="4"
                              placeholder="Contents, dimensions, anything fragile or time sensitive"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">{{ old('details') }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit"
                            class="group inline-flex items-center gap-3 rounded-full bg-accent-400 hover:bg-accent-300 pl-7 pr-2 py-3 font-bold text-primary-900 transition">
                        Send request
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-900 text-accent-400 group-hover:translate-x-0.5 transition">
                            <i class="fas fa-arrow-right text-xs"></i>
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Alternatives -->
        <div class="mt-10 grid sm:grid-cols-3 gap-4">
            <a href="mailto:{{ $settings->contact_email }}" class="rounded-2xl border border-gray-200 p-6 text-center hover:border-primary-300 hover:shadow-lg transition">
                <span class="flex h-12 w-12 mx-auto items-center justify-center rounded-full bg-primary-50 text-primary-600 mb-3">
                    <i class="fas fa-envelope"></i>
                </span>
                <p class="font-semibold text-gray-900">Email us</p>
                <p class="text-sm text-gray-500 break-all">{{ $settings->contact_email }}</p>
            </a>

            @if ($settings->whatsapp)
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->whatsapp) }}" class="rounded-2xl border border-gray-200 p-6 text-center hover:border-primary-300 hover:shadow-lg transition">
                    <span class="flex h-12 w-12 mx-auto items-center justify-center rounded-full bg-primary-50 text-primary-600 mb-3">
                        <i class="fas fa-phone"></i>
                    </span>
                    <p class="font-semibold text-gray-900">Call us</p>
                    <p class="text-sm text-gray-500">{{ $settings->whatsapp }}</p>
                </a>
            @endif

            <a href="{{ url('/order') }}" class="rounded-2xl border border-gray-200 p-6 text-center hover:border-primary-300 hover:shadow-lg transition">
                <span class="flex h-12 w-12 mx-auto items-center justify-center rounded-full bg-primary-50 text-primary-600 mb-3">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <p class="font-semibold text-gray-900">Track a shipment</p>
                <p class="text-sm text-gray-500">Already shipped with us</p>
            </a>
        </div>
    </div>
</section>

@endsection
