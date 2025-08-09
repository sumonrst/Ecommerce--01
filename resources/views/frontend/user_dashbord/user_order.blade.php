@extends('frontend.layouts.websiteapp')

@section('maincontent')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Contact Form Begin -->
    @php
        $id = Auth::user()->id;
        $UserProfileData = App\Models\User::find($id);
    @endphp
    <div class="contact-form spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="user_information">
                        <nav class="navigation">
                            <ul class="mainmenu">
                                <li><a href="{{ route('dashboard.user') }}">Dashbord User</a></li>
                                <li>
                                    <a href="{{ route('user.profile') }}"
                                        class="{{ request()->routeIs('user.profile') ? 'active_dashbord_user' : '' }}">Profile
                                    </a>
                                </li>
                                <li><a href="">Products</a></li>
                                <li><a href="{{ route('user.info') }}">Update User Information</a></li>
                                <li>
                                    <a href="{{ route('customerorderinvoice') }}"
                                        class="{{ request()->routeIs('customerorderinvoice') ? 'active_dashbord_user' : '' }}">My
                                        Order
                                    </a>
                                </li>
                                <li><a href="{{ route('user.password.change') }}">Password Change</a></li>
                                <li><a href="">Contact us</a></li>
                            </ul>
                        </nav>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="UserContent_intromationkk">

                        {{-- <img src="" style="width:450px;height: 150px;margin: 0 auto;display: flex;" alt=""> --}}

                        <div class="card-body">
                            <h4>Product Information</h4>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>SI No</th>
                                        <th>Name</th>
                                        <th>Images</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($orders as $key => $order)
                                        <tr>
                                            <td>{{ $order->user_name }}</td>
                                            <td>{{ $order->product_name }}</td>
                                            <td><img src="{{ asset($order->featured_image) }}"
                                                    style="width: 135px;height: 75px;margin: 0 auto;display: flex;"
                                                    alt="">
                                            </td>
                                            <td>{{ $order->price }}</td>
                                            <td>{{ $order->quantity }}</td>
                                            <td>
                                                <a href="" class="btn btn-success"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger" type="submit"><i
                                                            class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="card-body">
                    <h4>Customer Payment Information</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>SI No</th>
                                <th>Payment Method</th>
                                <th>Images</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($orders as $key => $order)
                                <tr>
                                    <td>{{ $order->user_name }}</td>
                                    <td>{{ $order->product_name }}</td>
                                    <td><img src="{{ asset($order->featured_image) }}"
                                            style="width: 135px;height: 75px;margin: 0 auto;display: flex;" alt="">
                                    </td>
                                    <td>{{ $order->price }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>
                                        <a href="" class="btn btn-success"><i
                                                class="fa-solid fa-pen-to-square"></i></a>
                                        <form action="" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit"><i
                                                    class="fa-solid fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <!-- Contact Form End -->

    <script type="text/javascript">
        $(document).ready(function() {
            $('#photo').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            });
        });
    </script>
@endsection
