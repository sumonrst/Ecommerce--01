@extends('frontend.layouts.websiteapp')

@section('maincontent')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Contact Form Begin -->
    <div class="contact-form spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="user_information">
                        <nav class="navigation">
                            <ul class="mainmenu">
                                <li><a href="{{ route('dashboard.user') }}">Dashbord User</a></li>
                                <li><a href="{{ route('user.profile') }}">Profile</a></li>
                                <li><a href="">Products</a></li>
                                <li>
                                    <a href="{{ route('user.info') }}"
                                        class="{{ request()->routeIs('user.info') ? 'active_dashbord_user' : '' }}">Update User Information
                                    </a>
                                </li>
                                <li><a href="{{ route('user.password.change') }}">Password Change</a></li>
                                <li><a href="">Contact us</a></li>
                            </ul>
                        </nav>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="UserContent_intromation">

                        <!-- Contact Form Begin -->
                        <div class="">
                            <form action="{{ route('user.profile.update', $UserProfileData->id) }}" method="POST" enctype="multipart/form-data">
                               @csrf
                                <div class="row">
                                    <div class="col-lg-6 col-md-6">
                                        <input type="text" name="name" value="{{ $UserProfileData->name }}" placeholder="Your name">
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="text" name="username" value="{{ $UserProfileData->username }}" placeholder="Your username">
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="text" name="phone" value="{{ $UserProfileData->phone }}" placeholder="Your Phone">
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="text" name="gender" value="{{ $UserProfileData->gender }}" placeholder="Your Gender">
                                    </div>
                                    <div class="col-lg-12 col-md-12">
                                        <input type="email" name="email"  value="{{ $UserProfileData->email }}" placeholder="Your Email">
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <input type="file" name="photo" id="photo" placeholder="Select Photo">
                                    </div>
                                    <div class="col-lg-6 col-md-6">
                                        <img id="showImage" src="{{ (!empty($profileData->photo) ? asset('upload/admin_image/' . $profileData->photo) : asset('upload/no_image.png')) }}" alt="Admin"
                                        class="rounded-circle p-1 bg-primary" width="70px" height="70px">
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <textarea name="address" placeholder="Your message">{{ $UserProfileData->address }}</textarea>
                                    </div>
                                    <div class="col-lg-12 text-center">
                                        <button type="submit" class="site-btn">Update User Info</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- Contact Form End -->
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
