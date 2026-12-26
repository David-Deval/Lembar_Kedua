@extends('layout.master')

@section('konten')
    <div class="container">
        <div class="mb-4">
            <h3 class="fw-bold mb-1" style="color: #6B1D1D;">
                {{ auth()->user()->role == 'penjual' ? __('messages.incoming_orders') : __('messages.my_orders') }}
            </h3>
            <p class="text-muted small mb-0">{{ __('messages.orders_subtitle') }}</p>
        </div>

        <div class="card card-soft rounded-4 overflow-hidden bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>{{ __('messages.book_title') }}</th>
                            <th>{{ auth()->user()->role == 'penjual' ? __('messages.buyer') : __('messages.seller') }}</th>
                            <th>Total</th>
                            <th>{{ __('messages.shipping_address') }}</th>
                            <th>Status</th>
                            <th class="text-end pe-4">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php
                                $contactPhone = auth()->user()->role == 'penjual'
                                    ? ($order->buyer->phone ?? '')
                                    : ($order->book->seller->phone ?? '');
                                $waNumber = preg_replace('/[^0-9]/', '', $contactPhone);
                                if (str_starts_with($waNumber, '0')) {
                                    $waNumber = '62' . substr($waNumber, 1);
                                }
                                $waText = urlencode(__('messages.wa_message', [
                                    'id' => $order->id,
                                    'title' => $order->book->title ?? '-',
                                ]));
                            @endphp
                            <tr>
                                <td class="ps-4 fw-semibold">#{{ $order->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $order->book->title ?? '-' }}</div>
                                    <div class="small text-muted">{{ $order->quantity }} {{ __('messages.pcs') }}</div>
                                </td>
                                <td>
                                    <div class="fw-medium">
                                        {{ auth()->user()->role == 'penjual' ? ($order->buyer->name ?? '-') : ($order->book->seller->name ?? '-') }}
                                    </div>
                                    @if ($waNumber)
                                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank" rel="noopener" class="badge rounded-pill bg-success-subtle text-success text-decoration-none mt-1">
                                            {{ __('messages.contact_whatsapp') }} &rarr;
                                        </a>
                                    @endif
                                </td>
                                <td class="fw-bold text-nowrap" style="color: #6B1D1D;">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="small">{{ $order->shipping_address }}</td>
                                <td>
                                    @if ($order->status == 'cancelled')
                                        <span class="badge rounded-pill bg-danger">{{ __('messages.status_cancelled') }}</span>
                                    @else
                                        <div class="d-flex align-items-center gap-1 flex-wrap" style="font-size: 0.72rem;">
                                            <span class="badge rounded-pill {{ in_array($order->status, ['pending', 'confirmed', 'completed']) ? 'bg-warning text-dark' : 'bg-light text-muted' }}">
                                                1. {{ __('messages.order_step_pending') }}
                                            </span>
                                            <span class="text-muted">&rsaquo;</span>
                                            <span class="badge rounded-pill {{ in_array($order->status, ['confirmed', 'completed']) ? 'bg-info text-dark' : 'bg-light text-muted' }}">
                                                2. {{ __('messages.order_step_confirmed') }}
                                            </span>
                                            <span class="text-muted">&rsaquo;</span>
                                            <span class="badge rounded-pill {{ $order->status == 'completed' ? 'bg-success' : 'bg-light text-muted' }}">
                                                3. {{ __('messages.order_step_completed') }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                        @if (auth()->user()->role == 'penjual')
                                            @if ($order->status == 'pending')
                                                <form action="{{ route('order.status', $order->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="confirmed">
                                                    <button type="submit" class="btn btn-sm btn-marun rounded-pill px-3">
                                                        {{ __('messages.approve_payment') }}
                                                    </button>
                                                </form>
                                            @elseif ($order->status == 'confirmed')
                                                <form action="{{ route('order.status', $order->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="order_status" value="completed">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                        {{ __('messages.mark_completed') }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endif

                                        @if ($order->status == 'pending')
                                            <form action="{{ route('order.status', $order->id) }}" method="POST" class="m-0"
                                                onsubmit="return confirm('{{ __('messages.confirm_cancel') }}')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="order_status" value="cancelled">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    {{ __('messages.cancel') }}
                                                </button>
                                            </form>
                                        @endif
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