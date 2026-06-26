@extends('layouts.app')
@section('content')
    <main class="pt-90">
        <div class="mb-4 pb-4"></div>
        <section class="shop-checkout container">
            <h2 class="page-title">Shipping and Checkout</h2>
            <div class="checkout-steps mb-5">
                <a href="javascript:void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">01</span>
                    <span class="checkout-steps__item-title">
                        <span>Shopping Bag</span>
                        <em>Manage Your Items List</em>
                    </span>
                </a>
                <a href="javascript:void(0)" class="checkout-steps__item active">
                    <span class="checkout-steps__item-number">02</span>
                    <span class="checkout-steps__item-title">
                        <span>Shipping and Checkout</span>
                        <em>Checkout Your Items List</em>
                    </span>
                </a>
                <a href="javascript:void(0)" class="checkout-steps__item">
                    <span class="checkout-steps__item-number">03</span>
                    <span class="checkout-steps__item-title">
                        <span>Confirmation</span>
                        <em>Review And Submit Your Order</em>
                    </span>
                </a>
            </div>

            <div class="border rounded p-4 mb-4" style="border-color:#ddd; background:#fff;">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h5 class="mb-2">Recipient :</h5>
                        <p class="mb-1" style="font-weight:700;">{{ $buyer->name }}</p>
                        @if(!empty($buyer->mobile))
                            <p class="mt-1 mb-0">{{ $buyer->mobile }}</p>
                        @endif
                        <p class="mb-0">{{ $buyer->alamat ?? '-' }}</p>
                        <p class="mb-1">
                            {{ $buyer->nama_distrik ?? '-' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-2">Sender :</h5>
                        <p class="mb-1" style="font-weight:700;">{{ $seller->name ?? 'Admin Store' }}</p>
                        <p class="mb-0">{{ $seller->alamat ?? 'Alamat toko belum diatur' }}</p>
                        <p class="mb-1">
                            {{ $seller->nama_distrik ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="shopping-cart">
                @if ($items->count()>0)
                    <div class="cart-table__wrapper">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th></th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>
                                            <div class="shopping-cart__product-item">
                                                <img loading="lazy" src="{{asset('uploads/products/thumbnails')}}/{{$item->model->image}}" width="120" height="120" alt="{{$item->name}}" />
                                            </div>
                                        </td>
                                        <td>
                                            <div class="shopping-cart__product-item__detail">
                                                <h4>{{$item->name}}</h4>
                                                <ul class="shopping-cart__product-item__options">
                                                    <li>Color: Yellow</li>
                                                    <li>Size: L</li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="shopping-cart__product-price">Rp{{ number_format($item->price, 0, '.', ',') }}</span>
                                        </td>
                                        <td>
                                            <span>{{$item->qty}}</span>
                                        </td>
                                        <td>
                                            <span class="shopping-cart__subtotal">Rp{{ number_format($item->subtotal, 0, '.', ',') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div>
                        @if(Session::has('success'))
                            <p class="text-success">{{ Session::get('success') }}</p>
                        @elseif(Session::has('error'))
                            <p class="text-danger">{{ Session::get('error') }}</p>
                        @endif
                    </div>

                    <div class="shopping-cart__totals-wrapper">
                        <div class="sticky-content">    
                            <div class="shopping-cart__totals">
                                <h3 class="mb-2">SELECT SHIPPING METHOD</h3>
                                <select id="shipping-method" class="form-control mb-4" required>
                                    <option value="">-- Pilih Kurir --</option>
                                    @foreach($shippingOptions as $index => $option)
                                        <option value="{{ $option['cost'] }}"
                                                data-service="{{ $option['service'] }}"
                                                data-name="{{ $option['name'] }}"
                                                data-etd="{{ $option['etd'] }}">
                                            {{ $option['name'] }} - {{ $option['service'] }}
                                            - Rp{{ number_format($option['cost'], 0, ',', '.') }}
                                            ({{ $option['etd'] }})
                                        </option>
                                    @endforeach
                                </select>

                                <h3 class="mb-2">Cart Totals</h3>
                                @php
                                    // Ambil nilai dari Cart dan konversi ke float
                                    $cartSubtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
                                    $cartTotal = floatval(str_replace(',', '', Cart::instance('cart')->total()));

                                    // Cek diskon
                                    $hasDiscount = Session::has('discounts');
                                    $discount = $hasDiscount ? floatval(Session::get('discounts')['discount']) : 0;
                                    $subtotalAfterDiscount = $hasDiscount ? floatval(Session::get('discounts')['subtotal']) : $cartSubtotal;
                                    $totalAfterDiscount = $hasDiscount ? floatval(Session::get('discounts')['total']) : $cartTotal;
                                    $couponCode = $hasDiscount && Session::has('coupon') ? Session::get('coupon')['code'] : '';
                                @endphp
                                    <table class="cart-totals">
                                        <tbody>
                                            <tr>
                                                <th>Subtotal</th>
                                                <td id="subtotal">Rp{{ number_format($cartSubtotal, 0, '.', ',') }}</td>
                                            </tr>

                                            @if($hasDiscount && $discount > 0)
                                                <tr>
                                                    <th>Discount ({{ $couponCode }})</th>
                                                    <td style="color: #d9534f;">- Rp{{ number_format($discount, 0, '.', ',') }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Subtotal After Discount</th>
                                                    <td id="after-discount">Rp{{ number_format($subtotalAfterDiscount, 0, '.', ',') }}</td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <th>Shipping</th>
                                                <td id="shipping-cost">Rp0</td>
                                            </tr>

                                            <tr>
                                                <th><strong>Total</strong></th>
                                                <td id="total"><strong>Rp{{ number_format($hasDiscount ? $totalAfterDiscount : $cartTotal, 0, '.', ',') }}</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                            <div class="mobile_fixed-btn_wrapper">
                                <div class="button-wrapper container">
                                    <form action="{{ route('checkout.confirm') }}" method="POST" id="checkout-form">
                                        @csrf

                                        <!-- ongkir -->
                                        <input type="hidden" name="ongkir" id="ongkir_value">

                                        <!-- ekspedisi -->
                                        <input type="hidden" name="ekspedisi" id="ekspedisi_name">
                                        <input type="hidden" name="layanan" id="ekspedisi_service">
                                        <input type="hidden" name="estimasi" id="ekspedisi_etd">
                                        <input type="hidden" name="berat" value="{{ $totalWeight }}">

                                        <button type="submit" class="btn btn-primary btn-checkout">
                                            CONFIRM AND PAY
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="row">
                        <div class="col-md-12 text-center pt-5 bp-5">
                            <p>No item found in your cart</p>
                            <a href="{{route('shop.index')}}" class="btn btn-info">Shop Now</a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const shippingSelect = document.getElementById('shipping-method');
        const shippingCostEl = document.getElementById('shipping-cost');
        const subtotalEl = document.getElementById('subtotal');
        const afterDiscountEl = document.getElementById('after-discount');
        const totalEl = document.getElementById('total');

        const hiddenOngkir = document.getElementById('ongkir_value');
        const ekspedisiName = document.getElementById('ekspedisi_name');
        const ekspedisiService = document.getElementById('ekspedisi_service');
        const ekspedisiEtd = document.getElementById('ekspedisi_etd');

        function parseRupiah(text) {
            return parseInt(text.replace(/[^\d]/g, '')) || 0;
        }

        shippingSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];

            const cost = parseInt(selected.value) || 0;

            hiddenOngkir.value = cost;
            ekspedisiName.value = selected.dataset.name;
            ekspedisiService.value = selected.dataset.service;
            ekspedisiEtd.value = selected.dataset.etd;

            shippingCostEl.textContent = 'Rp' + cost.toLocaleString('id-ID');

            const baseSubtotal = afterDiscountEl
                ? parseRupiah(afterDiscountEl.textContent)
                : parseRupiah(subtotalEl.textContent);

            // 🔥 TOTAL = SUBTOTAL/DISKON + ONGKIR (TANPA TAX)
            const total = baseSubtotal + cost;

            totalEl.textContent = 'Rp' + total.toLocaleString('id-ID');
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            const ongkir = document.getElementById('ongkir_value').value;

            if (!ongkir || ongkir == 0) {
                e.preventDefault();
                alert('Please select the shipping method first');
            }
        });
    });
</script>


