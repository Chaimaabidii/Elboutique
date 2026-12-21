@extends('layouts.app')
@section('content')
@php
    use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
<style>
  .text-success{
    color: #278c04 !important;
  }
  .text-danger{
    color: red !important;
  }

  .loyalty-discount {
  display: flex;
  align-items: center;
  font-size: 16px;
  margin-top: 10px;
}

.checkbox-text {
  margin-left: 10px;
}

input[type="checkbox"] {
  width: 20px;
  height: 20px;
  cursor: pointer;
}

input[type="checkbox"]:disabled {
  cursor: not-allowed;
}

input[type="checkbox"]:checked {
  background-color: #4CAF50;
}
.loyalty-discount {
    width: 370px; /* Defining width for the whole container */
    position: relative;
}

.points-input {
    width: 100%; /* Take up all the width inside the container */
    padding-right: 100px; /* Space for the button */
}

.apply-btn {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%); /* Center the button vertically */
    padding: 6px 12px;
    height: 38px; /* Set the button height equal to input */
    width: 90px; /* Control the width of the button */
    font-size: 14px;
}





  
</style>
<main class="pt-90">
    <div class="pb-4 mb-4"></div>
    <section class="container shop-checkout">
      <h2 class="page-title">Cart</h2>
        
      <div class="checkout-steps">
        <a href="javascript:void(0)" class="checkout-steps__item active">
          <span class="checkout-steps__item-number">01</span>
          <span class="checkout-steps__item-title">
            <span>Shopping Bag</span>
            <em>Manage Your Items List</em>
          </span>
        </a>
        <a href="javascript:void(0)" class="checkout-steps__item">
          <span class="checkout-steps__item-number">02</span>
          <span class="checkout-steps__item-title">
            <span>Shipping and Checkout</span>
            <em>Checkout Your Items List</em>
          </span>
        </a>
        <a href="javascript:void(0)" class="checkout-steps__item">
          <span class="checkout-steps__item-number">03</span>
          <span class="checkout-steps__item-title">
            <span>Confirmation</span>
            <em>Review And Submit Your Order</em>
          </span>
        </a>
      </div>
      <div class="shopping-cart">
        @if($items->count()>0)
        <div class="cart-table__wrapper">
          <table class="cart-table">
            <thead>
              <tr>
                <th>Product</th>
                <th></th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
                @foreach ($items as $item )
              <tr>
                <td>
                  <div class="shopping-cart__product-item">
                    <img loading="lazy" src="{{asset('uploads/products/thumbnails')}}/{{$item->model->image}}" width="120" height="120" alt="{{$item->name}}" />
                  </div>
                </td>
                <td>
                  <div class="shopping-cart__product-item__detail">
                    <h4>{{$item->name}}</h4>
                    <ul class="shopping-cart__product-item__options">
                      @foreach($item->options as $label => $value)
                        @if($value)
                          <li>{{ $label }}: {{ $value }}</li>
                        @endif
                      @endforeach
                    </ul>
                  </div>
                </td>
                <td>
                  <span class="shopping-cart__product-price">{{$item->price}}TND</span>
                </td>
                <td>
                  <div class="qty-control position-relative">
                    <input type="number" name="quantity" value="{{$item->qty}}" min="1" class="text-center qty-control__number">
                    <form method="POST" action="{{route('cart.qty.decrease',['rowId'=>$item->rowId])}}">
                        @csrf
                        @method('PUT')
                        <div class="qty-control__reduce">-</div>
                    </form>

                    
                    <form method="POST" action="{{route('cart.qty.increase',['rowId'=>$item->rowId])}}">
                    @csrf
                    @method('PUT')
                    <div class="qty-control__increase">+</div></form>
                  </div>
                </td>
                <td>
                  <span class="shopping-cart__subtotal">{{$item->subTotal()}} TND</span>
                </td>
                <td>
                <form method="POST" action="{{route('cart.item.remove',['rowId'=>$item->rowId])}}">
                    @csrf
                    @method('DELETE')
                    <a href="javascript:void(0)" class="remove-cart">
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="#767676" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.259435 8.85506L9.11449 0L10 0.885506L1.14494 9.74056L0.259435 8.85506Z" />
                        <path d="M0.885506 0.0889838L9.74057 8.94404L8.85506 9.82955L0 0.97449L0.885506 0.0889838Z" />
                        </svg>
                    </a>
                </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          
          <div class="cart-table-footer">
            
           
            @if(!Session::has('coupon')) 
            <form action="{{route('cart.coupon.apply')}}"  method="POST" class="position-relative bg-body">
              @csrf
              <input class="form-control" type="text" name="coupon_code" placeholder="Coupon Code" value="">
              <input class="top-0 px-4 btn-link fw-medium position-absolute end-0 h-100" type="submit" value="APPLY COUPON">
            </form>
            @else
            <form action="{{ route('cart.coupon.remove') }}" method="POST" class="position-relative bg-body">
              @csrf
              @method('DELETE')
              <input class="form-control" type="text" name="coupon_code" placeholder="Coupon Code" 
                     value="@if(Session::has('coupon') && isset(Session::get('coupon')['code'])) {{ Session::get('coupon')['code'] }} Applied! @endif">
              <input class="top-0 px-4 btn-link fw-medium position-absolute end-0 h-100" type="submit" value="REMOVE COUPON">
          </form>
          
            @endif
            
            <form action="{{route('cart.empty')}}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-light" type="submit">CLEAR CART</button>
            </form>

            
          </div>
          <div>
            @if(Session::has('success'))
              <p class="text-success"> {{ Session::get('success')}}</p>
            @elseif (Session::has('error'))
            <p class="text-danger"> {{ Session::get('error')}}</p>
            @endif
          </div>  



          
         <!-- Loyalty Points Section -->
@if(Auth::check() && Auth::user()->points >= 0)
<br>
<div class="mb-2 user-points-info top-3" >
    <strong>You have {{ Auth::user()->points }} loyalty points.</strong>
    @if(Auth::user()->points >= 100)
        <p>You can use your points to get a discount (100 points = 10 TND).</p>
    @else
        <p>You need at least 100 points to apply a discount.</p>
    @endif
</div>
@endif





@if(Auth::check() && Auth::user()->points >= 100)
    @php
        $pointsUsed = Session::get('points_applied', false);
    @endphp

    @if($pointsUsed)
        <!-- Points déjà appliqués -->
        <form action="{{ route('cart.remove_points') }}" method="POST" class="position-relative bg-body">
            @csrf
            @method('DELETE')
            <div class="loyalty-discount position-relative">
            <input class="form-control" type="text" name="points_to_use" value="{{ $pointsUsed }} points applied" readonly style="width: 370px;">
            <input class="top-0 px-4 btn-link fw-medium position-absolute end-0 h-100" type="submit" value="REMOVE DISCOUNT">
          </div>
        </form>
    @else
        <!-- Appliquer des points -->
        <form action="{{ route('cart.use_points') }}" method="POST" class="position-relative bg-body">
            @csrf
            <div class="loyalty-discount position-relative">
                <input type="number" name="points_to_use" min="100" max="{{ Auth::user()->points }}" value="0" class="form-control points-input" placeholder="Enter points to redeem" style="width: 370px;">
                <button type="submit" class="top-0 px-4 btn-link fw-medium position-absolute end-0 h-100">APPLY DISCOUNT</button>
            </div>
        </form>
    @endif
@endif


<div>
  @if(Session::has('succ'))
      <p class="text-success">{{ Session::get('succ') }}</p>
  @elseif(Session::has('err'))
      <p class="text-danger">{{ Session::get('err') }}</p>
  @endif
</div>
      
        </div>
        <div class="shopping-cart__totals-wrapper">
          <div class="sticky-content">
            <div class="shopping-cart__totals">
              <h3>Cart Totals</h3>

@if(Session::has('discounts'))
    <table class="cart-totals">
        <tbody>
            <tr>
                <th>Subtotal</th>
                <td>{{ Cart::instance('cart')->subTotal() }} TND</td>
            </tr>

            {{-- Coupon Discount --}}
            @if(Session::has('coupon') && isset(Session::get('coupon')['code']) && isset(Session::get('discounts')['discount']))
                <tr>
                    <th>Discount ({{ Session::get('coupon')['code'] }})</th>
                    <td>{{ Session::get('discounts')['discount'] }} TND</td>
                </tr>
            @endif

            {{-- Loyalty Points --}}
            @if(Session::has('discount_points'))
            <tr>
                <th>Loyalty Points Discount</th>
                <td>{{ Session::get('discount_points') }} TND</td>
            </tr>
            @endif

            <tr>
                <th>Subtotal After Discount</th>
                <td>{{ Session::get('discounts')['subtotal'] }} TND</td>
            </tr>
            <tr>
                <th>Shipping</th>
                <td>Free</td>
            </tr>
            <tr>
                <th>VAT</th>
                <td>{{ Session::get('discounts')['tax'] }} TND</td>
            </tr>
            <tr>
                <th>Total</th>
                <td>{{ Session::get('discounts')['total'] }} TND</td>
            </tr>
              </tbody>
          </table>
                  @else
                <table class="cart-totals">
                    <tbody>
                        <tr>
                            <th>Subtotal</th>
                            <td>{{ Cart::instance('cart')->subTotal() }} TND</td>
                        </tr>
                        <tr>
                            <th>Shipping</th>
                            <td>Free</td>
                        </tr>
                        <tr>
                            <th>VAT</th>
                            <td>{{ Cart::instance('cart')->tax() }} TND</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <td>{{ Cart::instance('cart')->total() }} TND</td>
                        </tr>
                    </tbody>
                </table>
            @endif

            
            </div>
            <div class="mobile_fixed-btn_wrapper">
              <div class="container button-wrapper">
                <a href="{{route('cart.checkout')}}" class="btn btn-primary btn-checkout">PROCEED TO CHECKOUT</a>
                
              </div>
              
            </div>
            
          </div>
        </div>
        
        @else
            <div class="row">
                <div class="pt-5 text-center col-md-12 bp-5">
                    <p>No items found in your cart </p>
                    <a href="{{route('shop.index')}}" class="btn btn-info">Shop Now</a>
                </div>
            </div>
        @endif
      </div>
      @if(Session::has('error_stock'))
          <p class="text-center text-danger">{{ Session::get('error_stock') }}</p>
      @endif
    </section>
  </main>

@endsection
@push('scripts')
    <script>
        $(function(){
            $(".qty-control__increase").on("click",function(){
                $(this).closest('form').submit();
            });    

            $(".qty-control__reduce").on("click",function(){
                $(this).closest('form').submit();
            });
            $(".remove-cart").on("click",function(){
                $(this).closest('form').submit();
            });

            
        })
    </script>
@endpush
