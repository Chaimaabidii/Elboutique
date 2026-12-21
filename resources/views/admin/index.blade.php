@extends('layouts.admin')
@section('content')
<div class="main-content-inner">
    
    <div class="main-content-wrap">
        <div class="tf-section-2 mb-30">
            <div class="flex gap20 flex-wrap-mobile">
                <div class="w-half">

                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Total Orders</div>
                                    <h4>{{$dashboardDatas[0]->Total}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-dollar-sign"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Total Amount</div>
                                    <h4>{{$dashboardDatas[0]->TotalAmount}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Pending Orders</div>
                                    <h4>{{$dashboardDatas[0]->TotalOrdered}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-dollar-sign"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Pending Orders Amount</div>
                                    <h4>{{$dashboardDatas[0]->TotalOrderedAmount}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="w-half">

                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Delivered Orders</div>
                                    <h4>{{$dashboardDatas[0]->TotalDelivered}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-dollar-sign"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Delivered Orders Amount</div>
                                    <h4>{{$dashboardDatas[0]->TotalDeliveredAmount}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mb-20 wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-shopping-bag"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Canceled Orders</div>
                                    <h4>{{$dashboardDatas[0]->TotalCanceled}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="wg-chart-default">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap14">
                                <div class="image ic-bg">
                                    <i class="icon-dollar-sign"></i>
                                </div>
                                <div>
                                    <div class="mb-2 body-text">Canceled Orders Amount</div>
                                    <h4>{{$dashboardDatas[0]->TotalCanceledAmount}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    

                    

<!-- Réductions utilisées -->



                </div>

            </div>

            <div class="wg-box">
                <div class="flex items-center justify-between">
                    <h5>Monthly Revenue</h5>
                </div>
                <div class="flex flex-wrap gap40">
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t1"></div>
                                <div class="text-tiny">Total</div>
                            </div>
                        </div>
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny">{{$TotalAmount}}TND</h5>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2"></div>
                                <div class="text-tiny">Pending</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny !text-black">{{$TotalOrderedAmount}}TND</h5>
                        </div>
                        
                    </div>

                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2"></div>
                                <div class="text-tiny">Delivered</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny">{{$TotalDeliveredAmount}}TND</h5>
                        </div>
                    </div>
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2"></div>
                                <div class="text-tiny">Canceled</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny">{{$TotalCanceledAmount}}TND</h5>
                        </div>
                    </div>


                   

                    
                </div>
                
                <div id="line-chart-8"></div>
                
                
              
            </div>

        </div>













        


        <div class="tf-section-2 mb-30">

            <div class="wg-box">
                <div class="flex items-center justify-between">
                    <h5 class="mb-3 text-center">Loyalty & Discount Breakdown</h5>
                </div>
                <div class="flex flex-wrap gap40">
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t1"></div>
                                <div class="text-tiny">Loyalty Points</div>
                            </div>
                        </div>
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny">{{$totalLoyaltyPoints}}TND</h5>
                        </div>
                    </div>


                    
                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2"></div>
                                <div class="text-tiny">Discount via Points</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny !text-black">{{$totalLoyaltyDiscount}}TND</h5>
                        </div>
                        
                    </div>

                    <div>
                        <div class="mb-2">
                            <div class="block-legend">
                                <div class="dot t2"></div>
                                <div class="text-tiny">Discount via Coupons</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center gap10">
                            <h5 class="text-tiny">{{$totalCouponDiscount}}TND</h5>
                        </div>
                    </div>
                 


                   

                    
                </div>
                <div  >
                    <canvas id="loyaltyDoughnutChart" height="250"></canvas>
                </div>
                
                
                
            </div>
            <div class="flex gap-20 flex-wrap-mobile">
                <div class="items-center w-full mt-10 md:w-half">
                    
                    <!-- Loyalty Points -->
                    <div class="p-6 mb-20 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center justify-center gap-14">
                                <div class="image ic-bg">
                                    <i class="icon-star"></i>
                                </div>
                                <div>
                                    <div class="mb-2 text-center body-text">Loyalty Points</div>
                                    <h4 class="text-center">{{ $totalLoyaltyPoints }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Discount via Loyalty Points -->
                    <div class="p-6 mt-10 mb-20 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center justify-center gap-14">
                                <div class="image ic-bg">
                                    <i class="icon-percent"></i>
                                </div>
                                <div>
                                    <div class="mb-2 text-center body-text">Discount via Points</div>
                                    <h4 class="text-center">{{ $totalLoyaltyDiscount }} TND</h4>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Discount via Coupons -->
                    <div class="p-6 mb-20 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default">
                        <div class="flex items-center justify-center">
                            <div class="flex items-center justify-center gap-14">
                                <div class="image ic-bg">
                                    <i class="icon-tag"></i>
                                </div>
                                <div>
                                    <div class="mb-2 text-center body-text">Discount via Coupons</div>
                                    <h4 class="text-center">{{ $totalCouponDiscount }} TND</h4>
                                </div>
                            </div>
                        </div>
                    </div>
            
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
                                    <th style="width:70px">OrderNo</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Phone</th>
                                    <th class="text-center">Subtotal</th>
                                    <th class="text-center">Tax</th>
                                    <th class="text-center">Total</th>
    
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Order Date</th>
                                    <th class="text-center">Total Items</th>
                                    <th class="text-center">Delivered On</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                <tr>
                                    <td class="text-center">{{$order->id}}</td>
                                    <td class="text-center">{{$order->name}}</td>
                                    <td class="text-center">{{$order->phone}}</td>
                                    <td class="text-center">{{$order->subtotal}} TND</td>
                                    <td class="text-center">{{$order->tax}} TND</td>
                                    <td class="text-center">{{$order->total}} TND</td>
    
                                    
                                    <td class="text-center">
                                        @if($order->status == 'delivered')
                                            <span class="badge bg-success">Delivered</span>
                                        @elseif($order->status == 'canceled')
                                            <span class="badge bg-danger">Canceled</span>
                                        @else
                                            <span class="badge bg-warning">Ordered</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{$order->created_at}}</td>
                                    <td class="text-center">{{$order->orderItems->count()}}</td>
                                    <td class="text-center">{{$order->delivered_date}}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.order.details',['order_id'=>$order->id]) }}">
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
            </div>

        </div>
    </div>

</div>
@endsection

    @push('scripts')
    <script>
        (function ($) {
            var tfLineChart = (function () {
                var chartBar = function () {
                    var options = {
                        series: [{
                            name: 'Total',
                            data: [{{$AmountM}}]
                        }, {
                            name: 'Pending',
                            data: [{{$orderedAmountM}}]
                        }, {
                            name: 'Delivered',
                            data: [{{$DeliveredAmountM}}]
                        }, {
                            name: 'Canceled',
                            data: [{{$CanceledAmountM}}]
                        }],
                        chart: {
                            type: 'bar',
                            height: 325,
                            toolbar: { show: false },
                        },
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                columnWidth: '10px',
                                endingShape: 'rounded'
                            }
                        },
                        dataLabels: { enabled: false },
                        colors: ['#2377FC', '#FFA500', '#078407', '#FF0000'],
                        xaxis: {
                            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                                         'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                            labels: {
                                style: { colors: '#212529' }
                            }
                        },
                        yaxis: { show: true },
                        fill: { opacity: 1 },
                        tooltip: {
                            y: {
                                formatter: function (val) {
                                    return val + " TND";
                                }
                            }
                        }
                    };
        
                    var chart = new ApexCharts(
                        document.querySelector("#line-chart-8"),
                        options
                    );
                    if ($("#line-chart-8").length > 0) {
                        chart.render();
                    }
                };
        
                return {
                    load: function () {
                        chartBar();
                    }
                };
            })();
        
            $(window).on("load", function () {
                tfLineChart.load();
            });
        })(jQuery);
        </script>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('loyaltyDoughnutChart').getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Loyalty Points', 'Discount via Points (TND)', 'Discount via Coupons (TND)'],
                datasets: [{
                    data: [
                        {{ $totalLoyaltyPoints }},
                        {{ $totalLoyaltyDiscount }},
                        {{ $totalCouponDiscount }}
                    ],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.7)', // blue
                        'rgba(255, 159, 64, 0.7)', // orange
                        'rgba(255, 99, 132, 0.7)'  // red
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 14 },
                            color: '#333'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                return label.includes('Points') ? `${value} pts` : `${value} TND`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>









    @endpush