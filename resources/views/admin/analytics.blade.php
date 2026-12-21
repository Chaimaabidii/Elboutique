@extends('layouts.admin')

@section('content')
<div class="main-content-inner">
<div class="px-6 mt-4 mb-10 tf-section-2">
    <div class="wg-box">
        <div class="flex items-center justify-between">
            <h5>Sales Prediction Chart</h5>
        </div>
        <canvas id="salesChart" width="400" height="200"></canvas>
    </div>

    <div class="flex gap-20 mt-8 flex-wrap-mobile">
        <div class="items-center w-full md:w-half">
    
            <!-- Actual Sales -->
            <div class="p-6 mb-10 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default" >
                <div class="flex items-center justify-center gap-14">
                    <div class="image ic-bg">
                        <i class="icon-star"></i>
                    </div>
                    <div>
                        <div class="mb-2 body-text">Actual Sales</div>
                        <h4>{{ $total_actual_sales }}</h4>
                    </div>
                </div>
            </div>
    
            <!-- Predicted Sales -->
            <div class="p-6 mb-10 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default" style="margin-top: 30px;">
                <div class="flex items-center justify-center gap-14">
                    <div class="image ic-bg">
                        <i class="icon-tag"></i>
                    </div>
                    <div>
                        <div class="mb-2 body-text">Predicted Sales</div>
                        <h4>{{ $total_predicted_sales }}</h4>
                    </div>
                </div>
            </div>
    
            <!-- Total Orders -->
            <div class="p-6 mb-10 text-center bg-gray-100 rounded-lg shadow-lg wg-chart-default" style="margin-top: 30px;">
                <div class="flex items-center justify-center gap-14">
                    <div class="image ic-bg">
                        <i class="icon-tag"></i>
                    </div>
                    <div>
                        <div class="mb-2 body-text">Total Orders</div>
                        <h4>{{ $total_orders }}</h4>
                    </div>
                </div>
            </div>
    
        </div>
    </div>
    
</div>

<!-- Prediction Table -->
<div class="px-6 mt-4 mb-16 tf-section">
    <div class="wg-box">
        <div class="flex items-center justify-between mb-4">
            <h5 class="text-lg font-semibold">📋 Prediction Details</h5>

                    <a class="btn btn-success tf-button w208" href="{{ route('admin.analytics.rapport')}}" target="_blank">
                        <i class="icon-file-pdf"></i> Export PDF Report
                    </a>
                    
        </div>

        <div class="wg-table table-all-user">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="text-center table-light">
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Actual Quantity</th>
                            <th>Predicted Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($predictions as $item)
                            <tr class="text-center">
                                <td>{{ $item->product_id }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->total_sales }}</td>
                                <td>{{ $item->predicted_sales }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@push('scripts')
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');

    const labels = @json($sales->pluck('product_id'));
    const actualSales = @json($sales->pluck('total_sales'));
    const predictedSales = @json($predictions->pluck('predicted_sales'));

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Actual Sales',
                    data: actualSales,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: false,
                    tension: 0.1
                },
                {
                    label: 'Predicted Sales',
                    data: predictedSales,
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: false,
                    tension: 0.1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        label: tooltipItem => `${tooltipItem.dataset.label}: ${tooltipItem.raw}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        max: Math.max(...actualSales.concat(predictedSales)) + 5,
                        min: 0,
                    },
                    grid: { color: 'rgba(200, 200, 200, 0.2)' }
                },
                x: {
                    grid: { color: 'rgba(200, 200, 200, 0.2)' }
                }
            }
        }
    });
</script>
@endpush

@endsection
