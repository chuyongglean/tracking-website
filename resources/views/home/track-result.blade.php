@extends('layouts.base')

@section('title', 'Tracking result')

@section('content')
<!-- Add Leaflet CSS and JS for a free, open-source mapping solution -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
      integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
      crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
      integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
      crossorigin=""></script>

<!-- Custom map styling -->
<style>
    #shipment_map {
        position: relative !important;
        overflow: hidden;
        border-radius: 0.5rem;
    }
    /* Fix the map to prevent movement and make it fixed within the card */
    .leaflet-container {
        position: absolute !important;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1;
    }
    /* Prevent the map from overflowing its container */
    .leaflet-pane {
        z-index: 1;
    }

    /* In-flight plane. The one on the progress bar rides out to the
       percentage reached and the one on the map flies from the origin to
       where the shipment is now. Both are moved by the script at the foot
       of this view, so they opt out of the layout's universal
       `* { transition: all .3s }`, which would otherwise drag a frame
       behind. The inner wrapper carries a small jitter so the plane always
       reads as moving, even once it has stopped at its mark. */
    [data-ship-progress-fill],
    [data-ship-progress-plane],
    .ship-map-plane-icon {
        transition: none !important;
    }
    .ship-map-plane-icon {
        background: transparent;
        border: 0;
    }
    .ship-map-plane {
        width: 36px;
        height: 36px;
        transition: transform .6s ease;
        will-change: transform;
        filter: drop-shadow(0 0 1.5px #fff) drop-shadow(0 0 1.5px #fff) drop-shadow(0 2px 3px rgba(0, 0, 0, .35));
    }
    .ship-map-plane .ship-plane-shake,
    .ship-map-plane svg {
        width: 100%;
        height: 100%;
    }
    .ship-plane-shake {
        display: block;
        animation: ship-plane-shake .4s linear infinite;
    }
    @keyframes ship-plane-shake {
        0%   { transform: translate(0, 0) rotate(0deg); }
        20%  { transform: translate(.6px, -1.1px) rotate(-2deg); }
        40%  { transform: translate(-.5px, .8px) rotate(1.5deg); }
        60%  { transform: translate(.8px, .5px) rotate(-1deg); }
        80%  { transform: translate(-.7px, -.7px) rotate(2deg); }
        100% { transform: translate(0, 0) rotate(0deg); }
    }
    /* Route on the map: the leg already flown is solid; the leg still to fly
       is dashed, and its dashes stream toward the destination so the line
       itself reads as the plane's direction of travel. The path is drawn from
       the plane's position to the destination, so a negative offset moves the
       dashes forward along it. */
    .route-ahead {
        animation: route-march 1.1s linear infinite;
    }
    @keyframes route-march {
        to { stroke-dashoffset: -24; }
    }
    @media (prefers-reduced-motion: reduce) {
        .ship-plane-shake {
            animation: none;
        }
        .ship-map-plane {
            transition: none;
        }
        .route-ahead {
            animation: none;
        }
    }
</style>

<div class="bg-gray-50 py-8 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 800)">
            <!-- Loading State -->
            <div x-show="loading" class="flex flex-col items-center justify-center p-8 bg-white rounded-xl shadow-lg">
                <div class="w-16 h-16 border-4 border-accent-600 border-t-transparent rounded-full animate-spin mb-4"></div>
                <h4 class="text-lg font-medium text-gray-700">
                    Fetching Result for Tracking Number: {{ $courier->trackingnumber }}...
                </h4>
            </div>

            <!-- Tracking Result Container -->
            <div x-show="!loading" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100">

                <!-- Header & Navigation -->
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path><path d="m7.5 4.27 9 5.15"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><line x1="12" x2="12" y1="22" y2="12"></line><circle cx="18.5" cy="15.5" r="2.5"></circle><path d="M20.27 17.27 22 19"></path></svg>
                            <h1 class="text-2xl font-bold text-gray-800">Shipment Tracking</h1>
                        </div>
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <a href="/" class="flex items-center hover:text-accent-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                Home
                            </a>
                            <span>/</span>
                            <span>Tracking</span>
                        </div>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-accent-600 hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-600 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg>
                            Back to Home
                        </a>
                    </div>
                </div>

                <!-- Tracking Summary Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="px-6 py-5 border-b border-gray-200 bg-gradient-to-r from-accent-700 to-accent-600">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="mb-4 md:mb-0">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white/90 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3"></path><path d="M21 16v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3"></path><path d="M4 12h16"></path><path d="M9 12v4"></path><path d="M15 12v4"></path><path d="M13 12v1"></path><path d="M11 12v1"></path></svg>
                                    <h2 class="text-xl font-bold text-white">Tracking Number</h2>
                                </div>
                                <div class="mt-2 font-mono text-2xl md:text-3xl font-bold text-white opacity-90 flex items-center">
                                    {{ $courier->trackingnumber }}
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-white text-accent-800">
                                        Verified
                                    </span>
                                </div>
                            </div>
                            <div class="flex flex-col">
                                <div class="flex items-center px-4 py-2 bg-white/20 backdrop-filter backdrop-blur-sm rounded-lg mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-white" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <span class="text-white font-medium">Current Status:</span>
                                    {{-- In transit is the brand navy: a gold badge would vanish on this gold
                                         header. Delivered green and customs orange match the step
                                         tracker; the 700s keep white text above 5:1. --}}
                                    <div class="ml-2 px-2 py-0.5 rounded-full {{ $courier->status === 'Delivered' ? 'bg-green-700' : ($courier->status === 'Custom Hold' ? 'bg-orange-700' : 'bg-primary-900') }} text-white text-sm font-medium">
                                        {{ $courier->status }}
                                    </div>
                                </div>
                                {{-- <div class="flex items-center text-white text-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 opacity-80" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <span class="opacity-90">Last Updated: {{ \Carbon\Carbon::parse($tracks->sortByDesc('created_at')->first()->created_at ?? $courier->updated_at)->format('M d, Y - h:i A') }}</span>
                                </div> --}}
                            </div>
                        </div>
                    </div>

                    <!-- Shipment Information -->
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Sender Information -->
                            <div class="space-y-3 bg-accent-50/60 p-4 rounded-lg border border-accent-100">
                                <div class="flex items-center text-accent-700 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <h3 class="text-base font-semibold">Sender Information</h3>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span class="font-medium text-gray-800">{{$courier->sname}}</span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0 mt-0.5" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        <span class="font-medium text-gray-700">{{$courier->saddress}}</span>
                                    </div>
                                    {{-- Sender phone and email, like the receiver card. Shown only when
                                         set: shipments created before these fields were saved have none. --}}
                                    @if (!empty($courier->sphone))
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        <span class="font-medium text-gray-700">{{ $courier->sphone }}</span>
                                    </div>
                                    @endif
                                    @if (!empty($courier->semail))
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"></path><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"></path></svg>
                                        <span class="font-medium text-gray-700 break-all">{{ $courier->semail }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Receiver Information -->
                            <div class="space-y-3 bg-accent-50/60 p-4 rounded-lg border border-accent-100">
                                <div class="flex items-center text-accent-700 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                    <h3 class="text-base font-semibold">Receiver Information</h3>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                        <span class="font-medium text-gray-800">{{$courier->name}}</span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0 mt-0.5" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        <span class="font-medium text-gray-700">{{$courier->address}}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                        <span class="font-medium text-gray-700">{{$courier->phone}}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"></path><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"></path></svg>
                                        <span class="font-medium text-gray-700">{{$courier->email}}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Shipment Details -->
                            <div class="space-y-3 bg-accent-50/60 p-4 rounded-lg border border-accent-100">
                                <div class="flex items-center text-accent-700 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect><path d="M12 11h4"></path><path d="M12 16h4"></path><path d="M8 11h.01"></path><path d="M8 16h.01"></path></svg>
                                    <h3 class="text-base font-semibold">Shipment Details</h3>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2v-4h2"></path><circle cx="17" cy="8" r="2"></circle><rect x="3" y="3" width="18" height="18" rx="2"></rect></svg>
                                        <span class="text-gray-500 mr-2">Weight:</span>
                                        <span class="font-medium text-gray-800">{{ $courier->weight }} kg</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"></path><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"></path><circle cx="12" cy="12" r="2"></circle><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"></path><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"></path></svg>
                                        <span class="text-gray-500 mr-2">Freight type:</span>
                                        <span class="font-medium text-gray-800">{{ $courier->freight_type }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                        <span class="text-gray-500 mr-2">Shipped:</span>
                                        <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($courier->date_shipped)->format('M d, Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Status Information -->
                            <div class="space-y-3 bg-accent-50/60 p-4 rounded-lg border border-accent-100">
                                <div class="flex items-center text-accent-700 mb-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                                    <h3 class="text-base font-semibold">Status Information</h3>
                                </div>
                                <div class="space-y-2 text-sm">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"></path><path d="M12 6v6l4 2"></path></svg>
                                        <span class="text-gray-500 mr-2">Status:</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $courier->status === 'Delivered' ? 'bg-green-100 text-green-800' : ($courier->status === 'Custom Hold' ? 'bg-orange-100 text-orange-800' : 'bg-accent-100 text-accent-800') }}">
                                            {{ $courier->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-500 mr-2 flex-shrink-0" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                        <span class="text-gray-500 mr-2">Location:</span>
                                        <span class="font-medium text-gray-800">{{ $courier->location }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipment Progress Tracker -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800">Shipment Progress</h3>
                    </div>
                    <div class="p-6">
                        @php
                            // Delivery progress as a percentage. Nothing on the shipment
                            // stores one, so it comes from the furthest step reached, the
                            // same reading the step tracker below gives: the current status
                            // sets it, and an earlier leg that got further (customs cleared,
                            // now on the final leg) keeps it from going backwards. The plane
                            // on the bar and the one on the map both ride on this number.
                            $progressScale = [
                                'Order Confirmed'   => 8,
                                'Picked by Courier' => 30,
                                'On The Way'        => 55,
                                'Custom Hold'       => 78,
                                'Delivered'         => 100,
                            ];
                            $progressPercent = $progressScale[$courier->status] ?? 8;
                            if ($courier->status !== 'Delivered') {
                                foreach ($tracks as $t) {
                                    if ($t->status !== 'Delivered' && ($progressScale[$t->status] ?? 0) > $progressPercent) {
                                        $progressPercent = $progressScale[$t->status];
                                    }
                                }
                                if ($courier->status === 'On The Way' && $tracks->contains('status', 'Custom Hold')) {
                                    $progressPercent = 90; // cleared customs, on the final leg
                                }
                            }
                            // green-500 once delivered, orange-500 in customs, accent-600 otherwise:
                            // the same colours the step tracker paints those states in
                            $progressColor = $courier->status === 'Delivered' ? '#22c55e'
                                : ($courier->status === 'Custom Hold' ? '#f97316' : '#a16207');

                            // The icon that rides the progress bar and the map matches how the
                            // shipment travels: a plane for air, a container ship for sea, a
                            // locomotive for rail and a lorry for road. Shipments saved before
                            // freight types existed keep the plane. Every icon is drawn in a
                            // 64x64 box facing east (right) and filled with currentColor.
                            $ft = strtolower((string) $courier->freight_type);
                            $vehicle = str_contains($ft, 'air') ? 'plane'
                                : (str_contains($ft, 'sea') || str_contains($ft, 'ocean') ? 'ship'
                                : (str_contains($ft, 'rail') ? 'train'
                                : (str_contains($ft, 'road') || str_contains($ft, 'land') || str_contains($ft, 'truck') ? 'truck' : 'plane')));
                            $vehicleSvg = [
                                'plane' => '<path d="M62 32c0-3-4-5-8-5H40L22 6h-7l9 21H12L6 20H2l3 12-3 12h4l6-7h12l-9 21h7l18-21h14c4 0 8-2 8-5z"/>',
                                'truck' => '<path d="M3 15h35v29H3z"/><path fill-rule="evenodd" d="M40 23h12.5L61 34v10H40V23zm4 4v8h12l-5.2-8H44z"/><circle cx="14" cy="47" r="6.5"/><circle cx="50" cy="47" r="6.5"/><circle cx="14" cy="47" r="2.6" fill="#fff"/><circle cx="50" cy="47" r="2.6" fill="#fff"/>',
                                'ship'  => '<path d="M2 37h60l-9 15H11z"/><path d="M6 19h12v18H6z"/><path d="M9 11h5v8H9z"/><path d="M21 28h9v9h-9zm11 0h9v9h-9zm11 0h9v9h-9zM32 19h9v9h-9zm11 0h9v9h-9z"/>',
                                'train' => '<path fill-rule="evenodd" d="M4 15h41c9.5 0 15 9 15 19v10H4V15zm6 6v8h8v-8h-8zm12 0v8h8v-8h-8zm12 0v8h8v-8h-8zm12 0v8h9c-1.2-4.4-4-8-9-8z"/><circle cx="14" cy="48" r="4.5"/><circle cx="28" cy="48" r="4.5"/><circle cx="48" cy="48" r="4.5"/><path d="M1 54h62v3H1z"/>',
                            ][$vehicle];
                            $vehicleLabel = ['plane' => 'Plane', 'truck' => 'Truck', 'ship' => 'Ship', 'train' => 'Train'][$vehicle];
                        @endphp

                        <!-- Delivery progress: the vehicle (plane, truck, ship or train, by freight type) rides out to the percentage reached and stops there -->
                        <div class="mb-10" data-ship-progress data-percent="{{ $progressPercent }}">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm font-medium text-gray-700">Delivery progress</span>
                                <span class="text-sm font-semibold text-gray-900"><span data-ship-progress-value>0</span>%</span>
                            </div>
                            <div class="relative h-3 rounded-full bg-gray-200" role="progressbar" aria-label="Delivery progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progressPercent }}">
                                <div class="absolute inset-y-0 left-0 rounded-full" data-ship-progress-fill style="width: 0%; background-color: {{ $progressColor }};"></div>
                                <span class="absolute top-1/2 z-10 flex h-10 w-10 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white shadow-lg ring-1 ring-gray-900/10" data-ship-progress-plane style="left: 0%; color: {{ $progressColor }};">
                                    <span class="ship-plane-shake">
                                        <svg data-ship-plane-svg data-vehicle="{{ $vehicle }}" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">{!! $vehicleSvg !!}</svg>
                                    </span>
                                </span>
                            </div>
                        </div>

                        @php
                            // Check if any track has a specific status
                            $hasPickedByCourier = $tracks->contains('status', 'Picked by Courier');
                            $hasOnTheWay = $tracks->contains('status', 'On The Way');
                            $hasCustomHold = $tracks->contains('status', 'Custom Hold');
                            $hasDelivered = $tracks->contains('status', 'Delivered');
                        @endphp

                        <div class="relative">
                            <!-- Progress Lines -->
                            <div class="hidden md:flex absolute top-1/2 left-0 w-full h-1 transform -translate-y-1/2 z-0">
                                <!-- Line 1: Order Confirmed to Picked -->
                                <div class="h-full flex-1 {{ $hasPickedByCourier ? 'bg-accent-600' : 'bg-gray-200' }}"></div>

                                <!-- Line 2: Picked to On The Way -->
                                <div class="h-full flex-1 {{ $hasOnTheWay ? 'bg-accent-600' : 'bg-gray-200' }}"></div>

                                <!-- Line 3: On The Way to Custom Hold -->
                                <div class="h-full flex-1 {{ $hasCustomHold ? 'bg-orange-500' : 'bg-gray-200' }}"></div>

                                <!-- Line 4: Custom Hold to Delivered -->
                                <div class="h-full flex-1 {{ $hasDelivered ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                            </div>

                            <!-- Mobile Progress Line with Colored Segments -->
                            <div class="md:hidden absolute top-0 left-8 h-full z-0 flex flex-col">
                                <!-- Line 1: To Picked -->
                                <div class="w-1 flex-1 {{ $hasPickedByCourier ? 'bg-accent-600' : 'bg-gray-200' }}"></div>

                                <!-- Line 2: To On The Way -->
                                <div class="w-1 flex-1 {{ $hasOnTheWay ? 'bg-accent-600' : 'bg-gray-200' }}"></div>

                                <!-- Line 3: To Custom Hold -->
                                <div class="w-1 flex-1 {{ $hasCustomHold ? 'bg-orange-500' : 'bg-gray-200' }}"></div>

                                <!-- Line 4: To Delivered -->
                                <div class="w-1 flex-1 {{ $hasDelivered ? 'bg-green-500' : 'bg-gray-200' }}"></div>
                            </div>

                            <!-- Progress Steps -->
                            <div class="flex flex-col md:flex-row justify-between relative z-10">
                                <!-- Step 1: Order Confirmed -->
                                <div class="flex md:block md:text-center mb-8 md:mb-0">
                                    <div class="flex-shrink-0 flex items-center justify-center w-16 h-16 md:mx-auto rounded-full bg-accent-600 text-white shadow-lg border-4 border-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                    </div>
                                    <div class="ml-4 md:ml-0 md:mt-3">
                                        <h4 class="text-sm font-semibold text-gray-900">Order Confirmed</h4>
                                        <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($courier->date_shipped)->format('M d, Y') }}</p>
                                    </div>
                                </div>

                                <!-- Step 2: Picked by Courier -->
                                <div class="flex md:block md:text-center mb-8 md:mb-0">
                                    <div class="flex-shrink-0 flex items-center justify-center w-16 h-16 md:mx-auto rounded-full {{ $hasPickedByCourier ? 'bg-accent-600 text-white' : 'bg-gray-200 text-gray-400' }} shadow-lg border-4 border-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"></path><path d="M3 11v5a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v2H7v-2a2 2 0 0 0-4 0Z"></path><path d="M5 11V9"></path><path d="M19 11V9"></path></svg>
                                    </div>
                                    <div class="ml-4 md:ml-0 md:mt-3">
                                        <h4 class="text-sm font-semibold {{ $hasPickedByCourier ? 'text-gray-900' : 'text-gray-500' }}">Picked by Courier</h4>
                                        @if($hasPickedByCourier)
                                            @php
                                                $pickedTrack = $tracks->firstWhere('status', 'Picked by Courier');
                                            @endphp
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($pickedTrack->created_at)->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Step 3: On The Way -->
                                <div class="flex md:block md:text-center mb-8 md:mb-0">
                                    <div class="flex-shrink-0 flex items-center justify-center w-16 h-16 md:mx-auto rounded-full {{ $hasOnTheWay ? 'bg-accent-600 text-white' : 'bg-gray-200 text-gray-400' }} shadow-lg border-4 border-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"></path><path d="M20 17V9l-4-4H2"></path><path d="M13 5v4h7"></path><circle cx="7" cy="17" r="2"></circle><circle cx="17" cy="17" r="2"></circle></svg>
                                    </div>
                                    <div class="ml-4 md:ml-0 md:mt-3">
                                        <h4 class="text-sm font-semibold {{ $hasOnTheWay ? 'text-gray-900' : 'text-gray-500' }}">On The Way</h4>
                                        @if($hasOnTheWay)
                                            @php
                                                $onTheWayTrack = $tracks->firstWhere('status', 'On The Way');
                                            @endphp
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($onTheWayTrack->created_at)->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Step 4: Custom Hold -->
                                <div class="flex md:block md:text-center mb-8 md:mb-0">
                                    <div class="flex-shrink-0 flex items-center justify-center w-16 h-16 md:mx-auto rounded-full {{ $hasCustomHold ? 'bg-orange-500 text-white' : 'bg-gray-200 text-gray-400' }} shadow-lg border-4 border-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"></path><path d="M17 3h2a2 2 0 0 1 2 2v2"></path><path d="M21 17v2a2 2 0 0 1-2 2h-2"></path><path d="M7 21H5a2 2 0 0 1-2-2v-2"></path><rect x="7" y="7" width="10" height="10" rx="2"></rect></svg>
                                    </div>
                                    <div class="ml-4 md:ml-0 md:mt-3">
                                        <h4 class="text-sm font-semibold {{ $hasCustomHold ? 'text-gray-900' : 'text-gray-500' }}">Custom Hold</h4>
                                        @if($hasCustomHold)
                                            @php
                                                $customHoldTrack = $tracks->firstWhere('status', 'Custom Hold');
                                            @endphp
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($customHoldTrack->created_at)->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Step 5: Delivered -->
                                <div class="flex md:block md:text-center">
                                    <div class="flex-shrink-0 flex items-center justify-center w-16 h-16 md:mx-auto rounded-full {{ $hasDelivered ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-400' }} shadow-lg border-4 border-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12V6a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-6"></path><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><circle cx="9" cy="19" r="2"></circle><path d="m9 12-2 2 2 2"></path><path d="m13 12 2 2-2 2"></path></svg>
                                    </div>
                                    <div class="ml-4 md:ml-0 md:mt-3">
                                        <h4 class="text-sm font-semibold {{ $hasDelivered ? 'text-gray-900' : 'text-gray-500' }}">Delivered</h4>
                                        @if($hasDelivered)
                                            @php
                                                $deliveredTrack = $tracks->firstWhere('status', 'Delivered');
                                            @endphp
                                            <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($deliveredTrack->created_at)->format('M d, Y') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Grid Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                    <!-- Left Column: Shipment History Timeline -->
                    <div class="lg:order-1 bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                <h3 class="text-lg font-bold text-gray-800">Shipment History</h3>
                            </div>
                        </div>
                        <div class="p-6">
                            @if($tracks->count() > 0)
                                <div class="relative">
                                    <!-- Timeline Line -->
                                    <div class="absolute top-0 left-4 h-full w-0.5 bg-gray-200 z-0"></div>

                                    <!-- Timeline Items -->
                                    <div class="space-y-6">
                                        @foreach($tracks as $track)
                                            <div class="relative z-10 flex items-start">
                                                <div class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full {{ $track->status === 'Delivered' ? 'bg-green-500' : ($track->status === 'Custom Hold' ? 'bg-orange-500' : 'bg-accent-600') }} text-white shadow-md border-2 border-white">
                                                    @if($track->status === 'Delivered')
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                                                    @elseif($track->status === 'Custom Hold')
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                                    @else
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="flex items-center">
                                                        <span class="text-xs font-medium text-gray-500">{{ \Carbon\Carbon::parse($track->created_at)->format('M d, Y - h:i A') }}</span>
                                                    </div>
                                                    <div class="mt-1">
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $track->status === 'Delivered' ? 'bg-green-100 text-green-800' : ($track->status === 'Custom Hold' ? 'bg-orange-100 text-orange-800' : 'bg-accent-100 text-accent-800') }}">
                                                            {{ $track->status }}
                                                        </span>
                                                    </div>
                                                    <div class="mt-2 text-sm text-gray-700">
                                                        <p class="font-medium">{{ $track->city }}</p>
                                                        <p class="mt-1 text-gray-600">{{ $track->comment }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center py-8">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                    <p class="text-gray-500 text-center">No shipment history available</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Center/Right Column: Live Tracking Map (spans 2 columns on larger screens) -->
                    <div class="lg:order-2 lg:col-span-2 bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="flex items-center px-6 py-4 bg-gray-50 border-b border-gray-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <h3 class="text-lg font-bold text-gray-800">Complete Shipment Route</h3>
                            <span class="ml-auto text-xs text-gray-500">(Fixed Map View)</span>
                        </div>
                        <div class="p-0">
                            <div class="relative h-[550px]">
                                <!-- Using Leaflet.js for mapping with yellow route lines - doesn't require API key -->
                                <div id="shipment_map" class="w-full h-full overflow-hidden"></div>

                                <!-- Route Info Overlay -->
                                <div class="absolute bottom-4 left-4 bg-white bg-opacity-90 backdrop-filter backdrop-blur-sm p-4 rounded-lg shadow-lg max-w-sm">
                                    <h4 class="text-sm font-semibold text-gray-800 mb-3">Shipment Route</h4>

                                    <div class="space-y-3">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 h-5 w-5 rounded-full bg-accent-600 border-2 border-white shadow-sm flex items-center justify-center mt-0.5">
                                                <span class="text-white text-xs font-bold">A</span>
                                            </div>
                                            <div class="ml-2">
                                                <p class="text-xs font-medium text-gray-900">Origin Point</p>
                                                <p class="text-xs text-gray-600 truncate">{{ $courier->saddress }}</p>
                                            </div>
                                        </div>

                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 h-5 w-5 rounded-full bg-orange-500 border-2 border-white shadow-sm flex items-center justify-center mt-0.5">
                                                <span class="text-white text-xs font-bold">B</span>
                                            </div>
                                            <div class="ml-2">
                                                <p class="text-xs font-medium text-gray-900">Current Location</p>
                                                <p class="text-xs text-gray-600 truncate">{{ $courier->location }}</p>
                                                @if($tracks->count() > 0)
                                                    @php
                                                        $latestTrack = $tracks->sortByDesc('created_at')->first();
                                                    @endphp
                                                    <p class="text-xs text-gray-500">
                                                        Updated: {{ \Carbon\Carbon::parse($latestTrack->created_at)->format('M d, Y - h:i A') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-start">
                                            <div class="flex-shrink-0 h-5 w-5 rounded-full bg-green-500 border-2 border-white shadow-sm flex items-center justify-center mt-0.5">
                                                <span class="text-white text-xs font-bold">C</span>
                                            </div>
                                            <div class="ml-2">
                                                <p class="text-xs font-medium text-gray-900">Destination</p>
                                                <p class="text-xs text-gray-600 truncate">{{ $courier->address }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-3 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-accent-700 mr-1" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                                <span class="text-xs font-medium">Estimated Distance:</span>
                                            </div>
                                            <span id="route_distance" class="text-xs font-semibold text-accent-700">Calculating...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parcel Information Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 16h6v6h-6z"></path><path d="M2 16h6v6H2z"></path><path d="M9 16h6v6H9z"></path><path d="M2 9h6v6H2z"></path><path d="M9 9h6v6H9z"></path><path d="M16 9h6v6h-6z"></path><path d="M16 2h6v6h-6z"></path><path d="M2 2h6v6H2z"></path><path d="M9 2h6v6H9z"></path></svg>
                            <h3 class="text-lg font-bold text-gray-800">Parcel Information</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row">
                            @if($courier->photo)
                            <div class="md:w-1/4 mb-6 md:mb-0 md:pr-6">
                                <div class="bg-gray-100 p-2 rounded-lg">
                                    <img src="{{ asset('public/' . $courier->photo) }}"
                                        class="w-full h-auto rounded-lg object-cover"
                                        alt="Parcel photo">
                                </div>
                            </div>
                            @endif

                            <div class="md:w-{{ $courier->photo ? '3/4' : 'full' }}">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Duty Fees</h4>
                                        </div>
                                        <p class="text-green-600 font-semibold">{{ $courier->plan }}</p>
                                    </div>

                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8a2 2 0 0 0-2 2v4a2 2 0 0 0 2 2v-4h2"></path><circle cx="17" cy="8" r="2"></circle><rect x="3" y="3" width="18" height="18" rx="2"></rect></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Weight</h4>
                                        </div>
                                        <p class="text-gray-700">{{ $courier->weight }} kg</p>
                                    </div>

                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Pickup Date</h4>
                                        </div>
                                        <p class="text-gray-700">{{ \Carbon\Carbon::parse($courier->date_shipped)->format('M d, Y - h:i A') }}</p>
                                    </div>

                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"></polyline><line x1="4" y1="20" x2="21" y2="3"></line><polyline points="21 16 21 21 16 21"></polyline><line x1="15" y1="15" x2="21" y2="21"></line><line x1="4" y1="4" x2="9" y2="9"></line></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Expected Delivery</h4>
                                        </div>
                                        <p class="text-gray-700">{{ \Carbon\Carbon::parse($courier->expected_delivery)->format('M d, Y - h:i A') }}</p>
                                    </div>

                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9"></path><path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5"></path><circle cx="12" cy="12" r="2"></circle><path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5"></path><path d="M19.1 4.9C23 8.8 23 15.1 19.1 19"></path></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Delivery Mode</h4>
                                        </div>
                                        <p class="text-gray-700">{{ $courier->freight_type }}</p>
                                    </div>

                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <div class="flex items-center mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-accent-700 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                                            <h4 class="text-sm font-semibold text-gray-800">Tracking Status</h4>
                                        </div>
                                        <p class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $courier->status === 'Delivered' ? 'bg-green-100 text-green-800' : ($courier->status === 'Custom Hold' ? 'bg-orange-100 text-orange-800' : 'bg-accent-100 text-accent-800') }}">
                                            {{ $courier->status }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-6 flex flex-wrap gap-3 justify-center md:justify-start">
                                    <a href="{{ route('printnow', $courier->trackingnumber) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-accent-600 hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-600 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                        Print Receipt
                                    </a>

                                    @if($courier->status === 'Custom Hold' && ($courier->clearance_cost > 0 || $courier->cost > 0))
                                    <a href="{{ route('home.deposits', ['courier_id' => $courier->id]) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                        Pay Clearance Fee ({{ number_format($courier->clearance_cost + $courier->cost, 2) }})
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet Map integration script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const originAddress = @json($courier->saddress ?? '');
        const currentAddress = @json($courier->location ?? '');
        const destinationAddress = @json($courier->address ?? '');
        const shipmentStatus = @json($courier->status ?? '');
        const progressPercent = {{ (int) $progressPercent }};
        const progressColor = @json($progressColor);
        const planeSvgEl = document.querySelector('[data-ship-plane-svg]');
        const planeSvg = planeSvgEl ? planeSvgEl.outerHTML : '';
        // The plane is drawn from above, so it turns to its heading. The truck,
        // ship and train are side views: turned they would end up on their
        // backs, so they stay upright and face left when travelling west.
        const vehicleKind = planeSvgEl ? (planeSvgEl.dataset.vehicle || 'plane') : 'plane';
        const orient = (deg) => vehicleKind === 'plane'
            ? `rotate(${deg}deg)`
            : (Math.abs(deg) > 90 ? 'scaleX(-1)' : 'none');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const easeInOut = t => t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

        // Progress bar: the fill and the plane ride out to the percentage
        // reached and stop there. It runs on every visit, so each tracking
        // shows the trip so far, and the figure counts up alongside.
        function initShipProgress() {
            const box = document.querySelector('[data-ship-progress]');
            if (!box || box.dataset.initialized === '1') return;
            if (box.offsetWidth === 0) {
                // Still behind the loading state: try again shortly
                setTimeout(initShipProgress, 150);
                return;
            }
            box.dataset.initialized = '1';
            const target = Math.max(0, Math.min(100, parseInt(box.dataset.percent, 10) || 0));
            const fill = box.querySelector('[data-ship-progress-fill]');
            const plane = box.querySelector('[data-ship-progress-plane]');
            const value = box.querySelector('[data-ship-progress-value]');
            const duration = reduceMotion ? 0 : 2400;
            const start = performance.now();
            function frame(now) {
                const t = duration ? Math.min(1, (now - start) / duration) : 1;
                const pct = target * easeInOut(t);
                if (fill) fill.style.width = pct + '%';
                if (plane) plane.style.left = pct + '%';
                if (value) value.textContent = Math.round(pct);
                if (t < 1) requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        }
        initShipProgress();

        function initShipmentMap() {
            const mapElement = document.getElementById("shipment_map");
            if (!mapElement || mapElement.dataset.initialized === "1") return;
            if (mapElement.offsetWidth === 0 || mapElement.offsetHeight === 0) {
                // Container still hidden: try again shortly
                setTimeout(initShipmentMap, 200);
                return;
            }
            mapElement.dataset.initialized = "1";

            const map = L.map('shipment_map', {
                preferCanvas: true,
                dragging: false,
                touchZoom: false,
                scrollWheelZoom: false,
                doubleClickZoom: false,
                boxZoom: false,
                tap: false,
                keyboard: false,
                zoomControl: false,
                attributionControl: true
            }).setView([20, 0], 2);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 19
            }).addTo(map);

            // Make sure tiles paint correctly now that the container is visible
            setTimeout(() => map.invalidateSize(), 100);

            const distanceEl = document.getElementById("route_distance");

            // Nominatim's free-form search often returns nothing for a full street
            // address, so each address is retried with its leading parts dropped
            // (building and street, then district, then just the last part) until
            // something is found. Requests go out one at a time about a second
            // apart, which is the service's usage limit, and results are kept for
            // the session so tracking the same number again plots at once.
            let nextSlot = 0;
            function slot() {
                const now = Date.now();
                const at = Math.max(now, nextSlot);
                nextSlot = at + 1100;
                return new Promise(resolve => setTimeout(resolve, at - now));
            }
            function lookup(query) {
                const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&q=${encodeURIComponent(query)}&accept-language=en`;
                return fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : [])
                    .then(data => (data && data.length > 0)
                        ? [parseFloat(data[0].lat), parseFloat(data[0].lon)]
                        : null)
                    .catch(() => null);
            }
            function geocode(address) {
                if (!address) return Promise.resolve(null);
                const key = 'geocode:' + address;
                try {
                    const kept = sessionStorage.getItem(key);
                    if (kept) return Promise.resolve(JSON.parse(kept));
                } catch (e) {}
                const parts = address.split(',').map(p => p.trim()).filter(Boolean);
                const attempts = [];
                for (let i = 0; i < parts.length; i++) {
                    const q = parts.slice(i).join(', ');
                    if (!attempts.includes(q)) attempts.push(q);
                }
                if (attempts.length === 0) attempts.push(address.trim());
                const tries = attempts.length <= 4 ? attempts : attempts.slice(0, 3).concat(attempts[attempts.length - 1]);
                return tries.reduce(
                    (chain, q) => chain.then(found => found || slot().then(() => lookup(q))),
                    Promise.resolve(null)
                ).then(found => {
                    try { sessionStorage.setItem(key, JSON.stringify(found)); } catch (e) {}
                    return found;
                });
            }

            const stops = [
                { label: 'Origin',          address: originAddress,      color: '#3B82F6' },
                { label: 'Current Location', address: currentAddress,    color: '#F97316' },
                { label: 'Destination',     address: destinationAddress, color: '#10B981' }
            ];

            Promise.all(stops.map(s => geocode(s.address))).then(coords => {
                // Take the short way round: shift each located stop by a whole
                // turn of longitude where that brings it within half a world of
                // the stop before, so a Pacific crossing is drawn across the
                // Pacific rather than the long way round. Leaflet repeats the
                // tiles, so a longitude past 180 still lands on the map.
                let prevLng = null;
                coords = coords.map(latlng => {
                    if (!latlng) return null;
                    let lng = latlng[1];
                    if (prevLng !== null) {
                        while (lng - prevLng > 180) lng -= 360;
                        while (prevLng - lng > 180) lng += 360;
                    }
                    prevLng = lng;
                    return [latlng[0], lng];
                });
                const points = [];
                coords.forEach((latlng, i) => {
                    if (!latlng) return;
                    const stop = stops[i];
                    const icon = L.divIcon({
                        html: `<div style="background-color: ${stop.color}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid white; box-shadow: 0 1px 4px rgba(0,0,0,0.4);"></div>`,
                        className: 'custom-div-icon',
                        iconSize: [24, 24],
                        iconAnchor: [12, 12]
                    });
                    const marker = L.marker(latlng, { icon: icon, title: stop.label }).addTo(map);
                    marker.bindPopup(`<b>${stop.label}:</b><br>${stop.address}`);
                    points.push(latlng);
                });

                if (points.length === 0) {
                    if (distanceEl) distanceEl.textContent = "Location not found";
                    return;
                }

                if (points.length >= 2) {
                    // Flown: origin to where the shipment is now (all of it once
                    // delivered). Still to fly: from there to the destination. A
                    // new booking has flown nothing yet, so the whole route is
                    // still ahead of it.
                    const [o, c, d] = coords;
                    const here = shipmentStatus === 'Order Confirmed' ? (o || c) : (c || o);
                    const flown = shipmentStatus === 'Delivered'
                        ? [o, c, d].filter(Boolean)
                        : (shipmentStatus === 'Order Confirmed' ? [] : [o, c].filter(Boolean));
                    const ahead = shipmentStatus === 'Delivered' ? [] : [here, d].filter(Boolean);
                    // SVG, not the map's canvas: the streaming dashes are a CSS
                    // animation, which needs a real <path> to act on.
                    const routeRenderer = L.svg({ padding: 0.5 });
                    if (flown.length >= 2) {
                        L.polyline(flown, { color: progressColor, weight: 5, opacity: 0.9, renderer: routeRenderer }).addTo(map);
                    }
                    if (ahead.length >= 2) {
                        L.polyline(ahead, { color: progressColor, weight: 4, opacity: 0.85, dashArray: '10 14', lineCap: 'round', className: 'route-ahead', renderer: routeRenderer }).addTo(map);
                    }
                    const bounds = L.latLngBounds(points);
                    map.fitBounds(bounds, { padding: [50, 50], animate: false, maxZoom: 10 });
                    if (distanceEl) distanceEl.textContent = "Route plotted";
                } else {
                    map.setView(points[0], 8);
                    if (distanceEl) distanceEl.textContent = "Partial route: some addresses not located";
                }

                // The plane, at every status. A new booking (Order Confirmed) waits
                // at the origin, nose toward the destination. Once picked up it
                // flies in from the origin to where the shipment is now (the
                // destination once delivered), turns to face the destination and
                // keeps jittering there. If the current stop could not be located
                // it rests on the line between the two ends at the percentage the
                // bar shows.
                if (shipmentStatus && planeSvg) {
                    const [origin, current, destination] = coords;
                    const lerp = (a, b, t) => [a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t];
                    const same = (a, b) => Math.abs(a[0] - b[0]) < 1e-6 && Math.abs(a[1] - b[1]) < 1e-6;
                    let rest;
                    if (shipmentStatus === 'Delivered') {
                        rest = destination || current || origin;
                    } else if (shipmentStatus === 'Order Confirmed') {
                        rest = origin || current;
                    } else if (current) {
                        rest = current;
                    } else if (origin && destination) {
                        rest = lerp(origin, destination, progressPercent / 100);
                    } else {
                        rest = origin || destination;
                    }
                    const from = origin || rest;
                    // Point along the line as drawn on the map (the svg points
                    // east, which is zero rotation), not the great-circle bearing
                    const headingTo = (a, b) => {
                        if (same(a, b)) return null;
                        const p = map.latLngToLayerPoint(L.latLng(a)), q = map.latLngToLayerPoint(L.latLng(b));
                        return Math.atan2(q.y - p.y, q.x - p.x) * 180 / Math.PI;
                    };
                    const flightHeading = headingTo(from, rest);
                    let finalHeading = destination ? headingTo(rest, destination) : null;
                    if (finalHeading === null) finalHeading = flightHeading === null ? 0 : flightHeading;
                    const startHeading = flightHeading === null ? finalHeading : flightHeading;

                    const planeIcon = L.divIcon({
                        html: `<div class="ship-map-plane" data-ship-map-plane style="color: ${progressColor}; transform: ${orient(startHeading)};"><span class="ship-plane-shake">${planeSvg}</span></div>`,
                        className: 'ship-map-plane-icon',
                        iconSize: [36, 36],
                        iconAnchor: [18, 18]
                    });
                    const plane = L.marker(from, { icon: planeIcon, zIndexOffset: 1000, keyboard: false }).addTo(map);
                    plane.bindTooltip(shipmentStatus === 'Delivered' ? 'Delivered'
                        : (shipmentStatus === 'Order Confirmed' ? 'Booked, waiting for pickup' : 'In transit: ' + shipmentStatus),
                        { direction: 'top', offset: [0, -14] });
                    const settle = () => {
                        plane.setLatLng(rest);
                        const el = plane.getElement() ? plane.getElement().querySelector('[data-ship-map-plane]') : null;
                        if (el) el.style.transform = orient(finalHeading);
                    };
                    if (reduceMotion || same(from, rest)) {
                        settle();
                    } else {
                        const duration = 2600, start = performance.now();
                        const fly = now => {
                            const t = Math.min(1, (now - start) / duration);
                            plane.setLatLng(lerp(from, rest, easeInOut(t)));
                            if (t < 1) requestAnimationFrame(fly); else settle();
                        };
                        requestAnimationFrame(fly);
                    }
                }
            });

            const routeLink = document.createElement('div');
            routeLink.className = 'absolute bottom-4 right-4 bg-white p-2 rounded shadow-md z-[1000]';
            routeLink.innerHTML = `
                <a href="https://www.google.com/maps/dir/${encodeURIComponent(originAddress)}/${encodeURIComponent(currentAddress)}/${encodeURIComponent(destinationAddress)}"
                   class="text-xs text-accent-700 hover:text-accent-800 font-medium"
                   target="_blank">
                   Open in Google Maps
                </a>
            `;
            mapElement.appendChild(routeLink);
        }

        // Start once Alpine has unhidden the container (loading flips after ~800ms).
        setTimeout(initShipmentMap, 900);
    });
</script>
@endsection

