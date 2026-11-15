<?php
if (Auth('admin')->User()->dashboard_style != 'dark') {
    $bgmenu = 'blue';
    $bg = 'light';
    $text = 'dark';
} else {
    $bgmenu = 'dark';
    $bg = 'dark';
    $text = 'light';
}
?>
@extends('layouts.app')
@section('content')
    @include('admin.topmenu')
    @include('admin.sidebar')
    <div class="main-panel ">
        <div class="content ">
            <div class="page-inner">
                <div class="mt-2 mb-4">
                    <h1 class="title1 ">Account Profile Information</h1>
                </div>
                <x-danger-alert />
                <x-success-alert />
                <div class="row profile">

                    <div class="p-2 col-md-8 offset-md-2">
                        <div class="card p-5 shadow-lg ">

                            <form role="form" method="post"action="{{ route('upadprofile') }}">
                                <h5 class="">First name</h5>
                                <input type="text" name="name" value="{{ Auth('admin')->User()->firstName }}"
                                    class="form-control  "> <br>

                                <h5 class="">Last name</h5>
                                <input type="text" name="lname" value="{{ Auth('admin')->User()->lastName }}"
                                    class="form-control  "> <br>

                                <h5 class="">Phone Number</h5>
                                <input type="text" name="phone" class="form-control  "
                                    value="{{ Auth('admin')->User()->phone }}"> <br>

                                <h5 class="">Two Factor Authentication</h5>
                                {{-- The current state is the selected option. It used to be
                                     a blank first option holding the raw column value, which
                                     posted that raw value (or nothing) back on every save. --}}
                                @php $twofaOn = Auth('admin')->User()->enable_2fa === 'enabled'; @endphp
                                <select class="form-control  " name="token">
                                    <option value="enabled" {{ $twofaOn ? 'selected' : '' }}>Enabled</option>
                                    <option value="disabled" {{ $twofaOn ? '' : 'selected' }}>Disabled</option>
                                </select>
                                <small class="text-muted">When enabled, a login code is emailed to your admin address at every sign in. Outgoing mail must be working first.</small><br><br>
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="submit" class="btn btn-primary" value="Update">
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
