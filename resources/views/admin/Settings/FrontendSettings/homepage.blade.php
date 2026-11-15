@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')

    {{-- Settings > Home page.

         The whole form is generated from config/homepage.php: sections, fields,
         labels and hints all come from there, so a new editable field appears
         here on its own once it is declared in the registry.

         Every picture and every piece of copy shows what the page shipped with
         until it is changed. Reset deletes the override rather than writing the
         original back, so the site follows the design if the artwork or the
         wording is revised later. --}}

    <div class="main-panel">
        <div class="content">
            <div class="page-inner">

                <div class="mt-2 mb-4">
                    <h1 class="title1">Home page</h1>
                    <p class="text-muted mb-0">
                        Change the pictures and the wording on the front page. Anything you do not
                        touch keeps the original. Testimonials and FAQs are managed on the
                        <a href="{{ route('frontpage') }}">front page management</a> screen, and the
                        company name, logo and contact details under
                        <a href="{{ route('appsettingshow') }}">app settings</a>.
                    </p>
                </div>

                <x-danger-alert />
                <x-success-alert />

                @if (count($errors) > 0)
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="alert alert-danger alert-dismissable" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                @foreach ($errors->all() as $error)
                                    <i class="fa fa-warning"></i> {{ $error }}
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                @foreach ($hp->sections() as $sectionKey => $section)
                    @php
                        // Pictures carry a file input, so each needs its own form and
                        // cannot sit inside the section's text form: HTML has no nested
                        // forms. Split the two here rather than in the markup below.
                        $imageFields = array_filter($section['fields'] ?? [], fn ($f) => ($f['type'] ?? '') === 'image');
                        $textFields  = array_filter($section['fields'] ?? [], fn ($f) => ($f['type'] ?? '') !== 'image');
                    @endphp

                    <div class="card mb-4">
                        <div class="card-header">
                            <h4 class="card-title mb-0">{{ $section['label'] }}</h4>
                            @isset($section['note'])
                                <small class="text-muted">{{ $section['note'] }}</small>
                            @endisset
                        </div>

                        <div class="card-body">

                            @if ($imageFields)
                                <div class="row">
                                    @foreach ($imageFields as $key => $field)
                                        @php $image = $hp->image($key); @endphp
                                        <div class="col-md-6 col-xl-4 mb-4">
                                            <form action="{{ route('homepagecontent.image') }}" method="post"
                                                  enctype="multipart/form-data" class="h-100">
                                                @csrf
                                                <input type="hidden" name="key" value="{{ $key }}">

                                                <div class="border rounded p-3 h-100">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <strong>{{ $field['label'] }}</strong>
                                                        @if ($hp->isOverridden($key))
                                                            <span class="badge badge-success">Changed</span>
                                                        @else
                                                            <span class="badge badge-secondary">Original</span>
                                                        @endif
                                                    </div>

                                                    {{-- Mid grey behind the preview: several of these are
                                                         transparent PNGs that vanish on white and the pale
                                                         partner marks that vanish on dark. --}}
                                                    <div class="d-flex align-items-center justify-content-center mb-3 rounded"
                                                         style="height:130px;background:#9a9a9a;overflow:hidden;">
                                                        @if ($image['exists'])
                                                            <img src="{{ $image['src'] }}" alt=""
                                                                 style="max-height:118px;max-width:100%;object-fit:contain;">
                                                        @else
                                                            <span class="text-white small">No picture yet</span>
                                                        @endif
                                                    </div>

                                                    @isset($field['hint'])
                                                        <p class="text-muted small">{{ $field['hint'] }}</p>
                                                    @endisset

                                                    <div class="form-group">
                                                        <input type="file" name="image" class="form-control-file"
                                                               accept=".jpg,.jpeg,.png,.webp,.avif,.svg">
                                                        <small class="text-muted">JPG, PNG, WebP, AVIF or SVG, up to 4 MB.</small>
                                                    </div>

                                                    <div class="form-group">
                                                        <label class="small mb-1">Description for screen readers</label>
                                                        <input type="text" name="alt" class="form-control form-control-sm"
                                                               value="{{ $image['alt'] }}"
                                                               placeholder="What the picture shows">
                                                    </div>

                                                    <button type="submit" class="btn btn-primary btn-sm">Upload</button>

                                                    {{-- Same form, different endpoint: saves the wording
                                                         without needing a file chosen. --}}
                                                    <button type="submit" class="btn btn-light btn-sm"
                                                            formaction="{{ route('homepagecontent.alt') }}">Save description</button>

                                                    @if ($hp->isOverridden($key))
                                                        <button type="submit" class="btn btn-link btn-sm text-danger"
                                                                formaction="{{ route('homepagecontent.reset') }}"
                                                                onclick="return confirm('Put the original picture back?')">Reset</button>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if ($textFields)
                                <form action="{{ route('homepagecontent.text') }}" method="post">
                                    @csrf
                                    <div class="row">
                                        @foreach ($textFields as $key => $field)
                                            <div class="{{ ($field['type'] ?? 'text') === 'textarea' ? 'col-md-6' : 'col-md-4' }} mb-3">
                                                <div class="form-group mb-1">
                                                    <label class="mb-1">
                                                        {{ $field['label'] }}
                                                        @if ($hp->isOverridden($key))
                                                            <span class="badge badge-success">Changed</span>
                                                        @endif
                                                    </label>

                                                    @if (($field['type'] ?? 'text') === 'textarea')
                                                        <textarea name="fields[{{ $key }}]" rows="4"
                                                                  class="form-control">{{ $hp->value($key) }}</textarea>
                                                    @else
                                                        <input type="text" name="fields[{{ $key }}]" class="form-control"
                                                               value="{{ $hp->value($key) }}">
                                                    @endif
                                                </div>

                                                @isset($field['hint'])
                                                    <small class="text-muted d-block">{{ $field['hint'] }}</small>
                                                @endisset

                                                @if ($hp->isOverridden($key))
                                                    {{-- Posts this same form to the reset endpoint, which reads
                                                         nothing but the key. A form of its own would have to be
                                                         nested inside this one, which HTML does not allow. --}}
                                                    <button type="submit" name="key" value="{{ $key }}"
                                                            class="btn btn-link btn-sm px-0 text-danger"
                                                            formaction="{{ route('homepagecontent.reset') }}"
                                                            onclick="return confirm('Put the original wording back?')">Reset this field</button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    <button type="submit" class="btn btn-primary">Save {{ strtolower($section['label']) }}</button>
                                </form>
                            @endif

                        </div>
                    </div>
                @endforeach

                <div class="mb-5">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light">
                        <i class="fa fa-external-link"></i> View the home page
                    </a>
                </div>

            </div>
        </div>
    </div>
@endsection
