@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="row g-4">
            @if (auth()->user()->role == 'pembeli')
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h5 class="fw-bold mb-2" style="color: #6B1D1D;">{{ __('messages.request_a_book') }}</h5>
                        <p class="text-muted small mb-3">{{ __('messages.request_book_desc') }}</p>

                        <form action="{{ route('request.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('messages.book_title') }}</label>
                                <input type="text" name="request_title" value="{{ old('request_title') }}"
                                       class="form-control rounded-3 @error('request_title') is-invalid @enderror" required>
                                @error('request_title') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('messages.author') }}</label>
                                <input type="text" name="request_author" value="{{ old('request_author') }}"
                                       class="form-control rounded-3 @error('request_author') is-invalid @enderror" required>
                                @error('request_author') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">{{ __('messages.notes_budget') }}</label>
                                <textarea name="request_notes" rows="3"
                                          class="form-control rounded-3 @error('request_notes') is-invalid @enderror"
                                          placeholder="{{ __('messages.request_notes_placeholder') }}">{{ old('request_notes') }}</textarea>
                                @error('request_notes') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-marun rounded-pill w-100 fw-semibold">
                                {{ __('messages.submit_request') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="{{ auth()->user()->role == 'pembeli' ? 'col-lg-8' : 'col-12' }}">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3" style="color: #6B1D1D;">{{ __('messages.book_request_board') }}</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('messages.book_title') }}</th>
                                    <th>{{ __('messages.requested_by') }}</th>
                                    <th>{{ __('messages.notes') }}</th>
                                    <th>Status</th>
                                    <th class="text-end">{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($requests as $req)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $req->title }}</div>
                                            <div class="small text-muted">{{ $req->author }}</div>
                                        </td>
                                        <td>{{ $req->user->name ?? '-' }}</td>
                                        <td class="small">{{ $req->notes ?? '-' }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $req->status == 'fulfilled' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $req->status == 'fulfilled' ? __('messages.fulfilled') : __('messages.open') }}
                                            </span>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <div class="d-flex justify-content-end align-items-center gap-2">
                                                @if (auth()->id() == $req->user_id)
                                                    <button type="button" class="btn btn-sm btn-outline-marun rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editReq{{ $req->id }}">
                                                        {{ __('messages.edit') }}
                                                    </button>
                                                    <form action="{{ route('request.delete', $req->id) }}" method="POST" class="m-0" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                            {{ __('messages.delete') }}
                                                        </button>
                                                    </form>
                                                @elseif (auth()->user()->role == 'penjual')
                                                    <a href="{{ route('book.create', ['title' => $req->title, 'author' => $req->author]) }}" class="btn btn-sm btn-marun rounded-pill px-3">
                                                        + {{ __('messages.fulfill_with_book') }}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($requests as $req)
        @if (auth()->id() == $req->user_id)
            <div class="modal fade" id="editReq{{ $req->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow bg-white">
                        <form action="{{ route('request.update', $req->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold" style="color: #6B1D1D;">{{ __('messages.edit_request') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('messages.book_title') }}</label>
                                    <input type="text" name="request_title" class="form-control rounded-3" value="{{ $req->title }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('messages.author') }}</label>
                                    <input type="text" name="request_author" class="form-control rounded-3" value="{{ $req->author }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('messages.notes') }}</label>
                                    <textarea name="request_notes" rows="3" class="form-control rounded-3">{{ $req->notes }}</textarea>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select name="request_status" class="form-select rounded-3">
                                        <option value="open" {{ $req->status == 'open' ? 'selected' : '' }}>{{ __('messages.open') }}</option>
                                        <option value="fulfilled" {{ $req->status == 'fulfilled' ? 'selected' : '' }}>{{ __('messages.fulfilled') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light border rounded-pill px-3" data-bs-dismiss="modal">
                                    {{ __('messages.cancel') }}
                                </button>
                                <button type="submit" class="btn btn-marun rounded-pill px-4 fw-semibold">
                                    {{ __('messages.update') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection