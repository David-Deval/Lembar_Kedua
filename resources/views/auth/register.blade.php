@extends('layout.master')

@section('konten')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold" style="color: #6B1D1D;">{{ __('messages.create_account') }}</h3>
                        <p class="text-muted small mb-0">{{ __('messages.register_subtitle') }}</p>
                    </div>

                    <form action="{{ route('register.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.full_name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control rounded-3 @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control rounded-3 @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.phone_whatsapp') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   class="form-control rounded-3 @error('phone') is-invalid @enderror"
                                   placeholder="0812xxxxxxxx" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.register_as') }}</label>
                            <select name="role" class="form-select rounded-3 @error('role') is-invalid @enderror" required>
                                <option value="pembeli" {{ old('role') == 'pembeli' ? 'selected' : '' }}>
                                    {{ __('messages.role_buyer') }}
                                </option>
                                <option value="penjual" {{ old('role') == 'penjual' ? 'selected' : '' }}>
                                    {{ __('messages.role_seller') }}
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">{{ __('messages.password') }}</label>
                                <input type="password" name="password"
                                       class="form-control rounded-3 @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold">{{ __('messages.confirm_password') }}</label>
                                <input type="password" name="password_confirmation"
                                       class="form-control rounded-3" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-marun rounded-pill w-100 py-2 fw-semibold">
                            {{ __('messages.register') }}
                        </button>
                    </form>

                    <p class="text-center text-muted small mt-4 mb-0">
                        {{ __('messages.have_account') }}
                        <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #6B1D1D;">
                            {{ __('messages.login') }}
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection