@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="mb-3">
            <a href="{{ route('home') }}" class="text-decoration-none fw-semibold small" style="color: #6B1D1D;">
                &larr; {{ __('messages.back_to_catalog') }}
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <img src="{{ $book->image ? asset('storage/' . $book->image) : 'https://placehold.co/500x400/F1E9DD/6B1D1D?text=Lembar+Kedua' }}" class="img-fluid rounded-4 w-100 shadow-sm" style="max-height: 420px; object-fit: cover;" alt="{{ $book->title }}">
                </div>

                <div class="col-md-7">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge rounded-pill text-white px-3 py-2" style="background-color: #6B1D1D;">
                            {{ $book->category->name ?? '-' }}
                        </span>
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                            {{ __('messages.condition') }}: {{ $book->condition }}
                        </span>
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                            {{ $book->book_language }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-1">{{ $book->title }}</h2>
                    <p class="text-muted mb-3">{{ __('messages.by_author') }} <strong>{{ $book->author }}</strong></p>

                    <h3 class="fw-bold mb-4" style="color: #6B1D1D;">
                        Rp {{ number_format($book->price, 0, ',', '.') }}
                    </h3>

                    <div class="p-3 rounded-4 mb-4" style="background-color: #FAF6F0;">
                        <div class="row small">
                            <div class="col-sm-6 mb-2 mb-sm-0">
                                <span class="text-muted">{{ __('messages.seller') }}:</span>
                                <strong class="ms-1">{{ $book->seller->name ?? '-' }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted">{{ __('messages.stock') }}:</span>
                                <strong class="ms-1">{{ $book->stock }}</strong>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold">{{ __('messages.description') }}</h6>
                    <p class="text-muted mb-4" style="white-space: pre-line;">{{ $book->description }}</p>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-marun rounded-pill px-4 py-2 fw-semibold">
                            {{ __('messages.login_to_order') }}
                        </a>
                    @else
                        @if (auth()->user()->role == 'pembeli')
                            @if ($book->stock > 0)
                                <a href="{{ route('order.checkout', $book->id) }}" class="btn btn-marun rounded-pill px-4 py-2 fw-semibold">
                                    {{ __('messages.order_now') }}
                                </a>
                            @else
                                <button class="btn btn-secondary rounded-pill px-4 py-2" disabled>
                                    {{ __('messages.out_of_stock') }}
                                </button>
                            @endif
                        @elseif (auth()->id() == $book->user_id || auth()->user()->role == 'admin')
                            <a href="{{ route('book.edit', $book->id) }}" class="btn btn-outline-marun rounded-pill px-4 py-2 fw-semibold">
                                {{ __('messages.edit_book') }}
                            </a>
                        @endif
                    @endguest
                </div>
            </div>
        </div>
    </div>
@endsection