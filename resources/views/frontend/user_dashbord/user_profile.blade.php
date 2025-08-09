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
                                <li><a href="{{ route('user.password.change') }}">Password Change</a></li>
                                <li><a href="">Contact us</a></li>
                            </ul>
                        </nav>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="UserContent_intromation">
                            <div class="user_image">
                                <img src="{{ asset($UserProfileData->photo) }}" style="width:450px;height: 150px;margin: 0 auto;display: flex;" alt="">
                                <h4>Name : {{ $UserProfileData->name }}</h4>
                                <h4>Email : {{ $UserProfileData->email }}</h4>
                                <h4>Phone : {{ $UserProfileData->phone }}</h4>
                                <h4>Gender : {{ $UserProfileData->gender }}</h4>
                            </div>
                            <div class="user_information">
                                <h4>About Me</h4>
                                <p>{{ $UserProfileData->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- Contact Form End -->

    <script type="text/javascript">
        $(document).ready(function () {
            $('#photo').change(function (e) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files[0]);
            });
        });
    </script>
@endsection
