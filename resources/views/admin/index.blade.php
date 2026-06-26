@extends('layouts.admin')
@section('content')
<style>
    .btn-chart-small {
        padding: 4px 12px;
        font-size: 12px;
        border: 1px solid #e0e0e0;
        background: #f8f9fa;
        color: #666;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-chart-small:hover {
        background: #eee;
    }

    .chart-btn-active {
        background: black !important;
        color: white !important;
        border-color: black !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }
</style>
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="tf-section-2 mb-30">
            <div class="flex gap20 flex-wrap-mobile">
                <div class="w-half">

                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Total Orders</div>
                                    <h4>{{ $totalOrders }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-rupiah"><div class="icon"><span style="font-style: normal;">Rp</span></div></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Total Amount</div>
                                    <h4>{{ number_format($totalAmount, 0, '.', ',') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Pending Orders</div>
                                    <h4>{{ $pendingOrders }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-rupiah"><div class="icon"><span style="font-style: normal;">Rp</span></div></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Pending Orders Amount</div>
                                    <h4><h4>{{ number_format($pendingAmount, 0, '.', ',') }}</h4></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="w-half">

                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Delivered Orders</div>
                                    <h4>{{$deliveredOrders}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-rupiah"><div class="icon"><span style="font-style: normal;">Rp</span></div></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Delivered Orders Amount</div>
                                    <h4><h4>{{ number_format($deliveredAmount, 0, '.', ',') }}</h4></h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default mb-30">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Canceled Orders</div>
                                    <h4>{{$canceledOrders}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-rupiah"><div class="icon"><span style="font-style: normal;">Rp</span></div></i>
                                </div>
                                <div>
                                    <div class="body-text mb-2">Canceled Orders Amount</div>
                                    <h4><h4>{{ number_format($canceledAmount, 0, '.', ',') }}</h4></h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="wg-box">
                <div class="flex items-center justify-between">
                    <h5>Earnings revenue</h5>
                </div>
                <div class="flex flex-wrap gap40">
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t1" style="background-color: #2377FC;"></div>
                                <div class="text-tiny">Revenue</div>
                            </div>
                        </div>
                        <div class="flex items-center gap10">
                            <h6>Rp{{ number_format($thisMonthRevenue, 0, '.', ',') }}</h6>
                            <div class="box-icon-trending up">
                                <i class="icon-trending-up"></i>
                                <div class="body-title number">{{$revenueGrowth}}%</div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2" style="background-color: #FFA500;"></div>
                                <div class="text-tiny">Orders</div>
                            </div>
                        </div>
                        <div class="flex items-center gap10">
                            <h6>{{ number_format($thisMonthOrders, 0, '.', ',') }}</h6>
                            <div class="box-icon-trending up">
                                <i class="icon-trending-up"></i>
                                <div class="body-title number">{{$orderGrowth}}%</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="line-chart-8"></div>
                <div class="chart-controls" style="display: flex; justify-content: center; gap: 10px; margin-top: 3px;">
                    <button id="btn-all" class="btn-chart-small">All</button>
                    <button id="btn-revenue" class="btn-chart-small">Revenue</button>
                    <button id="btn-orders" class="btn-chart-small">Orders</button>
                </div>
            </div>
        </div>
        
        <div class="tf-section mb-30">
            <div class="wg-box">
                <div class="flex items-center justify-between">
                    <h5>Recent orders</h5>
                    <div class="dropdown default">
                        <a class="btn btn-secondary dropdown-toggle" href="{{route('admin.orders')}}">
                            <span class="view-all">View all</span>
                        </a>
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
                                @forelse ($recentOrders as $order)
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
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            No orders in the last 3 days
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {

        const revenues = @json($revenues);
        const orders   = @json($orders);
        const labels   = @json($labels);

        var chart = new ApexCharts(
            document.querySelector("#line-chart-8"),
            {
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: { show: false }
                },

                series: [],

                xaxis: {
                    categories: labels
                },

                plotOptions: {
                    bar: {
                        columnWidth: '40%'
                    }
                },

                colors: ['#2377FC', '#FFA500'],

                dataLabels: {
                    enabled: false
                },

                legend: {
                    show: false
                },

                tooltip: {
                    y: {
                        formatter: function (val, opts) {
                            if (opts.seriesIndex === 0 && chart.w.globals.seriesNames[0] === 'Revenue') {
                                return 'Rp ' + val.toLocaleString('id-ID');
                            }
                            return val + ' orders';
                        }
                    }
                }
            }
        );

        chart.render();

        function setActive(btnId) {
            ['btn-all','btn-revenue','btn-orders'].forEach(id => {
                document.getElementById(id).classList.remove('chart-btn-active');
            });
            document.getElementById(btnId).classList.add('chart-btn-active');
        }
        
        function showAll() {
            chart.updateOptions({
                colors: ['#2377FC', '#FFA500'],
                yaxis: [
                    {
                        title: { text: 'Revenue' },
                        labels: {
                            formatter: val => 'Rp ' + val.toLocaleString('id-ID')
                        }
                    },
                    {
                        opposite: true,
                        title: { text: 'Orders' }
                    }
                ]
            });

            chart.updateSeries([
                { name: 'Revenue', data: revenues },
                { name: 'Orders', data: orders }
            ]);

            setActive('btn-all');
        }

        function showRevenue() {
            chart.updateOptions({
                colors: ['#2377FC'],
                yaxis: {
                    title: { text: 'Revenue' },
                    labels: {
                        formatter: val => 'Rp ' + val.toLocaleString('id-ID')
                    }
                }
            });

            chart.updateSeries([
                { name: 'Revenue', data: revenues }
            ]);

            setActive('btn-revenue');
        }


        function showOrders() {
            chart.updateOptions({
                colors: ['#FFA500'],
                yaxis: {
                    title: { text: 'Orders' }
                }
            });

            chart.updateSeries([
                { name: 'Orders', data: orders }
            ]);

            setActive('btn-orders');
        }

        document.getElementById('btn-all').onclick     = showAll;
        document.getElementById('btn-revenue').onclick = showRevenue;
        document.getElementById('btn-orders').onclick  = showOrders;

        showAll();

    });
</script>
