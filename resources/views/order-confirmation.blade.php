@extends ('layouts.app')
@section('content')
<main class="pt-90">
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container">
        <h2 class="page-title">Order Received</h2>
        <div class="checkout-steps">
            <a href="cart.html" class="checkout-steps__item active">
                <span class="checkout-steps__item-number">01</span>
                <span class="checkout-steps__item-title">
                    <span>Shopping Bag</span>
                    <em>Manage Your Items List</em>
                </span>
            </a>
            <a href="checkout.html" class="checkout-steps__item active">
                <span class="checkout-steps__item-number">02</span>
                <span class="checkout-steps__item-title">
                    <span>Shipping and Checkout</span>
                    <em>Checkout Your Items List</em>
                </span>
            </a>
            <a href="order-confirmation.html" class="checkout-steps__item active">
                <span class="checkout-steps__item-number">03</span>
                <span class="checkout-steps__item-title">
                    <span>Confirmation</span>
                    <em>Review And Submit Your Order</em>
                </span>
            </a>
        </div>
        <div class="order-complete">
            <div class="order-complete__message">
                @if ($transaksi->status_transaksi === 'Menunggu Pembayaran')
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="40" fill="#F5A623"/>
                        <circle cx="40" cy="40" r="18" stroke="white" stroke-width="4"/>
                        <path d="M40 30V42" stroke="white" stroke-width="4" stroke-linecap="round"/>
                        <path d="M40 40L48 44" stroke="white" stroke-width="4" stroke-linecap="round"/>
                    </svg>

                    <h3>Your order is waiting for payment</h3>
                    <p>Please complete your payment to process the order.</p>
                    <br>
                    <button id="pay-button" class="btn btn-primary rounded-pill shadow-sm">
                        Pay Now
                    </button>
                @else
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="40" cy="40" r="40" fill="#28a745" />
                        <path
                            d="M52.9743 35.7612C52.9743 35.3426 52.8069 34.9241 52.5056 34.6228L50.2288 32.346C49.9275 32.0446 49.5089 31.8772 49.0904 31.8772C48.6719 31.8772 48.2533 32.0446 47.952 32.346L36.9699 43.3449L32.048 38.4062C31.7467 38.1049 31.3281 37.9375 30.9096 37.9375C30.4911 37.9375 30.0725 38.1049 29.7712 38.4062L27.4944 40.683C27.1931 40.9844 27.0257 41.4029 27.0257 41.8214C27.0257 42.24 27.1931 42.6585 27.4944 42.9598L33.5547 49.0201L35.8315 51.2969C36.1328 51.5982 36.5513 51.7656 36.9699 51.7656C37.3884 51.7656 37.8069 51.5982 38.1083 51.2969L40.385 49.0201L52.5056 36.8996C52.8069 36.5982 52.9743 36.1797 52.9743 35.7612Z"
                            fill="white" />
                    </svg>

                    <h3>Your order is completed!</h3>
                    <p>Thank you. Your order has been received.</p>
                @endif
            </div>
            <div class="order-info">
                <div class="order-info__item">
                    <label>Order ID</label>
                    <span>{{$transaksi->kode_transaksi}}</span>
                </div>
                <div class="order-info__item">
                    <label>Date</label>
                    <span>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('m/d/Y') }}</span>
                </div>
                <div class="order-info__item">
                    <label>Total</label>
                    <span>Rp{{ number_format($transaksi->total_transaksi, 0, '.', ',') }}</span>
                </div>
                <div class="order-info__item">
                    <label>Payment Method</label>
                    <span>
                        {{ ucfirst(str_replace('_', ' ', $transaksi->payment_method)) }}
                        @if($transaksi->payment_channel)
                        ({{ strtoupper($transaksi->payment_channel) }})
                        @endif
                    </span>
                </div>
            </div>
            <div class="checkout__totals-wrapper">
                <div class="checkout__totals">
                    <h3>Order Details</h3>
                    <table class="checkout-cart-items">
                        <thead>
                            <tr>
                                <th class="text-left">PRODUCT</th>
                                <th class="text-right">SUBTOTAL</th>
                            </tr>
                        </thead>
                        @php
                        $items = DB::table('transaction__details')
                        ->where('id_transaction', $transaksi->id_transaction)
                        ->get();
                        @endphp
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td class="text-left">
                                    {{ $item->nama_beli }} x {{ $item->jumlah_beli }}
                                </td>
                                <td class="text-right">
                                    Rp{{ number_format($item->harga_beli * $item->jumlah_beli, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <table class="checkout-totals">
                        <tbody>
                            <tr>
                                <th>Subtotal</th>
                                <td>
                                    Rp{{ number_format($transaksi->belanja_transaksi, 0, '.', ',') }}
                                </td>
                            </tr>
                            @if(!empty($transaksi->diskon_kupon) && $transaksi->diskon_kupon > 0)
                            <tr class="discount-row">
                                <th>Discount ({{ $transaksi->kode_kupon }})</th>
                                <td style="color: #d9534f;">
                                    - Rp{{ number_format($transaksi->diskon_kupon, 0, '.', ',') }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <th>Shipping</th>
                                <td>
                                    Rp{{ number_format($transaksi->ongkir_transaksi, 0, '.', ',') }}
                                </td>
                            </tr>
                            <tr class="total-row">
                                <th><strong>Total</strong></th>
                                <td>
                                    <strong>Rp{{ number_format($transaksi->total_transaksi, 0, '.', ',') }}</strong>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@if($transaksi->status_transaksi === 'Menunggu Pembayaran')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const payButton = document.getElementById('pay-button');
        if (!payButton) {
            console.error('pay-button tidak ditemukan');
            return;
        }
        payButton.addEventListener('click', function() {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    fetch("{{ route('payment.success') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            order_id: result.order_id,
                            gross_amount: result.gross_amount,
                            payment_method: result.payment_type,
                            payment_channel:
                                result.va_numbers?.[0]?.bank ||
                                result.permata_va_number ||
                                result.bill_key ||
                                result.store ||
                                null
                        })
                    }).finally(() => {
                        window.location.reload();
                    });
                },
                onPending: function(result) {
                    console.log('Pending:', result);
                },
                onError: function(result) {
                    alert('Pembayaran gagal');
                    console.error(result);
                }
            });
        });
    });
</script>
@endif