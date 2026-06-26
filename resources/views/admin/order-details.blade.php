@extends('layouts.admin')
@section('content')
<style>
    .table-transaction>tbody>tr:nth-of-type(odd) {
        --bs-table-accent-bg: #fff !important;
    }
</style>
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Order Details</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{ route('admin.index') }}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <a href="{{ route('admin.orders') }}">
                        <div class="text-tiny">Orders</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Order Items</div>
                </li>
            </ul>
        </div>
        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <h5>Ordered Details</h5>
                </div>
                <a class="tf-button style-1 w208" href="{{route('admin.orders')}}">Back</a>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <tr>
                        <th>Order ID</th>
                        <td>{{ $order->kode_transaksi }}</td>
                        <th>Mobile</th>
                        <td>{{ $order->wa_penerima }}</td>
                        <th>Order Date</th>
                        <td>{{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('m/d/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Ekspedition Name</th>
                        <td>{{ $order->nama_ekspedisi }}</td>
                        <th>Resi Number</th>
                        <td>
                            <form action="{{ route('admin.transaction.updateResi', $order->id_transaction) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="d-flex gap-2">
                                    <input 
                                        type="text"
                                        name="resi_ekspedisi"
                                        class="form-control"
                                        value="{{ old('resi_ekspedisi', $order->resi_ekspedisi) }}"
                                        placeholder="Masukkan nomor resi"
                                    >
                                    <button type="submit" class="tf-button style-1 w50">
                                        Add
                                    </button>
                                </div>
                            </form>
                        </td>
                        <th>Estimation Delivery</th>
                        <td>{{ $order->estimasi_ekspedisi }}</th>
                    </tr>
                    <tr>
                        <th>Transaction Status</th>
                        <td colspan="5">{{ $order->status_transaksi }}</td>
                    </tr>
                </table>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="wg-box mt-5">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <h5>Ordered Items</h5>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:70px">No</th>
                            <th class="text-center" style="width:300px">Name</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">SKU</th>
                            <th class="text-center">Category</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="pname" style="width:300px">
                                    <div class="image">
                                        <img src="{{ asset('uploads/products/thumbnails') }}/{{ $item->image }}" class="image">
                                    </div>
                                    <div class="name">
                                        <a href="#" class="body-title-2">
                                            {{ $item->product_name }}
                                        </a>
                                    </div>
                                </td>

                                <td class="text-center">
                                    Rp {{ number_format($item->harga_beli) }}
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlah_beli }}
                                </td>

                                <td class="text-center">
                                    {{ $item->SKU }}
                                </td>
                                <td class="text-center">{{ $item->category_name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="wg-box mt-5">
            <h5>Shipping Address</h5>
            <div class="my-account__address-item col-md-6">
                <div class="my-account__address-item__detail">
                    <p><strong>{{ $order->nama_penerima }}</strong></p>
                    <p>{{ $order->alamat_penerima }}</p>
                    <p>{{ $order->buyer_distrik }}</p>
                    <br>
                    <p>Phone : {{ $order->wa_penerima }}</p>
                </div>
            </div>
        </div>

        <div class="wg-box mt-5">
            <h5>Transactions</h5>
            <table class="table table-striped table-bordered table-transaction">
                <tbody>
                    <tr>
                        <th>Subtotal</th>
                        <td>Rp{{ number_format($order->belanja_transaksi, 0, '.', ',') }}</td>
                        <th>Shipping</th>
                        <td>Rp{{ number_format($order->ongkir_transaksi, 0, '.', ',') }}</td>
                        <th>Discount</th>
                        <td>Rp{{ number_format($order->diskon_kupon, 0, '.', ',') }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td>Rp{{ number_format($order->total_transaksi, 0, '.', ',') }}</td>
                        <th>Payment Mode</th>
                        <td>
                            {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                            @if($order->payment_channel)
                                ({{ strtoupper($order->payment_channel) }})
                            @endif
                        </td>
                        <th>Status</th>
                        <td>Approved</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection