
@extends('frontend.layouts.websiteapp')
@section('maincontent')
<!-- Breadcrumb Section Begin -->
    <section class="breadcrumb-section set-bg" data-setbg="{{ asset('frontend') }}/img/breadcrumb.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Shopping Cart</h2>
                        <div class="breadcrumb__option">
                            <a href="./index.html">Home</a>
                            <span>Shopping Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb Section End -->

    <!-- Shoping Cart Section Begin -->
    <section class="shoping-cart spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shoping__cart__table">

                        <table>
                            <thead>
                                <tr>
                                    <th class="shoping__product">Products</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                @php
                                    $cart = session('cart', []);
                                    $total = 0;
                                @endphp


                                @foreach ($cart as $productId => $product)
                                 @php $total += $product['price'] * $product['quantity']; @endphp
                                    <tr>
                                        <td class="shoping__cart__item">
                                            <img src="{{ asset($product['image']) }}" alt="" style="width: 80px;">
                                            <h5>{{ $product['name'] }}</h5>
                                        </td>
                                        <td class="shoping__cart__price">
                                            ${{ $product['price'] }}
                                        </td>
                                        <td class="shoping__cart__quantity">
                                            <div class="quantity">
                                                <div class="pro-qty">
                                                    <span class="dec qtybtn" data-id="{{ $productId }}">-</span>
                                                    <input type="text" value="{{ $product['quantity'] }}" data-id="{{ $productId }}" class="qty-input" readonly>
                                                    <span class="inc qtybtn" data-id="{{ $productId }}">+</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="shoping__cart__total">
                                            ${{ $product['price'] * $product['quantity'] }}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                {{-- <div class="col-lg-12">
                    <div class="shoping__cart__btns">
                        <a href="#" class="primary-btn cart-btn">CONTINUE SHOPPING</a>
                        <a href="#" class="primary-btn cart-btn cart-btn-right"><span class="icon_loading"></span>
                            Upadate Cart</a>
                    </div>
                </div> --}}
                <div class="col-lg-6">
                    {{-- <div class="shoping__continue">
                        <div class="shoping__discount">
                            <h5>Discount Codes</h5>
                            <form action="#">
                                <input type="text" placeholder="Enter your coupon code">
                                <button type="submit" class="site-btn">APPLY COUPON</button>
                            </form>
                        </div>
                    </div> --}}
                </div>
                <div class="col-lg-6">
                    <div class="shoping__checkout">
                        <h5>Cart Total</h5>
                        <ul>
                            <li>Subtotal <span>${{ $product['price'] * $product['quantity'] }}</span></li>
                            <li>Total <span>${{ $total }}</span></li>
                        </ul>
                        <a href="{{ route('checkoutform') }}" class="primary-btn">PROCEED TO CHECKOUT</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Shoping Cart Section End -->



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.qtybtn').on('click', function () {
            var productId = $(this).data('id');
            var action = $(this).hasClass('inc') ? 'increase' : 'decrease';
            var $input = $('.qty-input[data-id="' + productId + '"]');

            $.ajax({
                url: '{{ route("cart.update.quantity") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    action: action
                },
                success: function (response) {
                    if (response.success) {
                        $input.val(response.new_quantity);
                        $('#cart-count').text(response.total_quantity);
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    alert("Server error occurred.");
                }
            });
        });

        // this code for dauble (- +) icon remove
        $('.pro-qty .dec.qtybtn:not([data-id])').remove();
        $('.pro-qty .inc.qtybtn:not([data-id])').remove();

    });
</script>


@endsection


