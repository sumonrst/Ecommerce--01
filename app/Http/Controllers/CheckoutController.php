<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductOrder;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\ProductOrderDetails;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller{

    public function addToCart($id){

        if (!Auth::check()) {
            return redirect()->route('register')->with('error', 'Please register or login to add items to cart.');
        }

        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->featured_image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');

    }


    //___________Product Checkout Form__________//

    public function ShoppingCart(){
        // $userId = Auth::id();
        // $orders = DB::table('product_orders')->where('user_id', $userId)->get();
        $orders = ProductOrder::where('user_id', Auth::id())->get();
        return view('frontend.partials.cart', compact('orders'));
    }



    //___________Product Checkout Form__________//

    public function CheckoutForm(){
        // $userId = Auth::id();
        // $orders = DB::table('product_orders')->where('user_id', $userId)->get();
        $orders = ProductOrder::where('user_id', Auth::id())->get();
        return view('frontend.partials.checkoutform', compact('orders'));
    }





    //___________Product Cart Update Query__________//

    public function updateQuantity(Request $request)
    {
        $productId = $request->input('product_id');
        $action = $request->input('action'); // increase or decrease


        $cart = session()->get('cart', []);


        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart',
            ]);
        }

        // Increase or decrease quantity
        if ($action === 'increase') {
            $cart[$productId]['quantity']++;
        } elseif ($action === 'decrease') {
            if ($cart[$productId]['quantity'] > 1) {
                $cart[$productId]['quantity']--;
            }
        }


        session()->put('cart', $cart);

        $totalQuantity = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success' => true,
            'new_quantity' => $cart[$productId]['quantity'],
            'total_quantity' => $totalQuantity,
        ]);
    }










    //___________Product Order__________//

    // public function ProductOrder(Request $request){
    //     //dd($request->all());

    //         if (!Auth::check()) {
    //             return redirect()->route('login')->with('error', 'Please register / login to place an order.');
    //         }

    //         // Check If have any cart in session
    //         if (!session()->has('cart') || empty(session('cart'))) {
    //             return redirect()->back()->with('error', 'Your cart is empty!');
    //         }

    //         $order_id = 'ORD' . date('YmdHis') . rand(100, 999);
    //         $total = 0;
    //         foreach(session('cart') as $id => $details){
    //             $total += $details['price'] * $details['quantity'];
    //         }

    //         // Product Order Details
    //         $insert = DB::table('product_orders')->insert([
    //             'user_id'        => auth()->id(), // Logged-in user
    //             'order_id'       => $order_id,
    //             'price'          => $total,
    //             'payment_type'   => $request->input('payment'),
    //             'status'         => 'Pending', // Order default status
    //             'payment_status' => 'Unpaid',  // Payment status
    //             'created_at'     => now(),
    //             'updated_at'     => now(),
    //         ]);

    //         // Product Order Details
    //         foreach(session('cart') as $id => $details){
    //             $total += $details['price'] * $details['quantity'];

    //             $insert = DB::table('product_order_details')->insert([
    //                 'user_id'        => auth()->id(), // Logged-in user
    //                 'order_id'       => $order_id,
    //                 'price'          => $details['price'],
    //                 'product_name'   => $details['name'],
    //                 'featured_image'   => $details['image'],
    //                 'quantity' => $details['quantity'],
    //                 'created_at'     => now(),
    //                 'updated_at'     => now(),
    //             ]);

    //         }




    //         //return view('frontend.user_dashbord.user_order', compact('product_order', 'product_details'));

    //     if ($insert) {
    //         return redirect()->route('customerorderinvoice')->with('success', 'Order placed successfully with Order ID: ' . $order_id);
    //         //return redirect()->back()->with('success', 'Order placed successfully with Order ID: ' . $order_id);
    //     } else {
    //         return redirect()->back()->with('error', 'Failed to place order.');
    //     }

    // }






    public function ProductOrder(Request $request){
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Please register / login to place an order.');
    }

    if (!session()->has('cart') || empty(session('cart'))) {
        return redirect()->back()->with('error', 'Your cart is empty!');
    }

    $order_id = 'ORD' . date('YmdHis') . rand(100, 999);
    $total = 0;

    foreach(session('cart') as $id => $details){
        $total += $details['price'] * $details['quantity'];
    }

    // Insert main order
    $insert = DB::table('product_orders')->insert([
        'user_id'        => auth()->id(),
        'order_id'       => $order_id,
        'price'          => $total,
        'payment_type'   => $request->input('payment'),
        'status'         => 'Pending',
        'payment_status' => 'Unpaid',
        'created_at'     => now(),
        'updated_at'     => now(),
    ]);

    // Insert order items
    foreach(session('cart') as $id => $details){
        DB::table('product_order_details')->insert([
            'user_id'        => auth()->id(),
            'order_id'       => $order_id,
            'price'          => $details['price'],
            'product_name'   => $details['name'],
            'featured_image' => $details['image'],
            'quantity'       => $details['quantity'],
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }

    // ✅ SSLCOMMERZ API CALL বসান এখান থেকে শুরু করে নিচ পর্যন্ত
    $post_data = array();
    $post_data['store_id'] = "testbox";
    $post_data['store_passwd'] = "qwerty";
    $post_data['total_amount'] = $total;
    $post_data['currency'] = "BDT";
    $post_data['tran_id'] = $order_id;
    $post_data['success_url'] = route('ssl.success');
    $post_data['fail_url'] = route('ssl.fail');
    $post_data['cancel_url'] = route('ssl.cancel');

    // EMI Info (optional)
    $post_data['emi_option'] = "1";
    $post_data['emi_max_inst_option'] = "9";
    $post_data['emi_selected_inst'] = "9";

    // Customer Info
    $user = auth()->user();
    $post_data['cus_name'] = $user->name;
    $post_data['cus_email'] = $user->email;
    $post_data['cus_add1'] = "Dhaka";
    $post_data['cus_add2'] = "Dhaka";
    $post_data['cus_city'] = "Dhaka";
    $post_data['cus_state'] = "Dhaka";
    $post_data['cus_postcode'] = "1000";
    $post_data['cus_country'] = "Bangladesh";
    $post_data['cus_phone'] = "01711111111";
    $post_data['cus_fax'] = "01711111111";

    // Shipment Info
    $post_data['ship_name'] = "Store Test";
    $post_data['ship_add1'] = "Dhaka";
    $post_data['ship_add2'] = "Dhaka";
    $post_data['ship_city'] = "Dhaka";
    $post_data['ship_state'] = "Dhaka";
    $post_data['ship_postcode'] = "1000";
    $post_data['ship_country'] = "Bangladesh";

    // Optional values
    $post_data['value_a'] = $order_id;
    $post_data['value_b'] = "ref002";
    $post_data['value_c'] = "ref003";
    $post_data['value_d'] = "ref004";

    // Cart
    $cart = [];
    foreach (session('cart') as $item) {
        $cart[] = ["product" => $item['name'], "amount" => $item['price']];
    }

    $post_data['cart'] = json_encode($cart);
    $post_data['product_amount'] = $total;
    $post_data['vat'] = "0";
    $post_data['discount_amount'] = "0";
    $post_data['convenience_fee'] = "0";

    // cURL Request
    $direct_api_url = "https://sandbox.sslcommerz.com/gwprocess/v3/api.php";

    $handle = curl_init();
    curl_setopt($handle, CURLOPT_URL, $direct_api_url);
    curl_setopt($handle, CURLOPT_TIMEOUT, 30);
    curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($handle, CURLOPT_POST, 1);
    curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
    curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, false);

    $content = curl_exec($handle);
    $code = curl_getinfo($handle, CURLINFO_HTTP_CODE);

    if ($code == 200 && !curl_errno($handle)) {
        curl_close($handle);
        $sslcommerzResponse = $content;
    } else {
        curl_close($handle);
        return redirect()->back()->with('error', 'FAILED TO CONNECT WITH SSLCOMMERZ API');
    }

    $sslcz = json_decode($sslcommerzResponse, true);

    if (isset($sslcz['GatewayPageURL']) && $sslcz['GatewayPageURL'] != "") {
        // ✅ Redirect to SSLCOMMERZ payment page
        return redirect()->away($sslcz['GatewayPageURL']);
    } else {
        return redirect()->back()->with('error', 'Payment gateway error!');
    }
}




