<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('sub_categories', 'products.subcategory_id', '=', 'sub_categories.id')
            ->join('child_categories', 'products.childcategory_id', '=', 'child_categories.id')
            ->join('brands', 'products.brand_id', '=', 'brands.id')
            ->select('products.*', 'categories.name as category_name', 'sub_categories.name as subcategory_name', 'child_categories.child_cat_name as childcategory_name', 'brands.brand as brand_name')
            ->get();
        return view('backend.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories      = DB::table('categories')->get();
        $subcategories   = DB::table('sub_categories')->get();
        $childcategories = DB::table('child_categories')->get();
        $brands          = DB::table('brands')->get();
        return view('backend.product.create', compact('categories', 'subcategories', 'childcategories', 'brands'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
{
    // Feature Image Upload with Prefix
    $featureImage = null;
    if ($request->hasFile('feature_image')) {
        $img = $request->file('feature_image');
        $filename = 'feature_' . Str::uuid() . '.' . $img->getClientOriginalExtension();  // <-- prefix added here
        $path = public_path('uploads/products/' . $filename);
        Image::make($img)->resize(800, 800)->save($path);
        $featureImage = 'uploads/products/' . $filename;
    }

    // Gallery Images Upload with Prefix
    $galleryImages = [];
    if ($request->hasFile('gallery_image')) {
        foreach ($request->file('gallery_image') as $image) {
            $filename = 'gallery_' . Str::uuid() . '.' . $image->getClientOriginalExtension();  // <-- prefix added here
            $path = public_path('uploads/products/' . $filename);
            Image::make($image)->resize(800, 800)->save($path);
            $galleryImages[] = 'uploads/products/' . $filename;
        }
    }

    // Insert into database
    DB::table('products')->insert([
        'name'              => $request->name,
        'slug'              => Str::slug($request->name),
        'quantity'          => $request->quantity,
        'short_description' => $request->short_description,
        'long_description'  => $request->long_description,
        'price'             => $request->price,
        'sale_price'        => $request->sale_price,
        'status'            => $request->status,
        'brand_id'          => $request->brand_id,
        'category_id'       => $request->category_id,
        'subcategory_id'    => $request->subcategory_id,
        'childcategory_id'  => $request->childcategory_id,
        'featured_image'    => $featureImage,
        'galleryimage'      => json_encode($galleryImages),
        'created_at'        => now(),
        'updated_at'        => now(),
    ]);

    return redirect()->route('product.index')->with('success', 'Product added successfully!');
}





    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $product         = DB::table('products')->where('id', $id)->first();
        $brands          = DB::table('brands')->get();
        $categories      = DB::table('categories')->get();
        $subcategories   = DB::table('sub_categories')->where('category_id', $product->category_id)->get();
        $childcategories = DB::table('child_categories')->where('subcategory_id', $product->subcategory_id)->get();

        return view('backend.product.edit', compact('product', 'brands', 'categories', 'subcategories', 'childcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Get old product
        $product = DB::table('products')->where('id', $id)->first();

        // Feature Image Update
        $featureImage = $product->featured_image;
        if ($request->hasFile('feature_image')) {

            if ($featureImage && file_exists(public_path($featureImage))) {
                unlink(public_path($featureImage));
            }

            $img      = $request->file('feature_image');
            $filename = Str::uuid() . '.' . $img->getClientOriginalExtension();
            $path     = public_path('uploads/products/' . $filename);
            Image::make($img)->resize(800, 800)->save($path);
            $featureImage = 'uploads/products/' . $filename;
        }

        // Gallery Image Update
        $galleryImages = json_decode($product->galleryimage, true) ?? [];
        if ($request->hasFile('gallery_image')) {
            foreach ($galleryImages as $oldImage) {
                if (file_exists(public_path($oldImage))) {
                    unlink(public_path($oldImage));
                }
            }

            $galleryImages = [];
            foreach ($request->file('gallery_image') as $image) {
                $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $path     = public_path('uploads/products/' . $filename);
                Image::make($image)->resize(800, 800)->save($path);
                $galleryImages[] = 'uploads/products/' . $filename;
            }
        }

        // Update DB
        DB::table('products')->where('id', $id)->update([
            'name'              => $request->name,
            'slug'              => Str::slug($request->name),
            'quantity'          => $request->quantity,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'price'             => $request->price,
            'sale_price'        => $request->sale_price,
            'status'            => $request->status,
            'brand_id'          => $request->brand_id,
            'category_id'       => $request->category_id,
            'subcategory_id'    => $request->subcategory_id,
            'childcategory_id'  => $request->childcategory_id,
            'featured_image'    => $featureImage,
            'galleryimage'      => json_encode($galleryImages),
            'updated_at'        => now(),
        ]);

        return redirect()->route('product.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if ($product->featured_image && File::exists(public_path($product->featured_image))) {
            File::delete(public_path($product->featured_image));
        }

        // if ($product->galleryimage && File::exists(public_path($product->galleryimage))) {
        //     File::delete(public_path( $product->galleryimage));
        // }

        // if ($product->galleryimage) {
        //     $galleryImages = explode(',', $product->galleryimage); // assuming it's stored like 'uploads/products/gallery/img1.jpg,uploads/products/gallery/img2.jpg'
        //     foreach ($galleryImages as $img) {
        //         $galleryPath = public_path(trim($img));
        //         if (File::exists($galleryPath)) {
        //             File::delete($galleryPath);
        //         }
        //     }
        // }

        if ($product->galleryimage) {
            foreach (json_decode($product->galleryimage) as $img) {
                if (file_exists(public_path($img))) {
                    unlink(public_path($img));
                }
            }
        }

        DB::table('products')->where('id', $id)->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully!');

    }

    public function getSubcategories($category_id)
    {
        $subcategories = DB::table('sub_categories')
            ->where('category_id', $category_id)
            ->select('id', 'name')
            ->get();

        return response()->json($subcategories);
    }

    public function getChildcategories($subcategory_id)
    {
        $childcategories = DB::table('child_categories')
            ->where('subcategory_id', $subcategory_id)
            ->select('id', 'child_cat_name')
            ->get();

        return response()->json($childcategories);
    }

}
