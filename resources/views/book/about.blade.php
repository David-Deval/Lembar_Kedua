@extends('layout.master')

@section('konten')
    <div class="container py-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center bg-white">
            <h1 class="fw-bold mb-3" style="color: #6B1D1D;">Lembar Kedua</h1>
            <p class="mx-auto text-muted" style="max-width: 780px;">
                {{ __('messages.about_p1') }}
            </p>
            <p class="mx-auto text-muted" style="max-width: 780px;">
                {{ __('messages.about_p2') }}
            </p>
            <h4 class="fw-bold mt-3" style="color: #6B1D1D;">{{ __('messages.tagline') }}</h4>
        </div>
    </div>
@endsection