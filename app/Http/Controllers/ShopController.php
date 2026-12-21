<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;

class ShopController extends Controller
{
    //
    public function index(Request $request)
    {
        $size= $request->query('size') ? $request->query('size') :12;
        $o_column="";
        $o_order="";
        $order= $request->query('order') ? $request->query('order') :-1;
        $f_brands= $request->query('brands');
        $f_categories= $request->query('categories');
        $f_colors = $request->query('colors', '');
        $selectedColors = array_filter(array_map('trim', explode(',', $f_colors)));
        $f_sizes = $request->query('sizes', '');
        $selectedSizes = array_filter(array_map('trim', explode(',', $f_sizes)));
        $min_price= $request->query('min') ? $request->query('min') :50;
        $max_price= $request->query('max') ? $request->query('max') :1000;
        switch($order){
            case 1:
                $o_column="created_at";
                $o_order="DESC";
                break;
            case 2:
                $o_column="created_at";
                $o_order="ASC";
                break;
            case 3:
                $o_column="sale_price";
                $o_order="ASC";
                break;
            case 4:
                $o_column="sale_price";
                $o_order="DESC";
                break;
            default:
                $o_column="id";
                $o_order="DESC";
        }
        $brands = Brand::orderBy('name','ASC')->get();
        $categories = Category::orderBy('name','ASC')->get();
        $colors = Product::query()
            ->whereNotNull('colors')
            ->where('colors', '<>', '')
            ->pluck('colors')
            ->flatMap(fn ($productColors) => explode(',', $productColors))
            ->map(fn ($color) => trim($color))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $sizes = Product::query()
            ->whereNotNull('sizes')
            ->where('sizes', '<>', '')
            ->pluck('sizes')
            ->flatMap(fn ($productSizes) => explode(',', $productSizes))
            ->map(fn ($productSize) => trim($productSize))
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $products = Product::where(function($query)use($f_brands){
            $query->whereIn('brand_id',explode(',',$f_brands))->orWhereRaw("'".$f_brands."'=''");
        })
        ->where(function($query)use($f_categories){
             $query->whereIn('category_id',explode(',',$f_categories))->orWhereRaw("'".$f_categories."'=''");
        })
        ->when($selectedColors, function ($query) use ($selectedColors) {
            $query->where(function ($colorQuery) use ($selectedColors) {
                foreach ($selectedColors as $color) {
                    $colorQuery->orWhereRaw('FIND_IN_SET(?, colors)', [$color]);
                }
            });
        })
        ->when($selectedSizes, function ($query) use ($selectedSizes) {
            $query->where(function ($sizeQuery) use ($selectedSizes) {
                foreach ($selectedSizes as $productSize) {
                    $sizeQuery->orWhereRaw('FIND_IN_SET(?, sizes)', [$productSize]);
                }
            });
        })
        ->where(function($query)use($min_price,$max_price){
            $query->whereBetween('regular_price',[$min_price,$max_price])
            ->orWhereBetween('regular_price',[$min_price,$max_price]);
       })
                        ->orderBy($o_column,$o_order)->paginate($size);
        return view('shop', compact('products','size','order','brands','f_brands','categories','f_categories','colors','f_colors','sizes','f_sizes','min_price','max_price'));

    }
    public function product_details($product_slug)
    {
        $product = Product::where('slug',$product_slug)->first();
        $rproducts = Product::where('slug','<>',$product_slug)->get()->take(8);
        return view('details',compact('product','rproducts'));

    }
}
