@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <h3 class="fw-bold mb-4" style="color: #6B1D1D;">{{ __('messages.upload_book') }}</h3>

                    <form action="{{ route('book.process') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('messages.book_title') }}</label>
                                <input type="text" name="book_title" value="{{ old('book_title', request('title')) }}"
                                       class="form-control rounded-3 @error('book_title') is-invalid @enderror" required>
                                @error('book_title') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('messages.author') }}</label>
                                <input type="text" name="book_author" value="{{ old('book_author', request('author')) }}"
                                       class="form-control rounded-3 @error('book_author') is-invalid @enderror" required>
                                @error('book_author') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">{{ __('messages.category') }}</label>
                                <select name="book_category" class="form-select rounded-3 @error('book_category') is-invalid @enderror" required>
                                    <option value="">-- {{ __('messages.choose') }} --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('book_category') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('book_category') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">{{ __('messages.condition') }}</label>
                                <select name="book_condition" class="form-select rounded-3 @error('book_condition') is-invalid @enderror" required>
                                    <option value="Seperti Baru" {{ old('book_condition') == 'Seperti Baru' ? 'selected' : '' }}>Seperti Baru</option>
                                    <option value="Baik" {{ old('book_condition') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="Cukup Baik" {{ old('book_condition') == 'Cukup Baik' ? 'selected' : '' }}>Cukup Baik</option>
                                </select>
                                @error('book_condition') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">{{ __('messages.book_language') }}</label>
                                <select name="book_language" class="form-select rounded-3 @error('book_language') is-invalid @enderror" required>
                                    <option value="Indonesia" {{ old('book_language') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                    <option value="English" {{ old('book_language') == 'English' ? 'selected' : '' }}>English (Import)</option>
                                </select>
                                @error('book_language') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('messages.price') }} (Rp)</label>
                                <input type="number" name="book_price" min="1000" value="{{ old('book_price') }}"
                                       class="form-control rounded-3 @error('book_price') is-invalid @enderror" required>
                                @error('book_price') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('messages.stock') }}</label>
                                <input type="number" name="book_stock" min="1" value="{{ old('book_stock', 1) }}"
                                       class="form-control rounded-3 @error('book_stock') is-invalid @enderror" required>
                                @error('book_stock') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('messages.cover_photo') }}</label>
                                <input type="file" name="book_image" id="coverInput" accept="image/*"
                                       class="form-control rounded-3 @error('book_image') is-invalid @enderror">
                                <div class="mt-2">
                                    <img id="coverPreview"
                                        src="{{ isset($book) && $book->image ? asset('storage/' . $book->image) : '' }}"
                                        class="rounded-3 border {{ isset($book) && $book->image ? '' : 'd-none' }}"
                                        style="max-height: 180px; object-fit: cover;" alt="Preview">
                                </div>

                                @push('scripts')
                                <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const input = document.getElementById('coverInput');
                                    const preview = document.getElementById('coverPreview');
                                    let currentObjectUrl = null;

                                    input?.addEventListener('change', function (e) {
                                        const file = e.target.files?.[0];
                                        if (!file || !preview) return;

                                        if (currentObjectUrl) {
                                            URL.revokeObjectURL(currentObjectUrl);
                                        }

                                        currentObjectUrl = URL.createObjectURL(file);
                                        preview.src = currentObjectUrl;
                                        preview.classList.remove('d-none');
                                    });

                                    window.addEventListener('beforeunload', function () {
                                        if (currentObjectUrl) {
                                            URL.revokeObjectURL(currentObjectUrl);
                                        }
                                    });
                                });
                                </script>
                                @endpush
                                @error('book_image') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">{{ __('messages.description') }}</label>
                                <textarea name="book_description" rows="4"
                                          class="form-control rounded-3 @error('book_description') is-invalid @enderror"
                                          placeholder="{{ __('messages.book_desc_placeholder') }}" required>{{ old('book_description') }}</textarea>
                                @error('book_description') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('book.manage') }}" class="btn btn-light border rounded-pill px-4">
                                {{ __('messages.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-marun rounded-pill px-4 fw-semibold">
                                {{ __('messages.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

