<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <script type="text/javascript" src="https://js.stripe.com/v3/"></script>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $settings->site_name }} | {{ $title }}</title>
    <link rel="icon" href="{{ $settings->favicon ? asset('storage/app/public/' . $settings->favicon) : asset('temp/custom/images/favicon.png') }}" type="image/png" />

    @section('styles')
        {{-- Removed: <script src="unpkg.com/metaapi.cloud-sdk/index.js"> - a
             MetaTrader forex SDK left over from the original script, with no
             protocol, so it resolved against this host and 404'd on every admin
             page load. Nothing here uses it. --}}
        <!-- Fonts and icons -->
        <script src="{{ asset('dash/js/plugin/webfont/webfont.min.js') }}"></script>
        <!-- Sweet Alert -->
        <script src="{{ asset('dash/js/plugin/sweetalert/sweetalert.min.js') }} "></script>
        <!-- CSS Files -->
        <link rel="stylesheet" href="{{ asset('dash/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('dash/css/fonts.min.css') }}">
        @php
            // website_theme is only present on installs that ran update/setup_local.sql.
            // Without a fallback the href renders as "dash/css/" and the admin loads unstyled.
            $theme = $settings->website_theme ?: 'blue.css';
            $theme = $theme === 'blue.css' ? 'atlantis.min.css' : $theme;
            // website_theme names a file in TWO different directories: the admin
            // skins here in dash/css/, and the front-end ones in
            // themes/purposeTheme/assets/css/. A value that exists only in the
            // latter used to 404 here and leave the whole panel unstyled, so fall
            // back to the stock skin instead. base_path, not public_path: this app
            // serves from the project root and public/ holds only the storage link.
            if (!is_file(base_path('dash/css/' . $theme))) {
                $theme = 'atlantis.min.css';
            }
        @endphp
        <link rel="stylesheet" href="{{ asset('dash/css/' . $theme) }}">
        <link rel="stylesheet" href="{{ asset('dash/css/customs.css') }}">
        <link rel="stylesheet" href="{{ asset('dash/css/style.css') }}">
        {{-- <link rel="stylesheet" href="{{ asset('dash/css/atlantis.min.css') }}"> --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/v/bs4/dt-1.10.21/af-2.3.5/b-1.6.3/b-flash-1.6.3/b-html5-1.6.3/b-print-1.6.3/r-2.2.5/datatables.min.css" />
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

        <!-- Bootstrap Notify -->
        <script src="{{ asset('dash/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }} "></script>
        <script src="{{ asset('dash/js/plugin/sweetalert/sweetalert.min.js') }} "></script>
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.1/dist/alpine.min.js" defer></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.2.1/dist/chart.min.js"></script>
        {{-- <script src="{{ asset('js/app.js') }}"></script> --}}
        {{-- A PayPal block used to sit here, left over from the investment
             script this app was built from. Nothing in the admin uses PayPal,
             so all it did was request the SDK with an empty client id (a 400
             on every admin page) and stand ready to print the PayPal secret
             into the page source if one was ever saved. --}}
    @show
    @livewireStyles
</head>

<body data-background-color="light">
    <script>
        {!! $settings->tawk_to !!}
    </script>
    <div id="app">
        <div>
            <div class="wrapper">
                @yield('content')
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="text-center row copyright text-align-center">
                            <p>All Rights Reserved &copy; {{ $settings->site_name }} {{ date('Y') }}</p> <br>
                            @if ($settings->google_translate == 'on')
                                <div class="text-center">
                                    <div id="google_translate_element"></div>
                                </div>
                            @endif
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    @livewireScripts
    @section('scripts')
        <!--   Core JS Files   -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        {{-- <script src="{{ asset('dash/js/core/jquery.3.2.1.min.js')}} "></script> --}}
        <script src="{{ asset('dash/js/core/popper.min.js') }}"></script>
        <script src="{{ asset('dash/js/core/bootstrap.min.js') }} "></script>
        <!-- jQuery UI -->
        <script src="{{ asset('dash/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('dash/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>
        <!-- jQuery Scrollbar -->
        <script src="{{ asset('dash/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }} "></script>
        <!-- jQuery Sparkline -->
        <script src="{{ asset('dash/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }} "></script>
        <!-- Sweet Alert -->
        <script src="{{ asset('dash/js/plugin/sweetalert/sweetalert.min.js') }} "></script>
        <!-- Bootstrap Notify -->
        <script src="{{ asset('dash/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }} "></script>

        <script type="text/javascript"
            src="https://cdn.datatables.net/v/bs4/dt-1.10.21/af-2.3.5/b-1.6.3/b-flash-1.6.3/b-html5-1.6.3/b-print-1.6.3/r-2.2.5/datatables.min.js">
        </script>

        {{-- atlantis.js is the unminified copy of atlantis.min.js; loading both
             double-binds the sidebar togglers so every click instantly reverts. --}}
        <script src="{{ asset('dash/js/atlantis.min.js') }}"></script>
        {{-- A tag for js/datatable-init.js used to sit here. The file is in
             public/js and this app serves from the project root, so it was a
             404 on every deploy and has never run anywhere. It is removed, not
             repointed, on purpose: had it loaded, it would initialise the
             shipments table first with searching, paging and the export
             buttons all switched off, and the setup in dash/js/customs.js that
             admins actually use today would be skipped. --}}

        <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
        </script>

        <script type="text/javascript">
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'en'
                }, 'google_translate_element');
            }
        </script>
        <script src="{{ asset('dash/js/customs.js') }}"></script>
    @show

</body>

</html>
