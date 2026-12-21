@extends('layouts.app')
@section('content')
<style>
  .filled-heart{
    color:orange;
  }
  .product-option-title { margin-bottom: .85rem; font-size: 1rem; font-weight: 700; text-transform: uppercase; }
  .product-color-options, .product-size-options { display: flex; flex-wrap: wrap; gap: .9rem; }
  .product-color-option, .product-size-option { cursor: pointer; }
  .product-color-option input, .product-size-option input { position: absolute; opacity: 0; pointer-events: none; }
  .product-color-swatch { display: inline-block; width: 1.3rem; height: 1.3rem; border: 2px solid #fff; border-radius: 50%; box-shadow: 0 0 0 1px #cbd5e1; vertical-align: middle; }
  .product-color-option input:checked + .product-color-swatch { box-shadow: 0 0 0 2px #102a43; }
  .product-color-name { margin-left: .38rem; font-size: .82rem; vertical-align: middle; }
  .product-size-option span { display: grid; place-items: center; min-width: 3.2rem; height: 2.1rem; padding: 0 .6rem; border: 1px solid #d9dde3; font-size: .85rem; font-style: italic; transition: .2s ease; }
  .product-size-option input:checked + span { border-color: #102a43; background: #102a43; color: #fff; }
</style>
@php
    use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
<main class="pt-90">
    <div class="mb-md-1 pb-md-3"></div>
    <section class="container product-single">
      <div class="row">
        <div class="col-lg-7">
          <div class="product-single__media" data-media-type="vertical-thumbnail">
            <div class="product-single__image">
              <div class="swiper-container">
                <div class="swiper-wrapper">
                    
                  <div class="swiper-slide product-single__image-item">
                    <img loading="lazy" class="h-auto" src="{{asset('uploads/products')}}/{{$product->image}}" alt="{{ $product->name}}" width="674"
                      height="674"  />
                    <a data-fancybox="gallery" href="{{asset('uploads/products')}}/{{$product->image}}" data-bs-toggle="tooltip"
                      data-bs-placement="left" title="Zoom">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <use href="#icon_zoom" />
                      </svg>
                    </a>
                  </div>
                  @foreach (explode(',',$product->images) as $gimp)

                        <div class="swiper-slide product-single__image-item">
                        <img loading="lazy" class="h-auto" src="{{asset('uploads/products')}}/{{$gimp}}" width="674"
                        height="674" alt="" />
                        <a data-fancybox="gallery" href="{{asset('uploads/products')}}/{{$gimp}}" data-bs-toggle="tooltip"
                        data-bs-placement="left" title="Zoom">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <use href="#icon_zoom" />
                        </svg>
                        </a>
                    </div>
                                        
                  @endforeach
                </div>
                <div class="swiper-button-prev"><svg width="7" height="11" viewBox="0 0 7 11"
                    xmlns="http://www.w3.org/2000/svg">
                    <use href="#icon_prev_sm" />
                  </svg></div>
                <div class="swiper-button-next"><svg width="7" height="11" viewBox="0 0 7 11"
                    xmlns="http://www.w3.org/2000/svg">
                    <use href="#icon_next_sm" />
                  </svg></div>
              </div>
            </div>
            <div class="product-single__thumbnail">
              <div class="swiper-container">
                <div class="swiper-wrapper">
                  <div class="swiper-slide product-single__image-item"><img loading="lazy" class="h-auto" src="{{asset('uploads/products/thumbnails')}}/{{$product->image}}" width="104" height="104" alt="" /></div>
                    @foreach (explode(',',$product->images) as $gimp)
                        <div class="swiper-slide product-single__image-item"><img loading="lazy" class="h-auto" src="{{asset('uploads/products')}}/{{$gimp}}" width="104" height="104" alt="" /></div>
                    @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="mb-4 d-flex justify-content-between pb-md-2">
            <div class="mb-0 breadcrumb d-none d-md-block flex-grow-1">
              <a href="#" class="menu-link menu-link_us-s text-uppercase fw-medium">Home</a>
              <span class="breadcrumb-separator menu-link fw-medium ps-1 pe-1">/</span>
              <a href="#" class="menu-link menu-link_us-s text-uppercase fw-medium">The Shop</a>
            </div><!-- /.breadcrumb -->

            <div
              class="product-single__prev-next d-flex align-items-center justify-content-between justify-content-md-end flex-grow-1">
              <a href="#" class="text-uppercase fw-medium"><svg width="10" height="10" viewBox="0 0 25 25"
                  xmlns="http://www.w3.org/2000/svg">
                  <use href="#icon_prev_md" />
                </svg><span class="menu-link menu-link_us-s">Prev</span></a>
              <a href="#" class="text-uppercase fw-medium"><span class="menu-link menu-link_us-s">Next</span><svg
                  width="10" height="10" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
                  <use href="#icon_next_md" />
                </svg></a>
            </div><!-- /.shop-acs -->
          </div>
          <h1 class="product-single__name">{{$product->name}}</h1>
          <div class="product-single__rating">
            <div class="reviews-group d-flex">
              <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_star" />
              </svg>
              <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_star" />
              </svg>
              <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_star" />
              </svg>
              <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_star" />
              </svg>
              <svg class="review-star" viewBox="0 0 9 9" xmlns="http://www.w3.org/2000/svg">
                <use href="#icon_star" />
              </svg>
            </div>
            <span class="reviews-note text-lowercase text-secondary ms-1">8k+ reviews</span>
          </div>
          <div class="product-single__price">
            <span class="current-price">
                 @if ($product->sale_price)
                <s>{{$product->regular_price}}TND</s> {{$product->sale_price}}TND
                @else
                    {{$product->regular_price}}TND
                @endif</span>
          </div>
          <div class="product-single__short-desc">
            <p>{{$product->short_description}}</p>
          </div>
          <form name="addtocart-form" method="post" action="{{route('cart.add')}}" >
            @csrf
            @php
              $availableSizes = array_filter(array_map('trim', explode(',', $product->sizes ?? '')));
              $availableColors = array_filter(array_map('trim', explode(',', $product->colors ?: $product->color ?: '')));
              $colorHex = ['Black' => '#1f2937', 'White' => '#ffffff', 'Blue' => '#2563eb', 'Red' => '#dc2626', 'Green' => '#16a34a', 'Beige' => '#d6b98c', 'Yellow' => '#eab308'];
            @endphp
            @if($availableColors || $availableSizes)
              <div class="mb-4">
                @if($availableColors)
                  <div class="mb-4">
                    <div class="product-option-title">Color</div>
                    <div class="product-color-options">
                      @foreach($availableColors as $color)
                        <label class="product-color-option">
                          <input type="radio" name="color" value="{{ $color }}" required>
                          <span class="product-color-swatch" style="background-color: {{ $colorHex[$color] ?? '#94a3b8' }}"></span><span class="product-color-name">{{ $color }}</span>
                        </label>
                      @endforeach
                    </div>
                  </div>
                @endif
                @if($availableSizes)
                  <div>
                    <div class="product-option-title">Sizes</div>
                    <div class="product-size-options">
                      @foreach($availableSizes as $size)
                        <label class="product-size-option"><input type="radio" name="size" value="{{ $size }}" required><span>{{ $size }}</span></label>
                      @endforeach
                    </div>
                  </div>
                @endif
              </div>
            @endif
            <div class="product-single__addtocart">
              <div class="qty-control position-relative">
                <input type="number" name="quantity" value="1" min="1" class="text-center qty-control__number">
                <div class="qty-control__reduce">-</div>
                <div class="qty-control__increase">+</div>
              </div><!-- .qty-control -->
              <input type="hidden" name="id" value="{{$product->id}}" />
              <input type="hidden" name="name" value="{{$product->name}}" />
              <input type="hidden" name="price" value="{{$product->sale_price == '' ? $product->regular_price : $product->sale_price}}" />
              <button type="submit" class="btn btn-primary btn-addtocart" data-aside="cartDrawer">Add to Cart</button>
            </div>
          </form>


          
          <div class="flex-wrap gap-3 product-single__addtolinks d-flex align-items-center">
            {{-- Wishlist --}}
            @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count() > 0)
                <form method="post" action="{{ route('wishlist.item.remove', ['rowId' => Cart::instance('wishlist')->content()->where('id', $product->id)->first()->rowId]) }}"
                      id="frm-remove-item" class="p-0 m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-0 bg-transparent border-0 menu-link menu-link_us-s add-to-wishlist filled-heart d-flex align-items-center">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <use href="#icon_heart" />
                        </svg>
                        <span class="ms-1">Remove from Wishlist</span>
                    </button>
                </form>
            @else
                <form method="post" action="{{ route('wishlist.add') }}" id="wishlist-form" class="p-0 m-0">
                    @csrf
                    <input type="hidden" name="id" value="{{ $product->id }}">
                    <input type="hidden" name="name" value="{{ $product->name }}">
                    <input type="hidden" name="price" value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="p-0 bg-transparent border-0 menu-link menu-link_us-s add-to-wishlist d-flex align-items-center">
                        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <use href="#icon_heart" />
                        </svg>
                        <span class="ms-1">Add to Wishlist</span>
                    </button>
                </form>
            @endif
        
            {{-- Share --}}
            <share-button class="p-0 m-0 share-button">
                <button class="p-0 bg-transparent border-0 menu-link menu-link_us-s to-share d-flex align-items-center">
                    <svg width="16" height="19" viewBox="0 0 16 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <use href="#icon_sharing" />
                    </svg>
                    <span class="ms-1">Share</span>
                </button>
            </share-button>
      
        
              <details id="Details-share-template__main" class="m-1 xl:m-1.5" hidden="">
                <summary class="btn-solid m-1 xl:m-1.5 pt-3.5 pb-3 px-5">+</summary>
                <div id="Article-share-template__main"
                  class="absolute left-0 z-10 flex items-center w-full px-2 py-4 border-t share-button__fallback top-full bg-container shadow-theme">
                  <div class="mr-4 field grow">
                    <label class="sr-only field__label" for="url">Link</label>
                    <input type="text" class="w-full field__input" id="url"
                      value="https://uomo-crystal.myshopify.com/blogs/news/go-to-wellness-tips-for-mental-health"
                      placeholder="Link" onclick="this.select();" readonly="">
                  </div>
                  <button class="share-button__copy no-js-hidden">
                    <svg class="inline-block mr-1 icon icon-clipboard" width="11" height="13" fill="none"
                      xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" viewBox="0 0 11 13">
                      <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M2 1a1 1 0 011-1h7a1 1 0 011 1v9a1 1 0 01-1 1V1H2zM1 2a1 1 0 00-1 1v9a1 1 0 001 1h7a1 1 0 001-1V3a1 1 0 00-1-1H1zm0 10V3h7v9H1z"
                        fill="currentColor"></path>
                    </svg>
                    <span class="sr-only">Copy link</span>
                  </button>
                </div>
              </details>
            </share-button>
            <script src="js/details-disclosure.html" defer="defer"></script>
            <script src="js/share.html" defer="defer"></script>
          </div>
          <div class="product-single__meta-info">
            <div class="meta-item">
              <label>SKU:</label>
              <span>{{$product->SKU}}</span>
            </div>
            <div class="meta-item">
              <label>Categories:</label>
              <span>{{$product->category->name}}</span>
            </div>
            <div class="meta-item">
              <label>Tags:</label>
              <span>NA</span>
            </div>
          </div>
        </div>
      </div>
      <div class="product-single__details-tab">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="nav-link nav-link_underscore active" id="tab-description-tab" data-bs-toggle="tab"
              href="#tab-description" role="tab" aria-controls="tab-description" aria-selected="true">Description</a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link nav-link_underscore" id="tab-additional-info-tab" data-bs-toggle="tab"
              href="#tab-additional-info" role="tab" aria-controls="tab-additional-info"
              aria-selected="false">Additional Information</a>
          </li>
          
        </ul>
        <div class="tab-content">
          <div class="tab-pane fade show active" id="tab-description" role="tabpanel"
            aria-labelledby="tab-description-tab">
            <div class="product-single__description">
                
                {{$product->description}}
                
            </div>
          </div>
          <div class="tab-pane fade" id="tab-additional-info" role="tabpanel" aria-labelledby="tab-additional-info-tab">
            <div class="product-single__addtional-info">
              <div class="item">
                <label class="h6">Weight</label>
                <span>1.25 kg</span>
              </div>
              <div class="item">
                <label class="h6">Dimensions</label>
                <span>90 x 60 x 90 cm</span>
              </div>
              <div class="item">
                <label class="h6">Size</label>
                <span>{{ $product->sizes ?: 'Not required' }}</span>
              </div>
              <div class="item">
                <label class="h6">Color</label>
                <span>{{ $product->colors ?: $product->color ?: 'Not specified' }}</span>
              </div>
              <div class="item">
                <label class="h6">Storage</label>
                <span>Relaxed fit shirt-style dress with a rugged</span>
              </div>
            </div>
          </div>
       
        </div>
      </div>
    </section>
    <section class="container products-carousel">
      <h2 class="mb-4 h3 text-uppercase pb-xl-2 mb-xl-4">Related <strong>Products</strong></h2>

      <div id="related_products" class="position-relative">
        <div class="swiper-container js-swiper-slider" data-settings='{
            "autoplay": false,
            "slidesPerView": 4,
            "slidesPerGroup": 4,
            "effect": "none",
            "loop": true,
            "pagination": {
              "el": "#related_products .products-pagination",
              "type": "bullets",
              "clickable": true
            },
            "navigation": {
              "nextEl": "#related_products .products-carousel__next",
              "prevEl": "#related_products .products-carousel__prev"
            },
            "breakpoints": {
              "320": {
                "slidesPerView": 2,
                "slidesPerGroup": 2,
                "spaceBetween": 14
              },
              "768": {
                "slidesPerView": 3,
                "slidesPerGroup": 3,
                "spaceBetween": 24
              },
              "992": {
                "slidesPerView": 4,
                "slidesPerGroup": 4,
                "spaceBetween": 30
              }
            }
          }'>
          <div class="swiper-wrapper">
            @foreach ($rproducts as $rproduct )

            <div class="swiper-slide product-card">
              <div class="pc__img-wrapper">
                <a href="{{route('shop.product.details',['product_slug'=>$rproduct->slug])}}">
                  <img loading="lazy" src="{{asset('uploads/products')}}/{{$rproduct->image}}" width="330" height="400"
                    alt="{{$rproduct->name}}" class="pc__img">
                @foreach (explode(',',$rproduct->images) as $gimp)
                  <img loading="lazy" src="{{asset('uploads/products')}}/{{$gimp}}" width="330" height="400"
                    alt="{{$rproduct->name}}" class="pc__img pc__img-second">
                @endforeach
                </a>
                @if(Cart::instance('cart')->content()->where('id',$rproduct->id)->count()>0)
                <a href="{{route('cart.index')}}" class="mb-3 border-0 pc__atc anim_appear-bottom position-absolute text-uppercase fw-medium btn-warning">Go to Cart</a>
                @else
                <form name="addtocart-form" method="post" action="{{route('cart.add')}}" >
                    @csrf
                    <input type="hidden" name="id" value="{{$rproduct->id}}" />
                    <input type="hidden" name="quantity" value="1" />
                    <input type="hidden" name="name" value="{{$rproduct->name}}" />
                    <input type="hidden" name="price" value="{{$rproduct->sale_price == '' ? $rproduct->regular_price : $rproduct->sale_price}}" />
                    <button type="submit" class="border-0 pc__atc btn anim_appear-bottom position-absolute text-uppercase fw-medium"  data-aside="cartDrawer" title="Add To Cart">Add To Cart</button>
                </form>
                @endif
              </div>

              <div class="pc__info position-relative">
                <p class="pc__category">{{$rproduct->category->name}}</p>
                <h6 class="pc__title"><a href="{{route('shop.product.details',['product_slug'=>$rproduct->slug])}}">{{$rproduct->name}}</a></h6>
                <div class="product-card__price d-flex">
                  <span class="money price">
                    @if ($rproduct->sale_price)
                    <s>{{$rproduct->regular_price}}TND</s> {{$rproduct->sale_price}}TND
                    @else
                        {{$rproduct->regular_price}}TND
                    @endif</span>
                  </span>
                </div>

                <button class="top-0 bg-transparent border-0 pc__btn-wl position-absolute end-0 js-add-wishlist"
                  title="Add To Wishlist">
                  <svg width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <use href="#icon_heart" />
                  </svg>
                </button>
              </div>
            </div>
                            
            @endforeach

          </div><!-- /.swiper-wrapper -->
        </div><!-- /.swiper-container js-swiper-slider -->

        <div class="products-carousel__prev position-absolute top-50 d-flex align-items-center justify-content-center">
          <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
            <use href="#icon_prev_md" />
          </svg>
        </div><!-- /.products-carousel__prev -->
        <div class="products-carousel__next position-absolute top-50 d-flex align-items-center justify-content-center">
          <svg width="25" height="25" viewBox="0 0 25 25" xmlns="http://www.w3.org/2000/svg">
            <use href="#icon_next_md" />
          </svg>
        </div><!-- /.products-carousel__next -->

        <div class="mt-4 mb-5 products-pagination d-flex align-items-center justify-content-center"></div>
        <!-- /.products-pagination -->
      </div><!-- /.position-relative -->

    </section><!-- /.products-carousel container -->
  </main>


  
@endsection


