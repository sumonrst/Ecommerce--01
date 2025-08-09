    <!-- Blog Section Begin -->
    <section class="from-blog spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title from-blog__title">
                        <h2>From The Blog</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @if ($blogposts->count() > 0)


                    @foreach ($blogposts as $blogpost)
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <div class="blog__item">
                                <div class="blog__item__pic">
                                    <img src="{{ asset($blogpost->featured_image) }}" alt="">
                                </div>
                                <div class="blog__item__text">
                                    <ul>
                                        <li><i class="fa fa-calendar-o"></i> {{ \Carbon\Carbon::parse($blogpost->created_at)->format('M j,Y') }}</li>
                                        <li><i class="fa fa-comment-o"></i> 5</li>
                                        <li><i class="fa-solid fa-eye"></i> {{ $blogpost->views }}</li>
                                    </ul>
                                    <h5><a href="{{ route('singleblogpost', $blogpost->id) }}">{{ $blogpost->title }}</a></h5>
                                    <p>{{ $blogpost->excerpt }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p>No posts available at the moment.</p>
                    </div>
                @endif

            </div>
        </div>
    </section>
    <!-- Blog Section End -->
