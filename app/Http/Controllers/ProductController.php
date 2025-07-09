<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{

    public function __construct()
    {
        $this->createProductFolder();
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'DESC')->get();

        return response()->json([
            'data' => $products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'price' => 'required|numeric',
            'category' => 'required|integer',
            'sku' => 'required|unique:products,sku',
            'is_featured' => 'required',
            'status' => 'required',
            // 'description' => 'required|numeric',
            'brand' => 'required|integer'
            // 'size_id' => 'required|integer',
            // 'image' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->messages()
            ], 400);
        }

        $product = new Product;
        $product->title = $request->title;
        $product->description = $request->description;
        $product->compare_price = $request->compare_price;
        $product->price = $request->price;
        $product->category_id = $request->category;
        $product->brand_id = $request->brand;
        $product->status = $request->status;
        $product->sku = $request->sku;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->is_featured = $request->is_featured;
        $product->barcode = $request->barcode;
        $product->save();

        if (!empty($request->gallery)) {
            foreach ($request->gallery as $key => $tempImageId) {
                $tempImage = TempImage::find($tempImageId);

                $extArray = explode('.', $tempImage->name);
                $extension = end($extArray);

                $imageName = $product->id . '-' . time() . '.' . $extension; // 2-123123.jpg

                $manager = new ImageManager(Driver::class);
                $img = $manager->read(public_path('uploads/temp/' . $tempImage->name));

                $img->scaleDown(1200);
                $img->save(public_path('uploads/products/large/' . $imageName));

                $img = $manager->read(public_path('uploads/temp/' . $tempImage->name));
                $img->coverDown(400,460);
                $img->save(public_path('uploads/products/small/' . $imageName));

                if($key == 0) {
                    $product->image = $imageName;
                }
            }
        }

        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'data' => $product
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'price' => 'required|numeric',
            'category' => 'required|integer',
            'sku' => 'required|unique:products,sku,' . $product->id . ',id',
            'is_featured' => 'required',
            'status' => 'required',
            // 'description' => 'required|numeric',
            // 'brand' => 'required|integer'
            // 'size_id' => 'required|integer',
            // 'image' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->messages()
            ], 400);
        }

        $product->title = $request->title;
        $product->description = $request->description;
        $product->compare_price = $request->compare_price;
        $product->price = $request->price;
        $product->category_id = $request->category;
        $product->brand_id = $request->brand;
        $product->status = $request->status;
        $product->sku = $request->sku;
        $product->qty = $request->qty;
        $product->short_description = $request->short_description;
        $product->is_featured = $request->is_featured;
        $product->barcode = $request->barcode;
        $product->save();

        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }

    private function createProductFolder(){
        if (!file_exists(public_path('uploads/products/large'))) {
            mkdir(public_path('uploads/products/large'), 0755, true);
        }
        if (!file_exists(public_path('uploads/products/small'))) {
            mkdir(public_path('uploads/products/small'), 0755, true);
        }
    }
}
