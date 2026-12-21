@extends('layouts.app')
@section('content')
    <style>
        .table> :not(caption)>tr>th {
          padding: 0.625rem 1.5rem .625rem !important;
          background-color: #6a6e51 !important;
        }

        .table>tr>td {
          padding: 0.625rem 1.5rem .625rem !important;
        }

        .table-bordered> :not(caption)>tr>th,
        .table-bordered> :not(caption)>tr>td {
          border-width: 1px 1px;
          border-color: #6a6e51;
        }

        .table> :not(caption)>tr>td {
          padding: .8rem 1rem !important;
        }
        .bg-success {
          background-color: #40c710 !important;
        }

        .bg-danger {
          background-color: #f44032 !important;
        }

        .bg-warning {
          background-color: #f5d700 !important;
          color: #000;
        }
    </style>
    <main class="pt-90" style="padding-top: 0px;">
        <div class="pb-4 mb-4"></div>
        <section class="container my-account">
            <h2 class="page-title">Orders</h2>
            
            <div class="row">
                <div class="col-lg-2">
                    @include('user.account-nav')
                </div>

                <div class="col-lg-10">
                    <div class="wg-table table-all-user">
                        <div class="alert d-flex align-items-center justify-content-between"
                            role="alert"
                            style="background-color: #f0f0f0; padding: 15px; border-radius: 10px; color: #000;">
                            <div class="d-flex align-items-center">
                                <i class="fa fa-star me-2" style="color: #ffc107;"></i>
                                <strong>You have {{ $points }} loyalty points</strong>
                            </div>
                            <span class="badge bg-primary">{{ $points }} pts</span>
                        </div>
                
                        
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 80px">OrderNo</th>
                                        <th>Name</th>
                                        <th class="text-center">Phone</th>
                                        <th class="text-center">Subtotal</th>
                                        <th class="text-center">Tax</th>
                                        <th class="text-center">Total</th>

                                        <th class="text-center">Status</th>
                                        <th class="text-center">Order Date</th>
                                        <th class="text-center">Items</th>
                                        <th class="text-center">Delivered On</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ( $orders as $order)
                                    <tr>
                                        <td class="text-center">{{ $order->id}}</td>
                                        <td class="text-center">{{ $order->name}}</td>
                                        <td class="text-center">{{ $order->phone}}</td>
                                        <td class="text-center">{{ $order->subtotal}} DT</td>
                                        <td class="text-center">{{ $order->tax}} DT </td>
                                        <td class="text-center">{{ $order->total}} DT </td>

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
                                            <a href="{{ route('user.order.details',['order_id'=> $order->id]) }}">
                                                <div class="list-icon-function view-icon">
                                                    <div class="item eye">
                                                        <i class="fa fa-eye"></i>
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
                    <div class="flex flex-wrap items-center justify-between gap10 wgp-pagination">
                        {{ $orders->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection