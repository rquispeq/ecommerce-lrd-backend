<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function getProducts(Request $request)
    {
        $products = Product::orderBy('created_at', 'desc')
            ->where('status', 1)
            ->limit(8);

        if (!empty($request->category)) {
            $arrayCategories = explode(',', $request->category);
            $products->whereIn('category_id', $arrayCategories);
        }

        if (!empty($request->brand)) {
            $arrayBrands = explode(',', $request->brand);
            $products->whereIn('brand_id', $arrayBrands);
        }


        $products = $products->get();


        return response()->json($products);
    }

    public function latestProducts()
    {
        $products = Product::orderBy('created_at', 'desc')
            ->where('status', 1)
            ->limit(8)
            ->get();

        return response()->json($products);
    }

    public function featuredProducts()
    {
        $products = Product::orderBy('created_at', 'desc')
            ->where('status', 1)
            ->where('is_featured', 'yes')
            ->limit(8)
            ->get();

        return response()->json($products);
    }

    public function getCategories()
    {
        $categories = Category::orderBy('name', 'asc')
            ->where('status', 1)
            ->get();

        return response()->json($categories);
    }

    public function getBrands()
    {
        $brands = Brand::orderBy('name', 'asc')
            ->where('status', 1)
            ->get();

        return response()->json($brands);
    }

    public function getProduct($id)
    {
        $product = Product::with('product_images', 'product_sizes.size')
            ->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }
}
