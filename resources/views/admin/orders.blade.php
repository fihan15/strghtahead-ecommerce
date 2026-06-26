@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-27">
            <h3>Orders</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li>
                    <a href="{{route('admin.index')}}">
                        <div class="text-tiny">Dashboard</div>
                    </a>
                </li>
                <li>
                    <i class="icon-chevron-right"></i>
                </li>
                <li>
                    <div class="text-tiny">Orders</div>
                </li>
            </ul>
        </div>

        <div class="wg-box">
            <div class="flex items-center justify-between gap10 flex-wrap">
                <div class="wg-filter flex-grow">
                    <form class="form-search">
                        <fieldset class="name">
                            <input type="text" placeholder="Search here..." class="" name="name"
                                tabindex="2" value="" aria-required="true" required="">
                        </fieldset>
                        <div class="button-submit">
                            <button class="" type="submit"><i class="icon-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="wg-table table-all-user">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th class="text-center">OrderID</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Phone</th>
                                <th class="text-center">Subtotal</th>
                                <th class="text-center">Discount</th>
                                <th class="text-center">Shipping</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Order Date</th>
                                <th class="text-center">Resi Number</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td class="text-center">{{$order->kode_transaksi}}</td>
                                    <td class="text-center">{{$order->nama_penerima}}</td>
                                    <td class="text-center">{{$order->wa_penerima}}</td>
                                    <td class="text-center">Rp{{ number_format($order->belanja_transaksi, 0, '.', ',') }}</td>
                                    <td class="text-center">Rp{{ number_format($order->diskon_kupon, 0, '.', ',') }}</td></td>
                                    <td class="text-center">Rp{{ number_format($order->ongkir_transaksi, 0, '.', ',') }}</td>
                                    <td class="text-center">Rp{{ number_format($order->total_transaksi, 0, '.', ',') }}</td>
                                    <td class="text-center">{{$order->status_transaksi}}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($order->tanggal_transaksi)->format('m/d/Y') }}</td>
                                    <td>{{$order->resi_ekspedisi}}</td>
                                    <td class="text-center">
                                        <a href="{{route('admin.order.details', ['id' => $order->id_transaction])}}">
                                            <div class="list-icon-function view-icon">
                                                <div class="item eye">
                                                    <i class="icon-eye"></i>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="divider"></div>
            <div class="flex items-center justify-between flex-wrap gap10 wgp-pagination">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection