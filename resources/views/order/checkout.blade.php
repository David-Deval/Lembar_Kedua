@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-soft rounded-4 p-4 p-md-5 bg-white">
                    <h3 class="fw-bold mb-4" style="color: #6B1D1D;">{{ __('messages.order_confirmation') }}</h3>

                    <div class="p-3 rounded-4 mb-4 d-flex justify-content-between align-items-center" style="background-color: #FAF6F0;">
                        <div>
                            <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                            <div class="small text-muted">{{ $book->author }} &bull; {{ __('messages.seller') }}: {{ $book->seller->name ?? '-' }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold" style="color: #6B1D1D;">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                            <div class="small text-muted">{{ __('messages.stock') }}: {{ $book->stock }}</div>
                        </div>
                    </div>

                    <form action="{{ route('order.process', $book->id) }}" method="POST">
                        @csrf
                        <div class="row g-3 mb-3 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('messages.quantity') }}</label>
                                <input type="number" name="order_quantity" id="qtyInput" min="1" max="{{ $book->stock }}"
                                       value="{{ old('order_quantity', 1) }}"
                                       class="form-control rounded-3 @error('order_quantity') is-invalid @enderror" required>
                                @error('order_quantity') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">{{ __('messages.subtotal_estimate') }}</span>
                                    <strong id="totalEstimate" style="color: #6B1D1D;">
                                        Rp {{ number_format($book->price * old('order_quantity', 1), 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.delivery_method_address') }}</label>
                            <textarea name="order_address" rows="3"
                                      class="form-control rounded-3 @error('order_address') is-invalid @enderror"
                                      placeholder="{{ __('messages.address_placeholder') }}" required>{{ old('order_address') }}</textarea>
                            @error('order_address') 
                                <div class="invalid-feedback">{{ $message }}</div> 
                            @enderror
                        </div>

                        <div class="alert alert-warning rounded-4 border-0 small">
                            <strong>{{ __('messages.manual_payment_note_title') }}:</strong>
                            {{ __('messages.manual_payment_note_desc') }}
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('book.show', $book->id) }}" class="btn btn-light border rounded-pill px-4">
                                {{ __('messages.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-marun rounded-pill px-4 fw-semibold">
                                {{ __('messages.place_order') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qtyInput = document.getElementById('qtyInput');
    const totalEstimate = document.getElementById('totalEstimate');
    const unitPrice = {{ (int) $book->price }};
    const maxStock = {{ (int) $book->stock }};

    qtyInput.addEventListener('input', function () {
        let qty = parseInt(qtyInput.value) || 1;
        if (qty < 1) qty = 1;
        if (qty > maxStock) qty = maxStock;
        totalEstimate.textContent = 'Rp ' + (qty * unitPrice).toLocaleString('id-ID');
    });
});
</script>
@endpush