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
                <div class="col-lg-12">
                    <div class="UserContent_intromationkk">



<link rel="stylesheet" href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Invoice 1 - Bootstrap Brain Component -->
<section class="py-3 py-md-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-9 col-xl-12 col-xxl-12">
        <div class="row gy-3 mb-3">
          <div class="col-6">
            <h2 class="text-uppercase text-endx m-0">Invoice</h2>
          </div>
          <div class="col-6">
            <a class="d-block text-end" href="#!">
              <img src="https://finance.naweriindustries.com/assets/images/logo%20-%20naweriindustries.jpeg" class="img-fluid" alt="BootstrapBrain Logo" width="135" height="44">
            </a>
          </div>
          <div class="col-12">
            <h4>From</h4>
            <address>
              <strong>BootstrapBrain</strong><br>
              875 N Coast Hwybr<br>
              Laguna Beach, California, 92651<br>
              United States<br>
              Phone: (949) 494-7695<br>
              Email: email@domain.com
            </address>
          </div>
        </div>
        @php
            use Carbon\Carbon;
            $id = Auth::user()->id;
            $UserProfileData = App\Models\User::find($id);
            $date = Carbon::createFromFormat('d/m/Y', '18/12/2025');
        @endphp
        <div class="row mb-3">
          <div class="col-12 col-sm-6 col-md-8">
            <h4>Bill To</h4>
            <address>
              <strong>Name : {{ $UserProfileData->name }}</strong><br>
              7657 NW Prairie View Rd<br>
              Kansas City, Mississippi, 64151<br>
              United States<br>
              Phone: (816) 741-5790<br>
              Email: email@client.com
            </address>
          </div>
          <div class="col-12 col-sm-6 col-md-4">
            <h4 class="row">
              <span class="col-6">Invoice #</span>
              <span class="col-6 text-sm-end">INT-001</span>
            </h4>
            <div class="row">
              <span class="col-6">Account</span>
              <span class="col-6 text-sm-end">786-54984</span>
              <span class="col-6">Order ID</span>
              <span class="col-6 text-sm-end">#9742</span>
              <span class="col-6">Invoice Date</span>
              <span class="col-6 text-sm-end">{{ $date->format('d-m-Y'); }}</span>
              <span class="col-6">Due Date</span>
              <span class="col-6 text-sm-end">18/12/2025</span>
            </div>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th scope="col" class="text-uppercase">SI No</th>
                    <th scope="col" class="text-uppercase">Name</th>
                    <th scope="col" class="text-uppercase">Image</th>
                    <th scope="col" class="text-uppercase">Unit Price</th>
                    <th scope="col" class="text-uppercase">Order No</th>
                    <th scope="col" class="text-uppercase">Amount</th>
                    <th scope="col" class="text-uppercase">Total Amt</th>
                  </tr>
                </thead>
                <tbody class="table-group-divider">
                @php
                    $totalAmount = 0;
                @endphp
                @foreach ($orders as $key => $order)
                @php
                     $totalAmount += $order->price * $order->quantity;
                @endphp
                  <tr>
                    <th scope="row">{{ $key + 1 }}</th>
                    <td>{{ $order->product_name }}</td>
                    <td><img src="{{ asset($order->featured_image) }}"
                            style="width: 70px;height: 50px;margin: 0 auto;display: flex;"
                            alt="">
                    </td>
                    <td>{{ $order->price }}</td>
                    <td>{{ $order->order_id }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $totalAmount }}</td>
                  </tr>
                @endforeach

                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="row">
            <td>
                <a href="{{ route('invoice.download', $order->order_id) }}" class="btn btn-sm btn-success">
                    Download PDF
                </a>
            </td>
          <div class="col-12 text-end">
            {{-- <button type="submit" class="btn btn-primary mb-3">Download Invoice</button> --}}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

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
