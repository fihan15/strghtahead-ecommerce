@extends('layouts.app')
@section('content')
<style>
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
        <h2 class="page-title">Orders</h2>
        <div class="row">
            <div class="col-lg-2">
                <ul class="account-nav">
                    <li><a href="{{route('user.index')}}" class="menu-link menu-link_us-s">Dashboard</a></li>
                    <li><a href="{{ route('user.orders') }}" class="menu-link menu-link_us-s menu-link_active">Orders</a></li>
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
                <div class="container" data-aos="fade-up">
                    <div class="card shadow border-0 mt-n2 p-3" style="background-color: #FFFFFF;">
                        <div class="card-body rounded-3 mt-n4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <H5 class="mb-0"><strong>Order List</strong></H5>
                            </div>
                            @forelse ($orders as $order)
                                <a href="{{ route('user.order.details', $order->id_transaction) }}" class="text-decoration-none text-dark">
                                    <div class="shadow-sm border rounded-3 order-card p-3 bg-white mb-3 hover-shadow">
                                        <div class="d-flex align-items-start">
                                            <div>
                                                <strong>{{ $order->kode_transaksi }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ date('d M Y', strtotime($order->tanggal_transaksi)) }}
                                                </small>
                                            </div>

                                            <div class="ms-auto text-end">
                                                @if ($order->resi_ekspedisi)
                                                    <strong>Resi Number : {{ $order->resi_ekspedisi }}</strong>
                                                @endif
                                                <h6 class="text-end">
                                                    <span class="text-dark fw-semibold">
                                                        {{ $order->status_transaksi }}
                                                    </span>
                                                </h6>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-start gap-3 mt-3">
                                            <div class="flex-grow-1">
                                                <h6>Total Payment :</h6>
                                                <h6><span class="small" style="color: #d90000">{{ $order->total_item ?? 0 }} Produk</span></h6>
                                            </div>
                                            <div class="text-end">
                                                <h6>Rp{{ number_format($order->total_transaksi, 0, '.', ',') }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center mt-5">
                                    <br><br>
                                    <div class="empty-box-icon mb-3">
                                        <img src="{{ asset('assets/images/emptybox.svg') }}">
                                    </div>
                                    <h5 class="fw-semibold">No orders yet</h5>
                                    <p class="text-muted">Please place an order to view it here.</p>
                                    <a href="{{route('shop.index')}}" class="btn btn-info">Shop Now</a>
                                    <br><br>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="divider"></div>
                <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </section>
</main>
@endsection