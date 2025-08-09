    <!-- Categories Section Begin -->
    <section class="categories">
        <div class="container">
            <div class="row">
                <div class="categories__slider owl-carousel">
                    @foreach ($foods as $food)
                    <div class="col-lg-3">
                        <div class="categories__item set-bg" data-setbg="{{ asset($food->featured_image) }}">
                            <h5><a href="#">{{ $food->name }}</a></h5>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <!-- Categories Section End -->