public function success(Request $request)
{
    $tran_id = $request->input('tran_id');
    $amount = $request->input('amount');
    $status = $request->input('status');
    $card_type = $request->input('card_type');

    // Optional: অর্ডার স্ট্যাটাস আপডেট ইত্যাদি

    // ✅ Success Message যুক্ত করো
    $message = 'Payment Successful! Your Transaction ID is: ' . $tran_id;
    session()->flash('success_message', $message);

    return view('frontend.user_dashbord.payment_success', compact('tran_id', 'amount', 'status', 'card_type'));
}















    //__________CustomerOrderInvoice__________//

    public function CustomerOrderInvoice(){
        $userId = Auth::id();
        $orders = DB::table('product_order_details')
                ->join('users', 'product_order_details.user_id', '=', 'users.id')
                ->where('product_order_details.user_id', $userId)
                ->select('product_order_details.*', 'users.name as user_name')
                ->get();


                // $data = [
                //     'title' =>'This is Title Test',
                //     'date' => date('Y-m-d'),
                //     'product' => $orders,
                // ];

        return view('frontend.user_dashbord.user_order_invoice', compact('orders'));


        // $pdf = Pdf::loadView('frontend.user_dashbord.invoice_pdf', compact('orders'));
        // return $pdf->download('invoice-pdf.pdf');
    }



    public function PdfDownload()
    {
        // $orders = ProductOrder::with('ProductOrderDetails', 'user')
        //     ->where('user_id', Auth::id())
        //     ->where('order_id', $order_id)
        //     ->firstOrFail();

        $userId = Auth::id();
        $orders = DB::table('product_order_details')
                ->join('users', 'product_order_details.user_id', '=', 'users.id')
                ->where('product_order_details.user_id', $userId)
                ->select('product_order_details.*', 'users.name as user_name')
                ->get();

        $pdf = Pdf::loadView('frontend.user_dashbord.invoice_pdf', compact('orders'));
        return $pdf->download('invoice-pdf.pdf');
    }



    //__________Admin Product Order List Chect Route__________//

    // public function ProductOrderList(){
    //     $orders = DB::table('product_orders')
    //                 ->join('users', 'product_orders.user_id', '=', 'users.id')
    //                 ->select('product_orders.*', 'users.name as user_name')
    //                 ->get();
    //     return view('backend.product.product_order_list', compact('orders'));
    // }



    //__________Admin Product Order Approve Route__________//

    // public function ProductOrderApprove($id){
    //     DB::table('product_orders')->where('id', $id)->update([
    //         'status' => 'approved',
    //     ]);

    //     //return redirect()->back()->with('success', 'Order Approved Successfully!');
    //     $notification = array('message' => 'Order Approved Successfully!', 'alert-type' => 'success');
    //     return redirect()->back()->with($notification);
    // }



    //__________Admin Product Approved Order Route__________//

    // public function ProductApprovedOrderList(){
    //     $orders = DB::table('product_orders')
    //             ->join('users', 'product_orders.user_id', '=', 'users.id')
    //             ->where('product_orders.status', 'approved')
    //             ->select('product_orders.*', 'users.name as user_name')
    //             ->get();

    //     return view('backend.product.approved_order_product_list', compact('orders'));
    // }


    //__________Admin Product Cancel Order Route__________//

    // public function ProductCancelOrderList(){
    //     $orders = DB::table('product_orders')
    //             ->join('users', 'product_orders.user_id', '=', 'users.id')
    //             ->where('product_orders.status', 'canceled')
    //             ->select('product_orders.*', 'users.name as user_name')
    //             ->get();

    //     return view('backend.product.cancel_order_product_list', compact('orders'));
    // }





    // __________Customer Product Cart Route__________//
    public function CustomerProductCart(){
        $orders = DB::table('product_orders')
                ->join('users', 'product_orders.user_id', '=', 'users.id')
                ->where('product_orders.status', 'approved')
                ->select('product_orders.*', 'users.name as user_name')
                ->get();

        return view('frontend.partials.cart', compact('orders'));
    }




    //__________Customer Product Order Route__________//

    public function ApproveOrderList(){

        $orders = DB::table('product_orders')
                ->join('users', 'product_orders.user_id', '=', 'users.id')
                ->where('product_orders.status', 'approved')
                ->select('product_orders.*', 'users.name as user_name')
                ->get();

        return view('backend.product.customer_order_list', compact('orders'));
    }



    //__________Customer Product Order Route__________//

    public function CustomerOrderList(){

        $orders = DB::table('product_orders')
                ->join('users', 'product_orders.user_id', '=', 'users.id')
                ->where('product_orders.status', 'pending')
                ->select('product_orders.*', 'users.name as user_name')
                ->get();

        return view('backend.product.customer_order_list', compact('orders'));
    }



    public function CartOrderUpdate(Request $request){
        $product = ProductOrder::findOrFail($request->id);
        $quantity = (int) $request->quantity;
        if ($quantity < 1) {
        return response()->json(['error' => 'Quantity cannot be less than 1'], 400);
        }

        $product->quantity = $quantity;
        $product->save();

        return response()->json([
            'success' => true,
            'new_total' => $product->price * $quantity
        ]);
    }




    //__________Approve Customer Product Order Route__________//

    public function ApproveCustomerOrderList($id){
        DB::table('product_orders')->where('id', $id)->update([
            'status' => 'approved',
        ]);

        $notification = array('message' => 'Order Approved Successfully!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
    }


    //__________Cancel Customer Product Order Route__________//

    public function CancelCustomerOrderList(){

        $cancel_orders = DB::table('product_orders')
                ->join('users', 'product_orders.user_id', '=', 'users.id')
                ->where('product_orders.status', 'cancel')
                ->select('product_orders.*', 'users.name as user_name')
                ->get();

        return view('backend.product.cancel_order_product_list', compact('cancel_orders'));
    }


    //__________Cancel Customer Product Order Route__________//

    public function CancelCustomerOrderListUpdate($id){
        DB::table('product_orders')->where('id', $id)->update([
            'status' => 'cancel',
        ]);

        $notification = array('message' => 'Order Cancel Successfully!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
    }




    //  SSL-Commerz







// send

# REQUEST SEND TO SSLCOMMERZ




























}
