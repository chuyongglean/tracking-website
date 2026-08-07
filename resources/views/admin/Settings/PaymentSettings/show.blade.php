<?php
if (Auth('admin')->User()->dashboard_style != 'dark') {
    $text = 'dark';
    $bg = 'light';
} else {
    $text = 'light';
    $bg = 'dark';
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
                    <h1 class="title1 ">Payment Settings</h1>
                    <p class="text-muted">Methods customers can use to pay a clearance fee on a held shipment.</p>
                </div>
                <x-danger-alert />
                <x-success-alert />

                <div class="mb-5 row">
                    <div class="col-12">
                        <div class="card p-md-5 p-2 shadow-lg ">
                            @include('admin.Settings.PaymentSettings.deposit')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
