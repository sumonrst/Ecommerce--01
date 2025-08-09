@extends('frontend.layouts.websiteapp')

@section('maincontent')
    <!-- Review Section Start -->

    <div class="modal fade" id="categorymodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Your Review</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('review.store') }}" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $singleproducts->id }}">

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="review_title">Review Title : </label>
                            <input type="text" name="review_title" id="review_title" class="form-control"
                                placeholder="Enter Review Title">
                            <span id="review_title" class="text-danger"></span>
                            @error('review_title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="cat_description">Rate our overall services.</label>
                            <select class="form-control" name="rating" id="rate">
                                <option value="1star">1</option>
                                <option value="2stars">2</option>
                                <option value="3stars">3</option>
                                <option value="4stars">4</option>
                                <option value="5stars">5</option>
                            </select>
                        </div>
                        <br>
                        <br>
                        <div class="form-group">
                            <label for="review_description">Review Description :</label>
                            <textarea class="form-control" name="review_message" id="review_message" placeholder="Enter Review Description"></textarea>
                            @error('review_description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Review Section End -->


    <!-- Product Details Section Begin -->
    <section class="product-details spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__pic">
                        <div class="product__details__pic__item">
                            <img class="product__details__pic__item--large"
                                src="{{ asset($singleproducts->featured_image) }}" alt="">
                        </div>
                        <div class="product__details__pic__slider owl-carousel">
                            {{-- @foreach ($galleryImages as $single)
                            <img data-imgbigurl="{{ asset('uploads/products/' . trim($single)) }}"
                                src="{{ asset('uploads/products/' . trim($single)) }}" alt="">
                            @endforeach --}}

                            <img data-imgbigurl="img/product/details/product-details-2.jpg"
                                src="img/product/details/thumb-1.jpg" alt="">

                        </div>
                    </div>
                </div>

                @php
                    $reviewCount = DB::table('review_replies')->where('product_id', $singleproducts->id)->count();
                    //$reviews = DB::table('reviews')->where('product_id', $singleproducts->id)->latest()->get();
                    //dd($reviewCount);
                    $reviews = DB::table('reviews')
                    ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
                    ->where('reviews.product_id', $singleproducts->id)
                    ->select('reviews.*', 'users.name as user_name')
                    ->latest('reviews.created_at')
                    ->get();



                    $totalReviewReplyCount = DB::table('review_replies')->count();

                @endphp

                <div class="col-lg-6 col-md-6">
                    <div class="product__details__text">
                        <h3>{{ $singleproducts->name }}</h3>
                        <div class="product__details__rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <span>({{ $totalReviewReplyCount }} reviews)</span>
                        </div>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#categorymodal">
                            Write a Review
                        </button>
                        <div class="product__details__price">${{ $singleproducts->price }}</div>
                        @if ($singleproducts->long_description)
                            <p>{{ $singleproducts->long_description }}</p>
                        @else
                            <p>Description not posted yet!</p>
                        @endif
                        <div class="product__details__quantity">
                            <div class="quantity">
                                <div class="pro-qty">
                                    <input type="text" value="1">
                                </div>
                            </div>
                        </div>
                        <a href="#" class="primary-btn">ADD TO CARD</a>
                        <a href="#" class="heart-icon"><span class="icon_heart_alt"></span></a>
                        <ul>
                            <li><b>Availability</b> <span>In Stock</span></li>
                            <li><b>Shipping</b> <span>01 day shipping. <samp>Free pickup today</samp></span></li>
                            <li><b>Weight</b> <span>0.5 kg</span></li>
                            <li><b>Share on</b>
                                <div class="share">
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-instagram"></i></a>
                                    <a href="#"><i class="fa fa-pinterest"></i></a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="product__details__tab">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs-1" role="tab"
                                    aria-selected="true">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab"
                                    aria-selected="false">Information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab"
                                    aria-selected="false">Reviews <span>({{ $totalReviewReplyCount }})</span></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tabs-1" role="tabpanel">
                                <div class="product__details__tab__desc">
                                    <h6>Products Infomation description</h6>
                                    <p>Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui.
                                        Pellentesque in ipsum id orci porta dapibus. Proin eget tortor risus. Vivamus
                                        suscipit tortor eget felis porttitor volutpat. Vestibulum ac diam sit amet quam
                                        vehicula elementum sed sit amet dui. Donec rutrum congue leo eget malesuada.
                                        Vivamus suscipit tortor eget felis porttitor volutpat. Curabitur arcu erat,
                                        accumsan id imperdiet et, porttitor at sem. Praesent sapien massa, convallis a
                                        pellentesque nec, egestas non nisi. Vestibulum ac diam sit amet quam vehicula
                                        elementum sed sit amet dui. Vestibulum ante ipsum primis in faucibus orci luctus
                                        et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam
                                        vel, ullamcorper sit amet ligula. Proin eget tortor risus.</p>
                                    <p>Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Lorem
                                        ipsum dolor sit amet, consectetur adipiscing elit. Mauris blandit aliquet
                                        elit, eget tincidunt nibh pulvinar a. Cras ultricies ligula sed magna dictum
                                        porta. Cras ultricies ligula sed magna dictum porta. Sed porttitor lectus
                                        nibh. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a.
                                        Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui. Sed
                                        porttitor lectus nibh. Vestibulum ac diam sit amet quam vehicula elementum
                                        sed sit amet dui. Proin eget tortor risus.</p>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-2" role="tabpanel">
                                <div class="product__details__tab__desc">
                                    <h6>Products Infomation</h6>
                                    <p>Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui.
                                        Pellentesque in ipsum id orci porta dapibus. Proin eget tortor risus.
                                        Vivamus suscipit tortor eget felis porttitor volutpat. Vestibulum ac diam
                                        sit amet quam vehicula elementum sed sit amet dui. Donec rutrum congue leo
                                        eget malesuada. Vivamus suscipit tortor eget felis porttitor volutpat.
                                        Curabitur arcu erat, accumsan id imperdiet et, porttitor at sem. Praesent
                                        sapien massa, convallis a pellentesque nec, egestas non nisi. Vestibulum ac
                                        diam sit amet quam vehicula elementum sed sit amet dui. Vestibulum ante
                                        ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae;
                                        Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet ligula.
                                        Proin eget tortor risus.</p>
                                    <p>Praesent sapien massa, convallis a pellentesque nec, egestas non nisi. Lorem
                                        ipsum dolor sit amet, consectetur adipiscing elit. Mauris blandit aliquet
                                        elit, eget tincidunt nibh pulvinar a. Cras ultricies ligula sed magna dictum
                                        porta. Cras ultricies ligula sed magna dictum porta. Sed porttitor lectus
                                        nibh. Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a.</p>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-3" role="tabpanel">
                                <div class="product__details__tab__desc">
                                    <h6>Products Infomation</h6>

                                    {{-- @foreach ($replies as $replie)
                                                <h4>{{ $replie->user_name }}</h4>
                                                <p>{{ $replie->review_replay_message }}</p>
                                    @endforeach --}}

                                    @foreach ($reviews as $item)
                                        <h4>{{ $item->user_name }}</h4>
                                        <p>{{ $item->review_message }}</p>

                                        {{-- Start Replay Query --}}

                                        @php
                                            $replies = DB::table('review_replies')
                                                ->join('users', 'review_replies.user_id', '=', 'users.id')
                                                ->where('review_replies.review_id', $item->id)
                                                ->select('review_replies.review_replay_message', 'users.name as user_name')
                                                ->orderBy('review_replies.id', 'asc')
                                                ->get();
                                        @endphp


                                        @if ($replies->count())
                                            <div class="pl-4 mt-2 border-left">
                                                <strong>Replies:</strong>
                                                @foreach ($replies as $reply)
                                                    <div class="mb-2">
                                                        <span class="text-primary">{{ $reply->user_name }}:</span>
                                                        {{ $reply->review_replay_message }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        {{-- End Replay Query --}}

                                        @auth
                                            @if (auth()->user()->role =='supper_admin' || auth()->user()->role == 'admin' || auth()->user()->role =='user')
                                                <button class="btn btn-primary" data-toggle="modal" data-target="#productreplay">
                                                    Replay
                                                </button>
                                            @endif
                                        @endauth

                                    @endforeach



                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Product Details Section End -->


    <!-- Product Replay Modal Start -->
    <div class="modal fade" id="productreplay" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Your Replay</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('review.replay.store') }}" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $singleproducts->id }}">
                    <input type="hidden" name="review_id" value="{{ $singleproducts->id }}">

                    <div class="modal-body">
                        <br>
                        <div class="form-group">
                            <label for="review_replay_message">Replay Message :</label>
                            <textarea class="form-control" name="review_replay_message" id="review_replay_message" placeholder="Enter Replay Message"></textarea>
                            @error('review_replay_message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit Replay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Product Replay Modal End -->





    <!-- Related Product Section Begin -->
    <section class="related-product">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title related__product__title">
                        <h2>Related Product</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($relatedProducts as $relatedProduct)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="product__item">
                            <div class="product__item__pic set-bg"
                                data-setbg="{{ asset($relatedProduct->featured_image) }}">
                                <ul class="product__item__pic__hover">
                                    <li><a href="#"><i class="fa fa-heart"></i></a></li>
                                    <li><a href="#"><i class="fa fa-retweet"></i></a></li>
                                    <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                                </ul>
                            </div>
                            <div class="product__item__text">
                                <h6><a href="#">{{ $relatedProduct->name }}</a></h6>
                                <h6>{{ $relatedProduct->category_name }}</h6>
                                <h5>{{ $relatedProduct->price }}</h5>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </section>
    <!-- Related Product Section End -->
@endsection
