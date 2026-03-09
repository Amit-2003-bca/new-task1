<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\Address;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Transactions;
use Auth;
use Session;
use Carbon\Carbon;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Mail\OrderConfirmationMail;
use App\Mail\EventTicketPurchased;
use Illuminate\Support\Facades\Mail;
use App\Models\Donation;
use App\Models\Admin\Event;
use App\Models\Admin\EventOrder;
use App\Models\Business;


class EcommerceApiController extends Controller
{
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.url');  // Fetch APP_URL from .env
    }

    /**
     * Get all products of the first category with pagination.
     */
     public function getAllProducts(Request $request)
    {
        $limit = $request->input('limit', 20);
        $offset = $request->input('offset', 0);
        $all = $request->input('all', 0);
         // Get all categories
         $categories = Category::all(['id', 'name','slug']);
        $firstCategoryId = 1;  // Assuming the first category ID is always 1

        if($all){
            $products = Product::limit($limit)
                ->offset($offset)
                ->get(['id','product_name','slug', 'rating_count', 'rating_number', 'price', 'sale_price', 'images','product_detail','product_specification','updated_at','shipping_cost','membership_price','status']);
        }else{
            $products = Product::where('category_id', $firstCategoryId)
               
                ->limit($limit)
                ->offset($offset)
                ->get(['id','product_name','slug', 'rating_count', 'rating_number', 'price', 'sale_price', 'images','product_detail','product_specification','updated_at','status']);
        }
        // Format the product images and data
        $products = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->product_name,
                'slug' => $product->slug,
                'rating_count' => $product->rating_count,
                'rating_number' => $product->rating_number,
                'product_detail' => $product->product_detail,
                'shipping_cost' => $product->shipping_cost,
                'membership_price' => $product->membership_price,
                'short_description' => $product->product_specification,
                'price' => $product->price,
				 'status' => $product->status,
                'sale_price' => $product->sale_price,
                'updated_at' => Carbon::parse($product->updated_at)->format('M-j-Y'),
              'image' => !empty($product->images) && isset($product->images[0])
            ? $this->baseUrl . '/ecommerce/products/' . $product->images[0]
            : $this->baseUrl . '/ecommerce/products/default.png',
            ];
        });

       

        return response()->json([
            'products' => $products,
            'categories' => $categories,
        ]);
    }

     /**
     * Get all products by category slug with pagination.
     */
    public function getAllProductsByCategorySlug(Request $request, $slug)
    {
        $limit = $request->input('limit', 20);
        $offset = $request->input('offset', 0);

        // Find the category by slug
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            return response()->json(['error' => 'Category not found'], 404);
        }

        // Retrieve products for the found category
        $products = Product::where('category_id', $category->id)
            ->where('status', 'active')
            ->limit($limit)
            ->offset($offset)
            ->get(['id','product_name', 'slug','rating_count', 'rating_number', 'price', 'sale_price', 'images','updated_at','product_specification','status']);

        // Format the product images and data
        $products = $products->map(function ($product) {
            $images = $product->images;
            $imagePath = is_array($images) && !empty($images) ? $this->baseUrl . '/ecommerce/products/' . $images[0] : null;

            return [
                'id' =>  $product->id,
                'name' =>  Str::limit($product->product_name, 45, '...'),
                'slug' => $product->slug,
                'rating_count' => $product->rating_count,
                'rating_number' => $product->rating_number,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
				'status' => $product->status,
				'short_description' => $product->product_specification,
				  'updated_at' => $product->updated_at ? $product->updated_at->format('F-d-Y') : null,
                'image' => $imagePath,
            ];
        });

        return response()->json(['products' => $products]);
    }
    /**
     * Get all categories.
     */
    public function getAllCategories()
    {
        $categories = Category::all(['id', 'name','slug']);
        return response()->json($categories);
    }

    /**
     * Get product details by slug.
     */
    public function getProductBySlug($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        // Format the images
        $product->images = !empty($product->images)
        ? array_map(fn($img) => $this->baseUrl . '/ecommerce/products/' . $img, $product->images)
        : [$this->baseUrl . '/ecommerce/products/default.png'];

        // Get the reviews for the product
        $reviews = Review::where('product_id', $product->id)->with('user')->get();
        $reviews->each(function ($review) {
            $review->images = array_map(function ($image) {
                return $this->baseUrl . '/ecommerce/reviews/' . $image;
            }, $review->images);
        });

        return response()->json([
            'product' => $product,
            'reviews' => $reviews,
        ]);
    }

    /**
     * Create a new rating for a product.
     */
    public function createNewRating(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'user_id' => 'required|integer|exists:users,id',
            'rating' => 'required|integer|between:0,5',
        ]);

        // Check if the user has purchased this product
        $hasPurchased = OrderItem::where('user_id', $request->user_id)
            ->where('product_id', $request->product_id)
            ->exists();

        if (!$hasPurchased) {
            return response()->json(['error' => 'User has not purchased this product.'], 403);
        }

        // Check if the user has already rated this product
        $existingReview = Review::where('product_id', $request->product_id)
            ->where('user_id', $request->user_id)
            ->first();

        if ($existingReview) {
            return response()->json(['error' => 'You can only rate a product once.'], 403);
        }

        // Create the review
        $review = Review::create([
            'product_id' => $request->product_id,
            'user_id' => $request->user_id,
            'rating' => $request->rating,
            'detail' => $request->input('detail', ''),
            'images' => json_encode($request->input('images', [])),
        ]);

        return response()->json($review, 201);
    }

    /**
     * Update a rating for a product.
     */
    public function updateRating(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|between:0,5',
            'detail' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $review = Review::findOrFail($id);

        // Ensure the review belongs to the user
        if ($review->user_id !== $request->user_id) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        // Update the review details
        $review->rating = $request->rating;
        $review->detail = $request->input('detail', $review->detail);
        
        // Handle image upload
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $file) {
                $path = $file->store('ecommerce/reviews', 'public');
                $images[] = $path;
            }
            $review->images = json_encode($images);
        }

        $review->save();

        return response()->json($review);
    }

    /**
     * Delete a rating.
     */
    public function deleteRating($id)
    {
        $review = Review::findOrFail($id);

        // Ensure the review belongs to the user
        if ($review->user_id !== request()->user_id) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Rating deleted successfully.']);
    }

     /**
     * Search products by name, slug, or category.
     */
    public function searchProducts(Request $request)
    {
        $query = $request->input('query', '');
        $limit = $request->input('limit', 20);
        $offset = $request->input('offset', 0);

        // Fetch products based on the search query
        $products = Product::where('status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('product_name', 'LIKE', "%{$query}%")
                  ->orWhere('slug', 'LIKE', "%{$query}%")
                  ->orWhereHas('category', function ($queryBuilder) use ($query) {
                      $queryBuilder->where('product_name', 'LIKE', "%{$query}%");
                  });
            })
            ->limit($limit)
            ->offset($offset)
            ->get(['id','product_name','slug', 'rating_count', 'rating_number', 'price', 'sale_price', 'images']);

        // Format the product images and data
        $products = $products->map(function ($product) {
            $images = $product->images;
            $imagePath = is_array($images) && !empty($images) ? $this->baseUrl . '/ecommerce/products/' . $images[0] : null;

            return [
                'id' => $product->id,
                'name' => $product->product_name,
                'slug' => $product->slug,
                'rating_count' => $product->rating_count,
                'rating_number' => $product->rating_number,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'image' => $imagePath,
            ];
        });

        return response()->json(['products' => $products]);
    }

    /**
     * Get related products based on tags, name similarity, or category.
     */
    public function getRelatedProducts($productId)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Find related products using tags, category, or name similarity
        $relatedProducts = Product::where('id', '!=', $productId)
            ->where('status', 'active')
            ->where(function ($query) use ($product) {
                $query->where('category_id', $product->category_id)
                    ->orWhere('tags', 'LIKE', "%{$product->tags}%")
                    ->orWhere('product_name', 'LIKE', "%{$product->name}%");
            })
            ->limit(5) // Limit to 5 related products
            ->get(['id','product_name','slug', 'rating_count', 'rating_number', 'price', 'sale_price', 'images']);

        // Format the product images and data
        $relatedProducts = $relatedProducts->map(function ($relatedProduct) {
            $images = $relatedProduct->images;
            $imagePath = is_array($images) && !empty($images) ? $this->baseUrl . '/ecommerce/products/' . $images[0] : null;

            return [
                'id' => $relatedProduct->id,
                'name' => $relatedProduct->product_name,
                'slug' => $relatedProduct->slug,
                'rating_count' => $relatedProduct->rating_count,
                'rating_number' => $relatedProduct->rating_number,
                'price' => $relatedProduct->price,
                'sale_price' => $relatedProduct->sale_price,
                'image' => $imagePath,
            ];
        });

        return response()->json(['related_products' => $relatedProducts]);
    }

    /**
     * Add product to cart.
     */
    public function productAddToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        if (Auth::check()) {
            // User is logged in, store in the database
            $userId = Auth::id();

            // Check if the product already exists in the cart
            $cartItem = CartItem::where('user_id', $userId)->where('product_id', $productId)->first();

            if ($cartItem) {
                // Update quantity if already in cart
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                // Add new cart item
                CartItem::create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }
            $cartItems = CartItem::where('user_id', $userId)->count();
            return response()->json(['message' => 'Product added to cart', 'count' => $cartItems]);
        } else {
            // Store in session for non-logged-in users
            $cart = Session::get('cart', []);

            if (isset($cart[$productId])) {
                // Update quantity if already in cart
                $cart[$productId]['quantity'] += $quantity;
            } else {
                // Add new product to cart
                $product = Product::find($productId);
                if (!$product) {
                    return response()->json(['error' => 'Product not found'], 404);
                }

                $cart[$productId] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'name' => $product->name,
                    'price' => $product->price,
					'shipping_cost' => $product->shipping_cost,
                    'image' => url('/ecommerce/products/' . ($product->images[0] ?? 'default.jpg'))
                ];
            }

            Session::put('cart', $cart);

            return response()->json(['message' => 'Product added to cart', 'count' => count($cart)]);
        }
    }


    public function updateQty(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer',
            'product_id' => 'required|integer',
            'qty' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found'], 404);
        }

        // Check stock availability
        if ($product->qty < $request->qty) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->qty} items available in stock"
            ], 400);
        }

        // Update cart qty
        $cart = Cart::find($request->cart_id);
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart not found'], 404);
        }

        $cart->qty = $request->qty;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'cart' => $cart
        ]);
    }

    /**
     * Remove product from cart.
     */
    public function productRemoveFromCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantityToRemove = $request->input('quantity', 1); // Default to removing 1 if not specified

        if (Auth::check()) {
            // User is logged in, remove from database
            $userId = Auth::id();
            $cartItem = CartItem::where('user_id', $userId)->where('product_id', $productId)->first();

            if ($cartItem) {
                // Reduce the quantity
                $cartItem->quantity -= $quantityToRemove;
                
                // If quantity is zero or less, remove the item
                if ($cartItem->quantity <= 0) {
                    $cartItem->delete();
                } else {
                    $cartItem->save();
                }
            }
            $cartItems = CartItem::where('user_id', $userId)->count();
            return response()->json(['message' => 'Product quantity updated','count'=> $cartItems]);
        } else {
            // Remove from session for non-logged-in users
            $cart = Session::get('cart', []);

            if (isset($cart[$productId])) {
                // Reduce the quantity
                $cart[$productId]['quantity'] -= $quantityToRemove;

                // If quantity is zero or less, remove the item
                if ($cart[$productId]['quantity'] <= 0) {
                    unset($cart[$productId]);
                }

                Session::put('cart', $cart);
            }

            return response()->json(['message' => 'Product quantity updated', 'count' => count($cart)]);
        }
    }


    /**
     * Get the user's cart.
     */
    public function getUserCart()
{
    $totalAmount = 0;
    $totalAmount_m = 0;
    $shippingCost = 0; // Example flat shipping cost, adjust as needed
    $cart = [];
    if (Auth::check()) {
        // User is logged in, fetch from the database
        $userId = Auth::id();
        $cartItems = CartItem::where('user_id', $userId)->with('product')->get();

        $cart = $cartItems->map(function ($cartItem) use (&$totalAmount, &$totalAmount_m, &$shippingCost) {
                    if (!$cartItem->product) {
                return null; // skip this cart item if product is missing
            }
            $itemTotal = $cartItem->product->price * $cartItem->quantity;
            $totalAmount += $itemTotal;

            $itemTotal_m = $cartItem->product->membership_price * $cartItem->quantity;
            $totalAmount_m += $itemTotal_m;

            $shippingCost += $cartItem->product->shipping_cost;
			
			
			$image = is_array($cartItem->product->images)
				? $cartItem->product->images[0] ?? 'default.png'
				: $cartItem->product->images;
            return [
                'product_id' => $cartItem->product_id,
                'name' => $cartItem->product->product_name,
                'membership_price' => $cartItem->product->membership_price ?? 0,
                'shipping_cost' => $cartItem->product->shipping_cost,
                'short_description' => $cartItem->product->product_specification,
                'price' => $cartItem->product->price ?? 0,
                'quantity' => $cartItem->quantity,
               // 'image' => $this->baseUrl . '/ecommerce/products/' . $cartItem->product->images,
				 'image' => $this->baseUrl . '/ecommerce/products/' . $image,
                'total' => $itemTotal,
                'total_m' => $itemTotal_m
            ];
         })->filter()->values()->toArray();

    } else {
        // Fetch from session for non-logged-in users
        $sessionCart = Session::get('cart', []);
        
        foreach ($sessionCart as $productId => $details) {
            // Assuming details contain product name, price, quantity, and image URL
            $itemTotal = $details['price'] * $details['quantity'];
            $totalAmount += $itemTotal;

            $itemTotal_m = $details['membership_price'] * $details['quantity'];
            $totalAmount_m += $itemTotal_m;

            $shippingCost = $details['shipping_cost'];
            // dd($shippingCost);
            $cart[] = [
                'product_id' => $productId,
                'name' => $details['name'],
                'price' => $details['price'],
                'membership_price' => $details['membership_price'],
                'shipping_cost' => $details['shipping_cost'],
                'quantity' => $details['quantity'],
                'image' => $details['image'],
                'total' => $itemTotal,
                'total_m' => $itemTotal_m
            ];
        }
    }

    // Calculate grand total
    $grandTotal = $totalAmount + ($totalAmount > 0 ? $shippingCost : 0);
    $grandTotal_m = $totalAmount_m + ($totalAmount_m > 0 ? $shippingCost : 0);

    return response()->json([
        'cart' => $cart,
        'total_amount' => number_format($totalAmount, 2),
        'shipping_cost' => number_format($shippingCost, 2),
        'grand_total' => number_format($grandTotal, 2),
        'grand_total_m' => number_format($grandTotal_m, 2),
    ]);
}


    /**
     * Clear the user's cart.
     */
    public function clearCart()
    {
        if (Auth::check()) {
            // Clear the cart for logged-in users in the database
            $userId = Auth::id();
            CartItem::where('user_id', $userId)->delete();

            return response()->json(['message' => 'Cart cleared']);
        } else {
            // Clear the session for non-logged-in users
            Session::forget('cart');

            return response()->json(['message' => 'Cart cleared']);
        }
    }

    public function createOrder(Request $request)
    {
        
        $validated = $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|integer|exists:products,id',
            'products.*.qty' => 'required|integer|min:1',
            'address_id' => 'required|integer'
        ]);
        // dd(auth()->user()->activeMembership());
        $userId = auth()->id(); // Get authenticated user ID
        
        $addressId = $validated['address_id'];
        // Check if the address belongs to the authenticated user
        $address = Address::where('id', $addressId)
        ->where('user_id', $userId)
        ->first();
        // dd($address);
    
        if (!$address) {
            return response()->json([
                'error' => 'The selected address does not belong to the authenticated user.'
            ], 403);
        }
    
        // Check if an order was created within the last 15 minutes
        // $tenSecondsAgo = Carbon::now()->subSeconds(10);
        // $existingOrder = Order::where('user_id', $userId)
        //     ->where('address_id', $addressId)
        //     ->where('created_at', '>=', $tenSecondsAgo)
        //     ->first();
           
        // if ($existingOrder) {
        //     return response()->json([
        //         'error' => 'Order already exists within the last 15 minutes.',
        //         'order_id' => $existingOrder->razor_order_id
        //     ], 409);
        // }
    
        // Initialize variables for calculations
        $grandTotalPrice = 0;
        $grandTotalPrice_m = 0;
        $grandTotalTax = 0;
        $grandTotalTax_m = 0;
        $grandSalePrice = 0;
        $grandSaleTax = 0;
        $shippingCost = 0;
    
        // Create a new order (initially without razor_order_id)
        DB::beginTransaction();
        
        try {
            $order = Order::create([
                'user_id' => $userId,
                'total_price' => 0,
                'total_tax' => 0,
                'sale_price' => 0,
                'sale_tax' => 0,
                'order_amount' => 0,
                'order_status' => 0,
                'address_id' => $addressId,
                'razor_order_id' => null // Placeholder for Razorpay order ID
            ]);
    
            $responseProducts = [];
    
            foreach ($validated['products'] as $productData) {
                 
                $product = Product::find($productData['id']);
                // dd($product->quantity);
                // Check if user is a membership user
                $isMember = auth()->user()->isMember();
                $normalPrice = $product->price;
                $memberPrice = $product->membership_price > 0 ? $product->membership_price : $normalPrice;
                 // Use membership price if current user is a member
                 $unitPrice = $isMember ? $memberPrice : $normalPrice;
                
                 // Normal price calculation
                $totalPrice = $normalPrice * $productData['qty'];
                $totalTax = $totalPrice * ($product->additional_tax / 100);

                // Membership price calculation
                $totalPrice_m = $memberPrice * $productData['qty'];// assume no discount for now
                $totalTax_m = $totalPrice_m * ($product->additional_tax / 100);

                // Add to respective grand totals
                $grandTotalPrice += $totalPrice;
                $grandTotalTax += $totalTax;

                $grandTotalPrice_m += $totalPrice_m;
                $grandTotalTax_m += $totalTax_m;

                 // Also sale calculation (based on price actually used for order)
                $totalSalePrice = $unitPrice * $productData['qty'];
                $salePriceTax = $totalSalePrice * ($product->additional_tax / 100);

                $grandSalePrice += $totalSalePrice;
                $grandSaleTax += $salePriceTax;

                $shippingCost += $product->shipping_cost * $productData['qty'];

    

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'qty' => $productData['qty'],
                    'tax' => $product->additional_tax,
                    'total_price' => $totalPrice,
                    'sale_price' => $unitPrice,
                    'delivery_status' => 1,
                ]);

                
                $stockErrors = [];

                foreach ($validated['products'] as $productData) {
                    $product = Product::find($productData['id']);

                    if ($product->quantity < $productData['qty']) {
                        $stockErrors[] = [
                            'product_id' => $product->id,
                            'product_name' => $product->product_name,
                            'available_qty' => $product->quantity,
                            'requested_qty' => $productData['qty']
                        ];
                    }
                }

                if (!empty($stockErrors)) {
                    return response()->json([
                        'error' => 'Some products have insufficient stock.',
                        'details' => $stockErrors
                    ], 422);
                }


                $responseProducts[] = [
                    "id" => $product->id,
                    "qty" => (int)$productData['qty'],
                    "price" => (float)$normalPrice,
                    "membership_price" => (float)$memberPrice,
                    "final_price_used" => (float)$unitPrice,
                    "tax_per" => (float)$product->additional_tax,
                    "total_price" => (float)$totalPrice,
                    "total_price_tax" => (float)$totalTax,
                    "total_price_m" => (float)$totalPrice_m,
                    "total_price_tax_m" => (float)$totalTax_m,
                    "total_sale_price" => (float)$totalSalePrice,
                    "sale_price_tax" => (float)$salePriceTax
                ];
    
              
            }
    
            // Update order totals
            // $orderAmount = round(($grandSalePrice + $grandSaleTax), 2);
            $orderAmount = round(($grandTotalPrice + $grandTotalTax), 2);
            $finalOrderAmount = $orderAmount > 0 ? $orderAmount + $shippingCost : 0;

            $orderAmount_m = round(($grandTotalPrice_m + $grandTotalTax_m), 2);
            $finalOrderAmount_m = $orderAmount_m > 0 ? $orderAmount_m + $shippingCost : 0;

            $order->update([
                'total_price' => (float)$grandTotalPrice,
                'total_tax' => (float)$grandTotalTax,

                'total_price_m' => (float)$grandTotalPrice_m,
                'total_tax_m' => (float)$grandTotalTax_m,

                'sale_price' => (float)$grandSalePrice,
                'sale_tax' => (float)$grandSaleTax,
                "shipping_cost" => (float)($shippingCost),
                "order_amount" => (float)$finalOrderAmount,
                "order_amount_m" => (float)$finalOrderAmount_m
            ]);
    
    
            DB::commit();
            
            // Return the response as JSON with razor_order_id as order_id
            return response()->json([
                "products" => $responseProducts,
                "grand_total_price" => (float)$grandTotalPrice,
                "grand_total_tax" => (float)$grandTotalTax,
                "grand_sale_price" => (float)$grandSalePrice,
                "grand_sale_tax" => (float)$grandSaleTax,
                "shipping_cost" => (float)($orderAmount > 0 ? $shippingCost : 0),
                "shipping_cost_m" => (float)($orderAmount_m > 0 ? $shippingCost : 0),
                "order_amount" => (float)$finalOrderAmount,
                "order_amount_m" => (float)$finalOrderAmount_m,
                "order_id" => (string)$order['id']
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                "error" => "Failed to create order: " . $e->getMessage()
            ], 500);
        }
    }
    

    public function createaddress(Request $request)
    {
        // 
        // Validate input data
        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'phone' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'address_type' => 'nullable|integer|in:0,1', // 0 = Home, 1 = Office
            'zipcode' => 'nullable|string|max:10',
            'email' => 'nullable|string',
            'status' => 'nullable|integer|in:0,1', // 0 = Inactive, 1 = Active
        ]);

        // Create address for authenticated user
        $address = Address::create(array_merge($validated, ['user_id' => auth()->id()]));

        return response()->json(['message' => 'Address created successfully', 'data' => $address], 201);
    }

    public function updateaddress(Request $request, $id)
    {
        // Fetch address and ensure it belongs to the authenticated user
        $address = Address::where('user_id', auth()->id())->findOrFail($id);

        // Validate input data
        $validated = $request->validate([
           'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'address1' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
             'phone' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'address_type' => 'nullable|integer|in:0,1', // 0 = Home, 1 = Office
            'zipcode' => 'nullable|string|max:10',
            'email' => 'nullable|string|max:10',
            'status' => 'nullable|integer|in:0,1',// 0 = Inactive, 1 = Active
        ]);

        // Update address with validated data
        $address->update($validated);

        return response()->json(['message' => "Address updated successfully", "data" => $address]);
    }

    public function deleteaddress($id)
    {
        // Fetch address and ensure it belongs to the authenticated user
        $address = Address::where('user_id', auth()->id())->findOrFail($id);

        // Soft delete the address
        $address->delete();

        return response()->json(['message' => "Address deleted successfully"]);
    }


    public function listalladdress()
    {
        // Fetch all addresses for the authenticated user
        $addresses = Address::where('user_id', auth()->id())->get();

        return response()->json(['data' => $addresses]);
    }

 public function listOrders(Request $request)
{
    $userId = auth()->id();

    $orders = Transactions::with([
        'order.orderItems.product'
    ])
    ->where('user_id', $userId)
    ->get();

    return response()->json([
        'orders' => $orders
    ]);
}

    public function getOrderDetails(Request $request, $orderId)
    {
        // Get the authenticated user's ID
        $userId = auth()->id();

        // Find the order by ID and ensure it belongs to the authenticated user
        $order = Order::where('id', $orderId)
            ->where('user_id', $userId)
            ->with(['orderItems.product']) // Eager load related order items and products
            ->first();

        if (!$order) {
            return response()->json([
                'error' => 'Order not found or does not belong to the authenticated user.'
            ], 404); // HTTP 404 Not Found
        }

        // Return the order details as JSON
        return response()->json([
            'order' => [
                'id' => $order->id,
                'razor_order_id' => $order->razor_order_id,
                'total_price' => (float)$order->total_price,
                'total_tax' => (float)$order->total_tax,
                'sale_price' => (float)$order->sale_price,
                'sale_tax' => (float)$order->sale_tax,
                'order_amount' => (float)$order->order_amount,
                'order_status' => $order->order_status,
                'created_at' => $order->created_at,
                'products' => $order->orderItems->map(function ($item) {
                    return [
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name ?? null, // Assuming Product has a `name` field
                        'qty' => (int)$item->qty,
                        'price' => (float)$item->total_price,
                        'sale_price' => (float)$item->sale_price,
                        'tax_per' => (float)$item->tax,
                    ];
                })
            ]
        ]);
    }

    public function storeTransaction2(Request $request)
    {
        // Validate incoming request data
        $validated = $request->validate([
            'user_id' => 'required|string|max:50',
            'order_id' => 'required|string|max:50',
            'payment_gateway' => 'required|string|max:200',
            'amount' => 'required|string|max:200',
            'status' => 'required|string|max:200',
            'currency' => 'required|string|max:200',
        ]);

        // Check if the transaction already exists in the transactions table
        $existingTransaction = Transactions::where('transaction_id', $validated['razorpay_order_id'])
            ->where('razorpay_payment_id', $validated['razorpay_payment_id'])
            ->first();

        if ($existingTransaction) {
            return response()->json([
                'message' => "This order already exists.",
                'transaction' => $existingTransaction,
            ], 200);
        }

        // Check if razorpay_order_id exists in the orders table
        $order = Order::where('id', $validated['order_id'])->first();

        if (!$order) {
            return response()->json([
                'message' => "Invalid order. Order ID {$validated['razorpay_order_id']} not found."
            ], 404);
        }

        // Hit Razorpay API to get payment status
        $response = Http::withBasicAuth(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'))
            ->get("https://api.razorpay.com/v1/payments/{$validated['razorpay_payment_id']}");

        if ($response->failed()) {
            return response()->json(['message' => 'Failed to fetch payment status'], 500);
        }

        $paymentData = $response->json();
        $paymentStatus = $paymentData['status'] ?? null;

        // Create a new entry in the transactions table
        $transaction = Transactions::create([
            'order_id' => $order->id,
            'razorpay_payment_id' => $validated['razorpay_payment_id'],
            'razorpay_order_id' => $validated['razorpay_order_id'],
            'razorpay_signature' => $validated['razorpay_signature'],
            'status' => $paymentStatus,
        ]);

        // Update orders table if payment is successful
        if (in_array($paymentStatus, ['captured', 'authorized'])) {
            $order->update([
                'order_status' => 1,
                'payment_id' => $validated['razorpay_payment_id'],
            ]);
        }

        return response()->json([
            'message' => 'Transaction stored successfully',
            'transaction' => $transaction,
        ]);
    }

public function storeTransaction(Request $request)
{
    // Validate PayPal response
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'order_id' => 'required|exists:orders,id',
        'payment_gateway' => 'nullable|string',
        'paypal_order_id' => 'required|string',
        'transaction_id' => 'required|string',
        'amount' => 'nullable|numeric',
        'status' => 'nullable|string', // e.g., 'completed', 'failed'
    ]);

    DB::beginTransaction();
    try {
        // Save transaction
        $transaction = Transactions::create($validated);

        // Payment successful?
        if (strtolower($validated['status']) === 'completed') {
            $order = Order::with(['orderItems.product', 'user', 'address'])
                ->find($validated['order_id']);

            if ($order) {
                foreach ($order->orderItems as $item) {
                    $product = $item->product;

                    if ($product->quantity >= $item->qty) {
                        $product->quantity -= $item->qty;
                        $product->save();
                    } else {
                        throw new \Exception("Not enough stock for product: {$product->product_name}");
                    }
                }

                // Send order confirmation mail
                Mail::to($order->user->email)->send(new OrderConfirmationMail($order->user, $order));
            }
        }

        DB::commit();
        return response()->json([
            'message' => 'Transaction saved successfully',
            'data' => $transaction,
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'error' => 'Failed to save transaction: ' . $e->getMessage()
        ], 500);
    }
}


    public function storeTransaction_000(Request $request)
{
    // Validate incoming PayPal response data
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'order_id' => 'required|exists:orders,id',
        'payment_gateway' => 'nullable|string', // e.g., 'paypal'
        'paypal_order_id' => 'required|string',
        'transaction_id' => 'required|string', // PayPal transaction ID
        'amount' => 'nullable|numeric',
        'status' => 'nullable|string', // e.g., 'completed', 'failed'
    ]);
    

    // Save transaction
    $transaction = Transactions::create($validated);
	 if (!empty($validated['order_id'])) {
            $order = Order::with([
            'orderItems.product', // Load products in orderItems
            'user',
            'address'
        ])->find($validated['order_id']);

		}
        // dd($order);
		  if ($order) {
			Mail::to(auth()->user()->email)->send(new OrderConfirmationMail(auth()->user(), $order));
		}

    return response()->json([
        'message' => 'Transaction saved successfully',
        'data' => $transaction,
    ], 201);
}

    public function updateStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|integer|min:0|max:9'
        ]);

        $order = Order::find($request->order_id);
        if ($order) {
            $order->update(['order_status' => $request->status]);

            return response()->json(['message' => 'Order status updated successfully.']);
        }

        return response()->json(['message' => 'Failed to update order status.'], 400);
    }
	
        public function event_order(Request $request)
        {
            // 1️⃣ Basic validation
        $request->validate([
                'event_id' => 'required|exists:events,id',
                'qty' => 'required|integer|min:1',
            ]);

            // 2️⃣ Current user (nullable if guest checkout)
            $user = auth()->user();          // null if not logged-in
            // dd();
        $qty = $request->qty;
    
            // 3️⃣ Load event (we’ll lock it inside the transaction)
        $event = Event::findOrFail($request->event_id);
            
            // 4️⃣ Transaction + row-lock (yahi aapka snippet)
            try {
                DB::beginTransaction();

                // Lock the row to prevent overbooking
                $event = Event::where('id', $event->id)->lockForUpdate()->first();

                if ($qty > $event->tickets_remaining) {
                    throw new \Exception('Not enough tickets left');
                }

                $pricePerTicket = $event->getPriceForUser($user);

                $order = EventOrder::create([
                    'event_id' => $event->id,
                    'user_id'  => $user?->id,
                    'qty'      => $qty,
                    'amount'   => $qty * $pricePerTicket,
                    'status'   => 'pending', // Payment not done yet
                ]);
                Mail::to($user->email)->send(new EventTicketPurchased($order));
                DB::commit();

                return response()->json([
                    'success' => true,
                    'order' => $order,
                    'message' => 'Order created successfully. Proceed to payment.',
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 500);
            }
        }
	
	

    public function purchaseFreeEvent(Request $req, Event $event)
{
    $req->validate(['qty' => 'required|integer|min:1']);

    $user = $req->user(); // Null if guest (add auth middleware if needed)
    $qty  = (int)$req->qty;

    // Check if event is free
    if ($event->getPriceForUser($user) > 0) {
        return response()->json(['msg' => 'This event is not free.'], 403);
    }

    $order = DB::transaction(function () use ($event, $qty, $user) {

        $event = Event::whereId($event->id)->lockForUpdate()->first();

        $existingOrder = EventOrder::where([
            'event_id' => $event->id,
            'user_id'  => $user?->id,
            'status'   => 'free'
        ])->lockForUpdate()->first();

        $requestedQty = $qty;
        $existingQty  = $existingOrder?->qty ?? 0;
        $additionalNeeded = $requestedQty - $existingQty;    
            // $alreadyQty = $existingOrder?->qty ?? 0;

        // if ($qty + $alreadyQty > $event->number_of_tickets) {
        //     throw new \Exception('Not enough tickets left.');
        // }

        if ($additionalNeeded > $event->number_of_tickets) {
    throw new \Exception('Not enough tickets left.');
}

        $ticket_price = 0;

        if ($existingOrder) {
            $existingOrder->qty    = $qty;
            $existingOrder->amount = $qty * $ticket_price;
            $existingOrder->save();
            $order = $existingOrder;
        } else {
            $order = EventOrder::create([
                'event_id'     => $event->id,
                'user_id'      => $user?->id,
                'qty'          =>  $requestedQty,
                'ticket_price' => $ticket_price,
                'amount'       => $qty * $ticket_price,
                'status'       => 'free',
                'purchased_at' => now(),
            ]);
        }

        // Decrease available tickets
        $event->decrement('number_of_tickets', $qty);

        return $order;
    });

    // Send confirmation email
    if ($user && $user->email) {
        Mail::to($user->email)->send(new EventTicketPurchased($order));
    }

    return response()->json([
        'order_id'     => $order->id,
        'event_id'     => $order->event_id,
        'qty'          => $order->qty,
        'ticket_price' => 0,
        'amount'       => 0,
        'status'       => 'free',
        'message'      => 'Ticket booked successfully.',
    ], 201);
}

	public function reserve(Request $req, Event $event)
    {
        $req->validate(['qty'=>'required|integer|min:1']);
        $qty  = (int)$req->qty;
        $user = $req->user();          // null if guest
        $order = DB::transaction(function () use ($event,$qty,$user) {
            // Lock row to avoid race-condition
            $event = Event::whereId($event->id)->lockForUpdate()->first();
            
            
            $order = EventOrder::where([
                'event_id'=>$event->id,
                'user_id'=>$user?->id,
                'status'=>'pending'
                ])->lockForUpdate()->first();
                
                
                
                $already = $order?->qty ?? 0;
                
                // dd($event->number_of_tickets);
            if ($qty + $already > $event->number_of_tickets) {
                throw new \Exception('Not enough tickets left');
            }

            $priticket_pricece = $event->getPriceForUser($user);
            
            if ($order) {                         // update existing row $req
                $order->qty    = $qty;
               // $order->amount  = $order->qty * $price;
				$order->amount  = $qty * $priticket_pricece;
                $order->save();
            } else {                              // create new row
                $order = EventOrder::create([
                    'event_id'=>$event->id,
                    'user_id' =>$user?->id,
                    'qty'     =>$qty,
                    'ticket_price'     =>$priticket_pricece,
                    'amount'  =>$qty * $priticket_pricece,
                    'status'  =>'pending',
                ]);
            }
            
            return $order;
        });

        // if ($user && $user->email) {
        //      Mail::to($user->email)->send(new EventTicketPurchased($order));
        // }
        
        return response()->json([
            'order_id'=>$order->id,
            'ticket_price'=>$order->ticket_price,
            'amount'  =>$order->amount,
            'currency'=>'USD'
        ],201);
    }

    
		public function confirm(Request $req, EventOrder $order)
    {
        
        $req->validate([
            'paypal_order_id'   =>'required',
            'paypal_capture_id' =>'required',
            'paypal_payload'    =>'required|array'
        ]);
        if($order->status!=='pending'){
            return response()->json(['msg'=>'Already processed'],400);
        }
        $orders = EventOrder::with(['event','user'])->find($order->id);
        // dd($req->paypal_capture_id);
        $order->load(['event', 'user']);
        //dd($order);
        // dd($order->user->email);
        $order->update([
            'status'=>'paid',
            'paypal_order_id'  =>$req->paypal_order_id,
            'paypal_capture_id'=>$req->paypal_capture_id,
            'paypal_payload'   =>$req->paypal_payload,
            'purchased_at'     =>now(),
        ]);
			$event = $order->event()->lockForUpdate()->first();
            
			if ($order->qty > $event->number_of_tickets) {
          
            throw new \Exception('Event ticket count mismatch');
        }
       
			$event->decrement('number_of_tickets', $order->qty);
            if ($order->user && $order->user->email) {
                Mail::to($order->user->email)->send(new EventTicketPurchased($order));
            }
        return response()->json(['msg'=>'Order paid']);
    }
	
	public function event_history(Request $request){
		$user = $request->user();
        
		  $orders = EventOrder::with(['event','user'])
            ->where('user_id', $user->id)
            ->where(function($query) {
                $query->where('status', 'paid')
                    ->orWhere('status', 'free');
            })
            ->orderByDesc('purchased_at')
            ->get();
		return response()->json(['data' => $orders]);
	}
	
	
	
		

  
    public function fail(EventOrder $order)
    {
        if($order->status==='pending'){
            $order->update(['status'=>'failed']);
        }
        return response()->json(['msg'=>'Order failed']);
    }
	
	public function globalSearch(Request $request)
    {
        $search = $request->query('query');

        if (!$search) {
            return response()->json(['message' => 'No Search Data'], 422);
        }

        $results = [];

        // Search Events
        $events = Event::where('is_delete',"0")->where('is_active',"1")
            ->where(function ($q) use ($search) {
                $q->where('title', 'like', "$search%");
                //   ->orWhere('description', 'like', "%$search%");
            })
            ->with('eventType') // load relation if needed
            ->get();

        // Search Businesses
        $businesses = Business::where('is_active', 1)
            ->where(function ($q) use ($search) {
                $q->where('title', 'like', "$search%");
                //   ->orWhere('description', 'like', "%$search%");
            })
            ->with('category')
            ->get();

        // Search Products
        $products = Product::where('status', 1)
            ->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "$search%");
                //   ->orWhere('product_detail', 'like', "%$search%");
            })
            ->with('category')
            ->get();

        // Build final response
        $results = [
            'events' => $events,
            'businesses' => $businesses,
            'products' => $products
        ];

        return response()->json($results);
    }

    public function searchProduct(Request $request)
{
    $search = $request->query('q');

    if (!$search) {
        return response()->json([
            'status' => false,
            'message' => 'Search query is required'
        ], 400);
    }

    $products = Product::where('product_name', 'LIKE', "%{$search}%")
                       ->whereNull('deleted_at') // soft deleted exclude
                       ->get();

    return response()->json([
        'status' => true,
        'count'  => $products->count(),
        'data'   => $products
    ]);
}


}
