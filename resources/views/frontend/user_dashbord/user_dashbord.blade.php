@extends('frontend.layouts.websiteapp')


@section('maincontent')
    <!-- Contact Form Begin -->
    <div class="contact-form spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="user_information">
                        <nav class="navigation">
                            <ul class="mainmenu">
                                <li>
                                     <a href="{{ route('dashboard.user') }}"
                                        class="{{ request()->routeIs('dashboard.user') ? 'active_dashbord_user' : '' }}">Dashboard User
                                    </a>
                                </li>
                                <li><a href="{{ route('user.profile') }}">Profile</a></li>
                                <li><a href="">Products</a></li>
                                <li><a href="{{ route('user.info') }}">Update User Information</a></li>
                                <li><a href="{{ route('user.password.change') }}">Password Change</a></li>
                                <li><a href="{{ route('customerorderinvoice') }}">My Order</a></li>
                                <li><a href="">Contact us</a></li>
                            </ul>
                        </nav>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="UserContent_intromation">
                        <h2>User Content</h2>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Contact Form End -->
@endsection
