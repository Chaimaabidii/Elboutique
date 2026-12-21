@extends('layouts.app')
@section('content')


<main>

    <section class="swiper-container js-swiper-slider swiper-number-pagination slideshow" data-settings='{
        "autoplay": {
          "delay": 5000
        },
        "slidesPerView": 1,
        "effect": "fade",
        "loop": true
      }'>
      <div class="swiper-wrapper">
        @foreach ($slides as $slide )
          
        <div class="swiper-slide">
          <div class="overflow-hidden position-relative h-100">
            <div class="bottom-0 slideshow-character position-absolute pos_right-center">
              <img loading="lazy" src="{{asset('uploads/slides')}}/{{ $slide->image }}" width="542" height="733"
                alt="Woman Fashion 1"
                class="w-auto h-auto slideshow-character__img animate animate_fade animate_btt animate_delay-9" />
              <div class="character_markup type2">
                <p
                  class="mb-0 text-uppercase font-sofia mark-grey-color animate animate_fade animate_btt animate_delay-10">
                  {{$slide->tagline}}</p>
              </div>
            </div>
            <div class="container slideshow-text position-absolute start-50 top-50 translate-middle">
              <h6 class="text_dash text-uppercase fs-base fw-medium animate animate_fade animate_btt animate_delay-3">
                New Arrivals</h6>
              <h2 class="mb-0 h1 fw-normal animate animate_fade animate_btt animate_delay-5">{{$slide->title}}</h2>
              <h2 class="h1 fw-bold animate animate_fade animate_btt animate_delay-5">{{$slide->subtitle}}</h2>
              <a href="{{$slide->link}}"
                class="btn-link btn-link_lg default-underline fw-medium animate animate_fade animate_btt animate_delay-7">Shop
                Now</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <div class="container">
        <div
          class="bottom-0 mb-5 slideshow-pagination slideshow-number-pagination d-flex align-items-center position-absolute">
        </div>
      </div>
    </section>
    <div class="container bg-white mw-1620 border-radius-10">
      <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>
      <section class="container category-carousel">
        <h2 class="mb-3 text-center section-title pb-xl-2 mb-xl-4">You Might Like</h2>

        <div class="position-relative">
          <div class="swiper-container js-swiper-slider" data-settings='{
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": 8,
              "slidesPerGroup": 1,
              "effect": "none",
              "loop": true,
              "navigation": {
                "nextEl": ".products-carousel__next-1",
                "prevEl": ".products-carousel__prev-1"
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "slidesPerGroup": 2,
                  "spaceBetween": 15
                },
                "768": {
                  "slidesPerView": 4,
                  "slidesPerGroup": 4,
                  "spaceBetween": 30
                },
                "992": {
                  "slidesPerView": 6,
                  "slidesPerGroup": 1,
                  "spaceBetween": 45,
                  "pagination": false
                },
                "1200": {
                  "slidesPerView": 8,
                  "slidesPerGroup": 1,
                  "spaceBetween": 60,
                  "pagination": false
                }
              }
            }'>
            <div class="swiper-wrapper">
              @foreach ($categories as  $category)
              <div class="swiper-slide">
                <img loading="lazy" class="h-auto mb-3 w-100" src="{{asset('uploads/categories')}}/{{ $category->image }}" alt="{{ $category->name}}" width="124"
                  height="124" />
                <div class="text-center">
                  <a href="{{route('shop.index',['categories'=>$category->id])}}" class="menu-link fw-medium">{{ $category->name }}</a>
                </div>
              </div>
              @endforeach
            </div><!-- /.swiper-wrapper -->
          </div><!-- /.swiper-container js-swiper-slider -->

          <div
            class="products-carousel__prev products-carousel__prev-1 position-absolute top-50 d-flex align-items-center justify-content-center">
            <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_prev_md" />
            </svg>
          </div><!-- /.products-carousel__prev -->
          <div
            class="products-carousel__next products-carousel__next-1 position-absolute top-50 d-flex align-items-center justify-content-center">
            <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
              <use href="#icon_next_md" />
            </svg>
          </div><!-- /.products-carousel__next -->
        </div><!-- /.position-relative -->
      </section>

      <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>

      <section class="container hot-deals">
        <h2 class="mb-3 text-center section-title pb-xl-3 mb-xl-4">Hot Deals</h2>
        <div class="row">
          <div
            class="py-4 col-md-6 col-lg-4 col-xl-20per d-flex align-items-center flex-column justify-content-center align-items-md-start">
            <h2>Summer Sale</h2>
            <h2 class="fw-bold">Up to 60% Off</h2>

            <div class="mb-3 text-center position-relative d-flex align-items-center pt-xxl-4 js-countdown"
              data-date="18-3-2024" data-time="06:50">
              <div class="day countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Days</span>
              </div>

              <div class="hour countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Hours</span>
              </div>

              <div class="min countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Mins</span>
              </div>

              <div class="sec countdown-unit">
                <span class="countdown-num d-block"></span>
                <span class="countdown-word text-uppercase text-secondary">Sec</span>
              </div>
            </div>

            <a href="#" class="mt-3 btn-link default-underline text-uppercase fw-medium">View All</a>
          </div>
          <div class="col-md-6 col-lg-8 col-xl-80per">
            <div class="position-relative">
              <div class="swiper-container js-swiper-slider" data-settings='{
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": 4,
                  "slidesPerGroup": 4,
                  "effect": "none",
                  "loop": false,
                  "breakpoints": {
                    "320": {
                      "slidesPerView": 2,
                      "slidesPerGroup": 2,
                      "spaceBetween": 14
                    },
                    "768": {
                      "slidesPerView": 2,
                      "slidesPerGroup": 3,
                      "spaceBetween": 24
                    },
                    "992": {
                      "slidesPerView": 3,
                      "slidesPerGroup": 1,
                      "spaceBetween": 30,
                      "pagination": false
                    },
                    "1200": {
                      "slidesPerView": 4,
                      "slidesPerGroup": 1,
                      "spaceBetween": 30,
                      "pagination": false
                    }
                  }
                }'>
                <div class="swiper-wrapper">
                  @foreach ($sproducts as  $sproduct)
                  <div class="swiper-slide product-card product-card_style3">
                    <div class="pc__img-wrapper">
                      <a href="{{route('shop.product.details',['product_slug'=>$sproduct->slug])}}">
                        <img loading="lazy" src="{{asset('uploads/products')}}/{{ $sproduct->image }}" alt="{{ $sproduct->name}}" width="258" height="313" class="pc__img">
                      </a>
                    </div>

                    <div class="pc__info position-relative">{{ $sproduct->name }}</a></h6>
                      <div class="product-card__price d-flex">
                        <span class="money price text-secondary">
                          @if ($sproduct->sale_price)
                            <s>{{$sproduct->regular_price}}TND</s> {{$sproduct->sale_price}}TND
                          @else
                              {{$sproduct->regular_price}}TND
                          @endif
                        </span>
                      </div>

                   
                    </div>
                  </div>
                  @endforeach
                </div><!-- /.swiper-wrapper -->
              </div><!-- /.swiper-container js-swiper-slider -->
            </div><!-- /.position-relative -->
          </div>
        </div>
      </section>

      <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>

      <section class="container category-banner">
        <div class="row">
          <div class="col-md-6">
            <div class="mb-5 category-banner__item border-radius-10">
              <img loading="lazy" class="h-auto" src="{{ asset('assets/images/home/demo3/category_9.jpg') }}" width="690" height="665"
                alt="" />
              
              <div class="category-banner__item-content">
                <h3 class="mb-0">Jeans</h3>
                <a href="{{route('shop.index')}}" class="btn-link default-underline text-uppercase fw-medium">Shop Now</a>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="mb-5 category-banner__item border-radius-10">
              <img loading="lazy" class="h-auto" src="{{ asset('assets/images/home/demo3/category_10.jpg') }}" width="690" height="200"
                alt="" />
              
              <div class="category-banner__item-content">
                <h3 class="mb-0">Sportswear</h3>
                <a href="{{route('shop.index')}}" class="btn-link default-underline text-uppercase fw-medium">Shop Now</a>
              </div>
            </div>
          </div>
        </div>
      </section>

      <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>

      <section class="container products-grid">
        <h2 class="mb-3 text-center section-title pb-xl-3 mb-xl-4">Featured Products</h2>

        <div class="row">
          @foreach ($fproducts as  $fproduct)
          <div class="col-6 col-md-4 col-lg-3">
            <div class="mb-3 product-card product-card_style3 mb-md-4 mb-xxl-5">
              <div class="pc__img-wrapper">
                <a href="{{route('shop.product.details',['product_slug'=>$fproduct->slug])}}">
                  <img loading="lazy" src="{{asset('uploads/products')}}/{{ $fproduct->image }}" alt="{{ $fproduct->name}}" width="330" height="400"
                     class="pc__img">
                </a>
              </div>

              <div class="pc__info position-relative">
                <h6 class="pc__title"><a href="{{route('shop.product.details',['product_slug'=>$fproduct->slug])}}">
                  {{ $fproduct->name }}</a></h6>
                <div class="product-card__price d-flex align-items-center">
                  <span class="money price text-secondary">
                    @if ($fproduct->sale_price)
                       <s>{{$fproduct->regular_price}}TND</s> {{$fproduct->sale_price}}TND
                    @else
                        {{$fproduct->regular_price}}TND
                    @endif
                  </span>
                </div>

                <div
                  class="bottom-0 anim_appear-bottom position-absolute start-0 d-none d-sm-flex align-items-center bg-body">
                  <button class="btn-link btn-link_lg me-4 text-uppercase fw-medium js-add-cart js-open-aside"
                    data-aside="cartDrawer" title="Add To Cart">Add To Cart</button>
                  <button class="btn-link btn-link_lg me-4 text-uppercase fw-medium js-quick-view"
                    data-bs-toggle="modal" data-bs-target="#quickView" title="Quick view">
                    <span class="d-none d-xxl-block">Quick View</span>
                    <span class="d-block d-xxl-none"><svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <use href="#icon_view" />
                      </svg></span>
                  </button>
                  <button class="bg-transparent border-0 pc__btn-wl js-add-wishlist" title="Add To Wishlist">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <use href="#icon_heart" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div><!-- /.row -->

       
    <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>





    @if(isset($recommended_products) && $recommended_products->isNotEmpty())
    <section class="container hot-deals">
      <h2 class="mb-3 text-center section-title pb-xl-3 mb-xl-4">✨ Recommended Products for You ✨</h2>
      <div class="row">
        <div
          class="py-4 col-md-6 col-lg-4 col-xl-20per d-flex align-items-center flex-column justify-content-center align-items-md-start">
          <h2>Just for You</h2>
          <h2 class="fw-bold">Handpicked Items</h2>
          <p class="text-muted">Based on your preferences and purchases</p>
    
          <a href="{{ route('shop.index') }}" class="mt-3 btn-link default-underline text-uppercase fw-medium">Explore All</a>
        </div>
    
        <div class="col-md-6 col-lg-8 col-xl-80per">
          <div class="position-relative">
            <div class="swiper-container js-swiper-slider" data-settings='{
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "loop": false,
                "breakpoints": {
                  "320": {
                    "slidesPerView": 2,
                    "slidesPerGroup": 2,
                    "spaceBetween": 14
                  },
                  "768": {
                    "slidesPerView": 2,
                    "slidesPerGroup": 3,
                    "spaceBetween": 24
                  },
                  "992": {
                    "slidesPerView": 3,
                    "slidesPerGroup": 1,
                    "spaceBetween": 30
                  },
                  "1200": {
                    "slidesPerView": 4,
                    "slidesPerGroup": 1,
                    "spaceBetween": 30
                  }
                }
              }'>
              <div class="swiper-wrapper">
                @foreach ($recommended_products as $orderItem)
                  @php $product = $orderItem->product; @endphp
                  @if($product)
                  <div class="swiper-slide product-card product-card_style3">
                    <div class="pc__img-wrapper">
                      <a href="{{ route('shop.product.details', ['product_slug' => $product->slug]) }}">
                        <img loading="lazy" src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}" width="258" height="313" class="pc__img">
                      </a>
                    </div>
    
                    <div class="pc__info position-relative">
                      <h6 class="mb-2 pc__title">
                        <a href="{{ route('shop.product.details', ['product_slug' => $product->slug]) }}">{{ $product->name }}</a>
                      </h6>
                      <div class="product-card__price d-flex">
                        <span class="money price text-secondary">
                          @if ($product->sale_price)
                            <s>{{ $product->regular_price }} TND</s> {{ $product->sale_price }} TND
                          @else
                            {{ $product->regular_price }} TND
                          @endif
                        </span>
                      </div>
                    </div>
                  </div>
                  @endif
                @endforeach
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif
    




















    <div class="mt-2 text-center">
      <a class="btn-link btn-link_lg default-underline text-uppercase fw-medium" href="#">Load More</a>
    </div>
  </section>
</div>

    

  <div class="pt-1 pb-4 mb-3 mb-xl-5"></div>

  </main>

  
@endsection
