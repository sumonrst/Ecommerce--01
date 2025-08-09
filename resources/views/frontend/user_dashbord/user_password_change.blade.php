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
                                <li><a href="{{ route('customerorderinvoice') }}">My Order</a></li>
                                <li>
                                    <a href="{{ route('user.password.change') }}"
                                        class="{{ request()->routeIs('user.password.change') ? 'active_dashbord_user' : '' }}">Password Change
                                    </a>
                                </li>
                                <li><a href="">Contact us</a></li>
                            </ul>
                        </nav>

                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="UserContent_intromation">
                            <div class="">
                                <form action="{{ route('user.password.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12">
                                            <label>Old Password</label>
                                            <input type="password"
                                                    class="form-control @error('old_password') is-invalid @enderror"
                                                    name="old_password" id="old_password" />
                                                @error('old_password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <label>New Password</label>
                                            <input type="password"
                                                    class="form-control @error('new_password') is-invalid @enderror"
                                                    name="new_password" id="new_password" />
                                                @error('new_password')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                        </div>
                                        <div class="col-lg-12 col-md-12">
                                            <label>Confirm New Password</label>
                                            <input type="password" class="form-control"
                                                    name="new_password_confirmation" id="new_password_confirmation" />
                                        </div>


                                        <div class="col-lg-12 text-center">
                                            <button type="submit" class="site-btn">Update User Password</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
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
