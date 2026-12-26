@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold mb-3" style="color: #6B1D1D;">{{ __('messages.add_category') }}</h5>
                    <form action="{{ route('category.process') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.category_name') }}</label>
                            <input type="text" name="category_name" value="{{ old('category_name') }}"
                                   class="form-control rounded-3 @error('category_name') is-invalid @enderror"
                                   placeholder="{{ __('messages.category_placeholder') }}" required>
                            @error('category_name') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-marun rounded-pill w-100 fw-semibold">
                            {{ __('messages.save') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">#</th>
                                    <th>{{ __('messages.category_name') }}</th>
                                    <th>{{ __('messages.total_books') }}</th>
                                    <th class="text-end pe-4">{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $index => $cat)
                                    <tr>
                                        <td class="ps-4">{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ $cat->name }}</td>
                                        <td>{{ $cat->books->count() }}</td>
                                        <td class="text-end pe-4 text-nowrap">
                                            <div class="d-flex justify-content-end align-items-center gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-marun rounded-pill px-3"
                                                        data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}">
                                                    {{ __('messages.edit') }}
                                                </button>
                                                <form action="{{ route('category.delete', $cat->id) }}" method="POST"
                                                    class="m-0" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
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
                                        <td colspan="4" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach ($categories as $cat)
        <div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow bg-white">
                    <form action="{{ route('category.update', $cat->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" style="color: #6B1D1D;">{{ __('messages.edit_category') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label fw-semibold">{{ __('messages.category_name') }}</label>
                            <input type="text" name="category_name" class="form-control rounded-3" value="{{ $cat->name }}" required>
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
    @endforeach
@endsection