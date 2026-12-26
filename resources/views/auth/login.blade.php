@extends('layout.master')

@section('konten')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: #6B1D1D;">{{ __('messages.login') }}</h3>
                        <p class="text-muted small mb-0">{{ __('messages.login_subtitle') }}</p>
                    </div>

                    <form action="{{ route('login.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control rounded-3 @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">{{ __('messages.password') }}</label>
                            <input type="password" name="password"
                                   class="form-control rounded-3 @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-marun rounded-pill w-100 py-2 fw-semibold">
                            {{ __('messages.login') }}
                        </button>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        {{ __('messages.no_account') }}
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: #6B1D1D;">
                            {{ __('messages.register_here') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection