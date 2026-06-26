@extends('layouts.app')
@section('content')
<style>
    .stars a {
        display: inline-block;
        padding-right: 4px;
        text-decoration: none;
        margin: 0;
        position: relative;
    }

    .stars a:after {
        font-family: 'FontAwesome', serif;
        content: "\f005";
        font-size: 18px;
        color: #9e9e9e;
    }

    .stars a.active:after,
    .stars a.hovered:after {
        color: gold;
    }

    @media (max-width: 576px) {
        h6 {
            font-size: 0.9rem;
        }

        .product-img {
            width: 60px;
            height: 60px;
        }
    }
</style>
<main class="pt-90" style="padding-top: 0px;">
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
        <h2 class="page-title">Order Details</h2>
        <div class="row">
            <div class="col-lg-2">
                <ul class="account-nav">
                    <li><a href="{{route('user.index')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
                    <li><a href="{{ route('user.orders') }}" class="menu-link menu-link_us-s">Orders</a></li>
                    <li><a href="{{ route('user.account.details') }}" class="menu-link menu-link_us-s">Account Details</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="menu-link menu-link_us-s">Wishlist</a></li>
                    <li>
                        <form method="POST" action="{{route('logout')}}" id="logout-form">
                            @csrf
                            <a href="{{route('logout')}}" class="menu-link menu-link_us-s" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="col-lg-10">
                <div class="container">
                    <div class="card shadow border-0 mt-n2 p-3" style="background-color: #FFFFFF;">
                        <div class="card-body rounded-3 mt-n4">
                            <div class="mb-3 text-center" style="border-bottom: 2px solid red; padding-bottom: 0.5rem;">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center align-items-md-end px-2 gap-3">
                                    <div class="d-flex flex-column align-items-center">
                                        <H5 style="color: #d90000;">Order ID</H5>
                                        <h6 class="fw-bold">{{ $order->kode_transaksi }}</h6>
                                    </div>
                                    @if ($order->status_transaksi == 'Menunggu Pembayaran')
                                    <div class="d-flex justify-content-center my-3">
                                        <button id="pay-button" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm"><i class="bi bi-credit-card me-2"></i>
                                            Pay Now
                                        </button>
                                    </div>
                                    @endif
                                    @if ($order->resi_ekspedisi)
                                    <div class="d-flex flex-column align-items-center">
                                        <H5 style="color: #d90000;">Resi Number</H5>
                                        <h6 class="fw-bold mb-0">{{ $order->resi_ekspedisi }}</h6>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mt-3 mb-4">
                                <div class="col-6 col-md-6">
                                    <h6 class="mb-2">Order Status</h6>
                                    <h6 class="mb-2">Order Date</h6>
                                    @if($order->payment_channel ?? $order->payment_method)
                                    <h6 class="mb-2">Payment Method</h6>
                                    @endif
                                    <h6 class="mb-2">Total Payment</h6>
                                </div>
                                <div class="col-6 col-md-6 text-end">
                                    <h6 class="fw-bold mb-2">{{ $order->status_transaksi }}</h6>
                                    <h6 class="mb-2">{{ date('d M Y', strtotime($order->tanggal_transaksi)) }}</h6>
                                    <h6 class="mb-2">
                                        @if($order->payment_method === 'echannel')
                                        Bank transfer (Mandiri)
                                        @else
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                                        @if($order->payment_channel)
                                        ({{ strtoupper($order->payment_channel) }})
                                        @endif
                                        @endif
                                    </h6>
                                    <h6 class="mb-2" style="color: #d90000;">Rp{{ number_format($order->total_transaksi, 0, '.', ',') }}</h6>
                                </div>
                            </div>
                            
                            <!-- Konfirmasi Pesanan -->
                            @if($order->status_transaksi === 'Dikirim')
                            <div class="card border shadow-sm my-3" data-aos="zoom-in">
                                <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">

                                    <div>
                                        <h6 class="mb-1 fw-semibold">
                                            Has your package arrived?
                                        </h6>
                                        <small class="text-muted">
                                            Click the button below if the item has arrived.
                                        </small>
                                    </div>

                                    <form method="POST" action="{{ route('order.confirm.received', $order->id_transaction) }}" class="confirm-received-form w-100 w-md-auto text-md-end" style="max-width: 220px;">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-success rounded-pill px-5 w-100 w-md-auto">
                                            <i class="bi bi-box-seam me-2"></i>
                                            Confirm
                                        </button>
                                    </form>

                                </div>
                            </div>
                            @endif

                            <!-- Ringkasan Pesanan -->
                            <div class="shadow-sm border p-3 rounded-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                                <H5 class="mb-3">Transaction Summary</H5>
                                <hr style="border-top: 1px solid black;">
                                @foreach ($items as $item)
                                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center mb-3">
                                    <img src="{{ asset('uploads/products/thumbnails') }}/{{ $item->image }}" alt="FotoProduk" class="product-img mb-2 mb-md-0 me-md-3" style="width: 70px; height: 70px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold text-start">{{ $item->product_name }}</h6>
                                        <h6 class="text-muted small text-start">Rp{{ number_format($item->harga_beli) }}</h6>
                                        <h6 class="small text-start">x{{ $item->jumlah_beli }}</h6>
                                    </div>
                                    <h6 class="fw-bold text-md-end">Rp{{ number_format($item->harga_beli * $item->jumlah_beli) }}</h6>
                                </div>
                                <hr style="border-top: 1px solid black;">
                                @endforeach
                                <div class="d-flex justify-content-between py-1">
                                    <h6>Subtotal</h6>
                                    <h6>Rp{{ number_format($order->belanja_transaksi, 0, '.', ',') }}</h6>
                                </div>
                                @if ($order->kode_kupon)
                                <div class="d-flex justify-content-between py-1">
                                    <h6>Discount <span class="text-muted small">({{ $order->kode_kupon }})</span></h6>
                                    <h6>-Rp{{ number_format($order->diskon_kupon, 0, '.', ',') }}</h6>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between py-1">
                                    <h6>Shipping <span class="text-muted small">({{ number_format( $order->berat_ekspedisi / 1000, 1) }}kg)</span></h6>
                                    <h6>Rp{{ number_format($order->ongkir_transaksi) }}</h6>
                                </div>
                                <div class="d-flex justify-content-between fw-bold pt-2 border-top">
                                    <h6>Total Payment</h6>
                                    <h6 style="color: #d90000;">Rp{{ number_format($order->total_transaksi, 0, '.', ',') }}</h6>
                                </div>
                            </div>

                            <!-- Ulasan Pesanan -->
                            @if ($order->status_transaksi == 'Selesai')
                                <div class="shadow-sm border p-3 rounded-3 mb-4">
                                    <h5 class="mb-3">Review Products</h5>
                                    <hr>
                                    <form method="post" action="{{ route('review.store') }}" data-aos="fade-up">
                                        @csrf
                                        @php $belumdiisi = 0; @endphp
                                        @foreach ($items as $key => $value)
                                            @if (empty($value->jumlah_rating))
                                                @php $belumdiisi++; @endphp
                                                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center mb-2">
                                                    <img src="{{ asset('uploads/products/thumbnails/'.$value->image) }}" class="product-img me-md-3 mb-2 mb-md-0" style="width:70px;height:70px;object-fit:cover;">
                                                    <div>
                                                        <div class="fw-semibold text-start">{{ $value->nama_beli }}</div>
                                                        <div class="text-start">
                                                            <p class="stars" k="{{ $key }}">
                                                                <a k="{{ $key }}" class="star-1" href="#"></a>
                                                                <a k="{{ $key }}" class="star-2" href="#"></a>
                                                                <a k="{{ $key }}" class="star-3" href="#"></a>
                                                                <a k="{{ $key }}" class="star-4" href="#"></a>
                                                                <a k="{{ $key }}" class="star-5" href="#"></a>
                                                            </p>
                                                            <input type="hidden" name="id_transaksi_detail[]" value="{{ $value->id_transaction_detail }}">
                                                            <input type="hidden" class="jrt" name="jumlah_rating[]" k="{{ $key }}">
                                                        </div>
                                                    </div>
                                                    <div class="ms-md-auto w-100 w-md-auto mt-2 mt-md-0" style="max-width: 220px;">
                                                        <textarea class="form-control" name="ulasan_rating[]"></textarea>
                                                    </div>
                                                </div>
                                                <hr style="border-top: 1px solid black;">
                                            @endif

                                            @if (!empty($value->jumlah_rating))
                                            <div class="d-flex align-items-center mb-2">
                                                <img src="{{ asset('uploads/products/thumbnails/'.$value->image) }}" class="product-img me-3" style="width:70px;height:70px;object-fit:cover;">
                                                <div>
                                                    <h6 class="fw-semibold text-start">{{ $value->nama_beli }}</h6>
                                                    <div class="fw-semibold text-start">
                                                        @for ($i = 1; $i <= $value->jumlah_rating; $i++) <i class="fa fa-star" style="color: gold;"></i> @endfor
                                                    </div>
                                                    <h6 class="small text-start">{{ $value->ulasan_rating }}</h6>
                                                </div>
                                            </div>
                                            <hr style="border-top: 1px solid black;">
                                            @endif
                                        @endforeach
                                        @if ($belumdiisi > 0)
                                            <button class="btn btn-success rounded-pill px-5 w-100 w-md-auto" style="max-width: 180px;">Kirim</button>
                                        @endif
                                    </form>
                                </div>
                            @endif

                            <!-- Rincian Pesanan -->
                            <div class="shadow-sm border p-3 rounded-3 mb-4" data-aos="fade-up" data-aos-delay="500">
                                <H5 class="mb-3">Shipping Address</H5>
                                <hr style="border-top: 1px solid black;">
                                <div class="row mb-5 text-start">
                                    <div class="col-md-4">
                                        <h6>Sender</h6>
                                        <p><strong>{{ $order->nama_pengirim }}</strong></p>
                                        <p>{{ $order->alamat_pengirim }}, MARGOLUWIH, SEYEGAN, SLEMAN, DI YOGYAKARTA, 55561</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6>Recipient</h6>
                                        <p><strong>{{ $order->nama_penerima }}</strong>, {{ $order->wa_penerima }}</p>
                                        <p>{{ $order->alamat_penerima }}, {{ $order->buyer_distrik }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <h6>Expediton</h6>
                                        <p>{{ $order->nama_ekspedisi }}<br>{{ $order->layanan_ekspedisi }}</p>
                                        <p>Estimation {{ $order->estimasi_ekspedisi }}, Weight {{ number_format( $order->berat_ekspedisi / 1000, 1) }}kg</p>
                                        @if ($order->resi_ekspedisi)
                                        <h7 class="fw-bold">Resi Number : {{ $order->resi_ekspedisi }}</h7>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">

                </div>
            </div>

        </div>
    </section>
</main>
@endsection

@if($order->status_transaksi === 'Menunggu Pembayaran')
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
                            payment_channel: result.va_numbers?.[0]?.bank ||
                                result.permata_va_number ||
                                result.bill_key ||
                                result.store ||
                                null
                        })
                    }).then(() => {
                        window.location.reload();
                    });
                },

                onPending: function(result) {
                    console.log('Pending:', result);
                },

                onError: function(result) {
                    alert('Pembayaran gagal');
                    console.log(result);
                }
            });
        });
    });
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.confirm-received-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    width: 360,
                    padding: '0.5rem',
                    text: 'Are you sure the item has been received?',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, received',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $('.stars a').on('click', function(e) {
            e.preventDefault();

            var k = $(this).attr("k");
            var index = $(this).index();

            var stars = $('.stars[k="' + k + '"] a');
            stars.removeClass('active');

            stars.each(function(i) {
                if (i <= index) {
                    $(this).addClass('active');
                }
            });

            $('.jrt[k="' + k + '"]').val(index + 1);
        });

        $('.stars a').on('mouseenter', function() {
            var k = $(this).attr("k");
            var index = $(this).index();
            var stars = $('.stars[k="' + k + '"] a');

            stars.removeClass('hovered');
            stars.each(function(i) {
                if (i <= index) {
                    $(this).addClass('hovered');
                }
            });
        });

        $('.stars').on('mouseleave', function() {
            $(this).find('a').removeClass('hovered');
        });
    });
</script>