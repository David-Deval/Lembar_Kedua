<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0" style="color: #6B1D1D;">{{ __('messages.available_books') }}</h5>
    <span class="text-muted small">{{ $books->total() }} {{ __('messages.books_found') }}</span>
</div>

<div class="row g-4">
    @forelse ($books as $book)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 card-enter" style="animation-delay: {{ $loop->index * 40 }}ms;">
            <div class="card card-buku h-100 bg-white overflow-hidden">
                <div class="overflow-hidden" style="height: 215px; background-color: #F1E9DD;">
                    <img src="{{ $book->image ? asset('storage/' . $book->image) : 'https://placehold.co/400x300/F1E9DD/6B1D1D?text=Lembar+Kedua' }}" class="w-100 h-100 book-thumb" style="object-fit: cover;" alt="{{ $book->title }}">
                </div>

                <div class="card-body d-flex flex-column p-3">
                    <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                        <span class="badge rounded-pill text-white" style="background-color: #6B1D1D; font-weight: 500;">
                            {{ $book->category->name ?? '-' }}
                        </span>
                        <span class="badge rounded-pill bg-light text-dark border fw-normal">
                            {{ $book->condition }}
                        </span>
                    </div>

                    <h6 class="card-title fw-bold mb-1 text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                    <p class="text-muted small mb-2">{{ $book->author }} &bull; {{ $book->book_language }}</p>
                    <p class="card-text small text-muted mb-3">{{ Str::limit($book->description, 65) }}</p>

                    <div class="mt-auto pt-2 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold" style="color: #6B1D1D;">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                            <span class="small text-muted">{{ __('messages.stock') }}: {{ $book->stock }}</span>
                        </div>
                        <a href="{{ route('book.show', $book->id) }}" class="btn btn-marun rounded-pill btn-sm w-100 fw-semibold">
                            {{ __('messages.view_detail') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 card-enter">
            <div class="card card-soft rounded-4 p-5 text-center text-muted bg-white">
                <p class="mb-2 fw-semibold">{{ __('messages.no_books_available') }}</p>
                <p class="small mb-0">{{ __('messages.try_reset_filter') }}</p>
            </div>
        </div>
    @endforelse
</div>

@if ($books->hasPages())
    <div class="mt-4 d-flex justify-content-center ajax-pagination">
        {{ $books->links() }}
    </div>
@endif