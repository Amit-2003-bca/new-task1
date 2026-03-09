<?php

namespace App\Http\Controllers\Admin\Ecommerce;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Response;

use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    // public function index()
    // {
    //     // Fetch all products
    //     $products = Product::all();
    //     return view('admin.ecommerce.products.index', compact('products'));
    // }

    function __construct()
    {
        $this->middleware('permission:products-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:products-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:products-delete', ['only' => ['destroy']]);
    }

     public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $query = Product::with('category')
        // ->orderBy('name', 'ASC')
        ->orderByRaw("REGEXP_REPLACE(product_name, '^[0-9 ]+', '') ASC")
        ->orderBy('created_at', 'DESC');

        // 🔍 Search by name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('product_name', 'like',$search . '%');
        }


        if ($request->has('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

         // Category filter
            if ($request->has('category_id') && !empty($request->category_id)) {
                $query->where('category_id', $request->category_id);
            }

        // Filter by category status (is_active)
            if ($request->has('category_status') && in_array($request->category_status, ['active', 'inactive'])) {
                $categoryStatus = $request->category_status == 'active' ? 1 : 0;
                $query->whereHas('category', function ($q) use ($categoryStatus) {
                    $q->where('is_active', $categoryStatus);
                });
            }    

        $products = $query->paginate($perPage)->appends($request->except('page'));
        //  $categories = Category::where('is_active', 1)->get();   
         $categories = Category::all(); 
        return view('admin.ecommerce.products.index', [
            'products' => $products,
            'selectedStatus' => $request->status,
             'selectedCategory' => $request->category_id,
              'categories' => $categories,
              'selectedCategoryStatus' => $request->category_status,
              'perPage' => $perPage,
              'search' => $request->search,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::all(); // Fetch categories from the database
        return view('admin.ecommerce.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in the database.
     */
    public function store(Request $request)
{
    // Validate the incoming request
    $userAuth = auth()->user();
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'product_name' => 'required|string|max:255',
        // 'slug' => 'required|string|unique:products,slug|max:255',
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        'shipment_time' => 'nullable|integer|min:1',
        //'sku_name' => 'required|string|max:255',
        'quantity' => 'nullable|integer|min:0',
        'price' => 'required|numeric',
        'sale_price' => 'nullable|numeric',
        'membership_price' => 'nullable|numeric',
        'shipping_cost' => 'nullable|numeric',
        'additional_tax' => 'nullable|numeric',
        'return_days' => 'nullable|integer|min:0',
        'product_detail' => 'nullable|string',
        'product_specification' => 'nullable|string',
        'tags' => 'nullable|string',
        'status' => 'required|in:active,inactive',
    ]);

    // Create the product 
    $product = new Product();
    $product->category_id = $request->category_id;
    $product->product_name = $request->product_name;
    $product->slug = Str::slug($request->slug); // Ensure slug is formatted
    $product->shipment_time = $request->shipment_time;
    // $product->sku_name = $request->sku_name;
    $product->quantity = $request->quantity;
    $product->price = $request->price;
    $product->sale_price = $request->sale_price;
    $product->membership_price = $request->membership_price;
    $product->shipping_cost = $request->shipping_cost ?? '00.00';
    $product->additional_tax = $request->additional_tax;
    $product->return_days = $request->return_days;
    $product->product_detail = $request->product_detail;
    $product->product_specification = $request->product_specification;
    $product->tags = $request->tags;
    $product->status = $request->status;
    $product->last_update = $userAuth->name;

    // Handle image upload
    if ($request->hasFile('images')) {
        $images = [];
        foreach ($request->file('images') as $image) {
            // Create a unique name for the image
            $imageName = time() . '-' . $image->getClientOriginalName();
            // Move the image to the public path 'ecommerce/products'
            $image->move(public_path('ecommerce/products'), $imageName);
            // Add the image name to the array
            $images[] = $imageName;
        }
        // Store the image names as an array in the database
        $product->images = $images;
    }

    $product->save(); // Save the product

    return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
}



    /**
     * Display the specified product.
     */
    public function show(Request $request, $id)
{
    // $product = Product::findOrFail($id);

    // Update status
    // $product->status = $request->status;
    // $product->save();

    // Return with appropriate success message
    // if ($request->status == '1') {
    //     return back()->with('success', 'Product Activated');
    // } else {
    //     return back()->with('error', 'Product Deactivated');
    // }

    $product = Product::findOrFail($id);
        $categories = Category::all(); // Fetch categories from the database
        return view('admin.ecommerce.products.show', compact('product','categories'));
}


    /**
     * Show the form for editing the specified product.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all(); // Fetch categories from the database
        return view('admin.ecommerce.products.edit', compact('product','categories'));
    }

    /**
     * Update the specified product in the database.
     */
    public function update(Request $request, $id)
{
    // Validate the incoming request 
    $userAuth = auth()->user();    
    $request->validate([
        'category_id' => 'nullable|exists:categories,id',
        'product_name' => 'required|string|max:255',
        // 'slug' => 'required|string|max:255|unique:products,slug,' . $id,
        'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        'shipment_time' => 'nullable|integer|min:1',
        //'sku_name' => 'required|string|max:255',
        'quantity' => 'nullable|integer|min:0',
        'price' => 'required|numeric', 
        'membership_price' => 'nullable|numeric',
        'shipping_cost' => 'nullable|numeric',
        'sale_price' => 'nullable|numeric',
        'additional_tax' => 'nullable|numeric',
        'return_days' => 'nullable|integer|min:0',
        'product_detail' => 'nullable|string',
        'product_specification' => 'nullable|string',
        'tags' => 'nullable|string',
        'status' => 'nullable|in:active,inactive',
    ]);

    // Find the product by ID
    $product = Product::findOrFail($id);
    $product->category_id = $request->category_id;
    $product->product_name = $request->product_name;
    $product->slug = Str::slug($request->slug); // Ensure slug is formatted
    $product->shipment_time = $request->shipment_time;
    // $product->sku_name = $request->sku_name;
    $product->quantity = $request->quantity;
    $product->price = $request->price;
    $product->sale_price = $request->sale_price;
    $product->membership_price = $request->membership_price;
    $product->shipping_cost = $request->shipping_cost;
    $product->additional_tax = $request->additional_tax;
    $product->return_days = $request->return_days;
    $product->product_detail = $request->product_detail;
    $product->product_specification = $request->product_specification;
    $product->tags = $request->tags;
    $product->status = $request->status;
     $product->last_update = $userAuth->name;
    $imagesArr = $request->img;

    // Handle image upload 
    if ($request->hasFile('images')) {
        // Retrieve existing images
        $existingImages = $product->images ?? [];

        // Upload new images and merge with existing ones
        foreach ($request->file('images') as $image) {
            // Create a unique name for the image
            $imageName = time() . '-' . $image->getClientOriginalName();
            // Move the image to the public path 'ecommerce/products'
            $image->move(public_path('ecommerce/products'), $imageName);
            // Add the image name to the existing array
            $existingImages[] = $imagesArr[] = $imageName;
        }
        // Update the product's images with the newly uploaded and existing ones
        $product->images = $existingImages;
    }
    $product->images = $imagesArr;
   
    $product->save(); // Save the updated product
     $page = $request->get('page', 1);
    $perPage = $request->input('per_page', 10);
    return redirect()->route('admin.products.index', [
    'page'            => $page,
    'per_page'        => $perPage,
    'search'          => $request->input('search'),
    'category_id'     => $request->input('category_id'),
    'status'          => $request->input('status'),
    'category_status' => $request->input('category_status'),
])->with('success', 'Product updated successfully.');
}




    /**
     * Remove the specified product from the database.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete the images from the storage
        $images = $product->images;
        if ($images) {
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);  // Delete each image file
            }
        }

        // Delete the product
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }

    public function export(Request $request)
{
    $query = Product::with('category')->orderByDesc('created_at');

    // Apply filters
    if ($request->has('status') && in_array($request->status, ['active', 'inactive'])) {
        $query->where('status', $request->status);
    }

    if ($request->has('category_id') && !empty($request->category_id)) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->has('category_status') && in_array($request->category_status, ['active', 'inactive'])) {
        $categoryStatus = $request->category_status == 'active' ? 1 : 0;
        $query->whereHas('category', function ($q) use ($categoryStatus) {
            $q->where('is_active', $categoryStatus);
        });
    }

    $products = $query->get();

    $csvHeader = [
            'Store Category','Product Status','Category View Mode', 'Item Name', 'Available Stock', 'Description', 'Image Name', 'Regular Price','Member Price','First Unit Shipping / Handling','Additional Unit Shipping / Handling','Last Updated','Sort Order'
        ];

    $rows = [];
    foreach ($products as $product) {
        $imageNames = '';

        if (is_array($product->images)) {
            $imageNames = implode(', ', $product->images);
        } elseif (is_object($product->images) && method_exists($product->images, 'pluck')) {
            $imageNames = $product->images->pluck('filename')->implode(', ');
        } elseif (is_string($product->images)) {
            $imageNames = $product->images;
        }

        $rows[] = [
            $product->category->name ?? 'N/A',
            $product->status,
            $product->category ? ($product->category->is_active ? 'Active' : 'Inactive') : 'N/A',
            $product->product_name,
            $product->quantity,
            $product->product_detail,
            $imageNames,
            $product->price,
            $product->membership_price,
            $product->shipping_cost,
            $product->shipping_cost,
            $product->updated_at->format('m-d-Y H:i'),
        ];
    }

    $filename = 'products_' . now()->format('Ymd_His') . '.csv';

    $handle = fopen('php://temp', 'r+');
    fputcsv($handle, $csvHeader);

    foreach ($rows as $row) {
        fputcsv($handle, $row);
    }

    rewind($handle);
    $csvContent = stream_get_contents($handle);
    fclose($handle);

    return Response::make($csvContent, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename={$filename}",
    ]);
}

    public function export_old(Request $request)
    {
        // dd($request->status);
        $query = Product::with('category')->orderByDesc('created_at');

         // Apply filters
    if ($request->has('status') && in_array($request->status, ['active', 'inactive'])) {
        $query->where('status', $request->status);
    }

    if ($request->has('category_id') && !empty($request->category_id)) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->has('category_status') && in_array($request->category_status, ['active', 'inactive'])) {
        $categoryStatus = $request->category_status == 'active' ? 1 : 0;
        $query->whereHas('category', function ($q) use ($categoryStatus) {
            $q->where('is_active', $categoryStatus);
        });
    }

    $products = $query->get();

        // Create CSV headers
        $csvHeader = [
            'Store Category','Product Status','Category View Mode', 'Item Name', 'Available Stock', 'Description', 'Image Name', 'Regular Price','Member Price','First Unit Shipping / Handling','Additional Unit Shipping / Handling','Last Updated','Sort Order'
        ];

        $rows = [];
        foreach ($products as $product) {
             $imageNames = '';

            if (is_array($product->images)) {
                $imageNames = implode(', ', $product->images);
            } elseif (is_object($product->images) && method_exists($product->images, 'pluck')) {
                $imageNames = $product->images->pluck('filename')->implode(', ');
            } elseif (is_string($product->images)) {
                $imageNames = $product->images;
            }
            
            $rows[] = [
                
                $product->category->name ?? 'N/A',
                $product->status,
                $product->category 
                ? ($product->category->is_active ? 'Active' : 'Inactive') 
                : 'N/A',
                $product->product_name,
                $product->quantity,
                $product->product_detail,
                $imageNames,
                $product->price,
                $product->membership_price,
                $product->shipping_cost,
                $product->shipping_cost,
                $product->updated_at->format('m-d-Y H:i'),
            ];
        }   

        // Create CSV content
        $filename = 'products_' . now()->format('Ymd_His') . '.csv';

        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $csvHeader);

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ]);
    }

    public function ajaxProducts(Request $request)
{
    $search = $request->input('q');
    $products = Product::query()
        ->when($search, fn($q) =>
            $q->where('product_name', 'like', "%{$search}%")
        )
        ->select('id', 'product_name as text')
        // ->limit(20)
        ->get();

        $products = Product::select("id", "product_name")
        ->where(function ($query) use ($search) {
            $query->where('product_name', 'like', "%$search%");
                //   ->orWhere('description', 'like', "%$search%")
                //   ->orWhere('price', 'like', "%$search%"); // Add any other field you want to search
        })
        ->paginate(20); 

        $formattedProducts = [];
        foreach ($products as $product) {
            $formattedProducts[] = [
                "id" => $product->id,
                "text" => "{$product->product_name}"
            ];
        }

    return response()->json($formattedProducts);
}

public function getProductDetails(Request $request ,$id)
{
    // Fetch the product based on its ID
    $product = Product::select('membership_price','price', 'quantity') // Select required fields
        ->where('id', $id)
        ->first();
    $user = null;
    // dd($request->user_id);
    if ($request->has('user_id') && $request->user_id) {
            $user = \App\Models\User::find($request->user_id);
        }
    $price = $product->getPriceForUser($user);    
    if ($price) {
        // If product is found, return price and quantity
        return response()->json([
            'price' => $price,
            'quantity' => $product->quantity
        ]);
    } else {
        // If product not found, return error
        return response()->json([
            'error' => 'Product not found.'
        ], 404);
    }
}

}
