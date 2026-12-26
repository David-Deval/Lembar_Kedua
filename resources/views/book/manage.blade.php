@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #6B1D1D;">{{ __('messages.manage_books') }}</h3>
                <p class="text-muted small mb-0">{{ __('messages.manage_books_desc') }}</p>
            </div>
            @if (auth()->user()->role == 'penjual')
                <a href="{{ route('book.create') }}" class="btn btn-marun rounded-pill px-4 fw-semibold">
                    + {{ __('messages.upload_book') }}
                </a>
            @endif
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">{{ __('messages.book_title') }}</th>
                            <th>{{ __('messages.category') }}</th>
                            <th>{{ __('messages.condition') }}</th>
                            <th>{{ __('messages.price') }}</th>
                            <th>{{ __('messages.stock') }}</th>
                            @if (auth()->user()->role == 'admin')
                                <th>{{ __('messages.seller') }}</th>
                            @endif
                            <th class="text-end pe-4">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($books as $book)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $book->title }}</div>
                                    <div class="small text-muted">{{ $book->author }} ({{ $book->book_language }})</div>
                                </td>
                                <td>{{ $book->category->name ?? '-' }}</td>
                                <td><span class="badge rounded-pill bg-light text-dark border">{{ $book->condition }}</span></td>
                                <td class="fw-semibold text-nowrap">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                                <td>{{ $book->stock }}</td>
                                @if (auth()->user()->role == 'admin')
                                    <td>{{ $book->seller->name ?? '-' }}</td>
                                @endif
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        <a href="{{ route('book.edit', $book->id) }}" class="btn btn-sm btn-outline-marun rounded-pill px-3">
                                            {{ __('messages.edit') }}
                                        </a>
                                        <form action="{{ route('book.delete', $book->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                {{ __('messages.delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection