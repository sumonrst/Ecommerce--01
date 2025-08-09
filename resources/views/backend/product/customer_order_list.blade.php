@extends('backend.master')

@section('content')
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Product Order List</h1>
                        <div class="error_message">
                            @if (session('success'))
                                <div
                                    style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border: 1px solid #c3e6cb;">
                                    {{ session('success') }}
                                </div>
                            @endif
                        </div>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Product Order List Page</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">

                    <!-- /.col-md-6 -->
                    <div class="col-lg-12">
                        <div class="card card-primary card-outline">
                            {{-- <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h5 class="m-0">Product</h5>
                                    <a href="" class="btn btn-primary">+ Add New</a>
                                </div>
                            </div> --}}
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Purchaser Name  </th>
                                            <th>Order Id</th>
                                            <th>Price</th>
                                            <th>Payment Type</th>
                                            <th>Order Status</th>
                                            <th>Payment Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $key => $order)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $order->user_name }}</td>
                                            <td>{{ $order->order_id }}</td>
                                            <td>{{ $order->price }}</td>
                                            <td>{{ $order->payment_type }}</td>
                                            <td>{{ $order->status }}</td>
                                            <td>{{ $order->payment_status }}</td>
                                            <td>
                                               <form action="{{ route('approve_customer_orders',$order->id) }}" method="POST" style="display:inline-block">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" {{ $order->status == 'approved' ? 'disabled' : '' }}>Approve</button>
                                                </form>
                                                <form action="{{ route('cancel_customer_orders',$order->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    <button class="btn btn-danger btn-sm" {{ $order->status == 'cancel' ? 'disabled' : '' }}>
                                                        Cancel
                                                    </button>
                                                </form>
                                            </td>

                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-md-6 -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content -->








    <style>
        .is-invalid {
            border-color: #dc3545;
        }
    </style>
@endsection
