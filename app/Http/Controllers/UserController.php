<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\History;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function home()
    {

        $products = Product::select('products.id', 'products.name', 'products.price', 'products.description', 'products.image', 'categories.name as categoryName')
            ->leftJoin('categories', 'products.category_id', 'categories.id')
            ->when(request('categoryId'), function ($query) {
                $categoryId = request('categoryId');
                $query->where('products.category_id', $categoryId);
            })
            ->when(request('searchKey'), function ($query) {
                $key = request('searchKey');
                $query->whereAny(['products.name'], 'like', "%" . $key . "%");
            })
            ->when(request('minPrice') || request('maxPrice'), function ($query) {
                $min = request('minPrice');
                $max = request('maxPrice');

                if (request('minPrice')) {
                    $query->where('products.price', '>=', $min);
                }

                if (request('maxPrice')) {
                    $query->where('products.price', '<=', $max);
                }
            })
            ->when(request('sortingType'), function ($query) {

                switch (request('sortingType')) {
                    case 'nameAsc':$query->orderBy('products.name', 'asc');break;
                    case 'nameDesc':$query->orderBy('products.name', 'desc');break;
                    case 'priceAsc':$query->orderBy('products.price', 'asc');break;
                    case 'priceDesc':$query->orderBy('products.price', 'desc');break;
                    case 'dateAsc':$query->orderBy('products.created_at', 'asc');break;
                    case 'dateDesc':$query->orderBy('products.created_at', 'desc');break;

                }
            })
            ->orderByDesc('products.created_at')
            ->get();

        $categories = Category::select('id', 'name')->get();

        return view('user.dashboard.home', compact('products', 'categories'));
    }

    public function productDetail($id)
    {

        $product = Product::select('products.*', 'categories.name as categoryName')
            ->leftJoin('categories', 'products.category_id', 'categories.id')
            ->where('products.id', $id)
            ->first();

        $comments = Comment::select('comments.id', 'users.profile', 'users.name', 'comments.user_id', 'comments.message', 'comments.created_at')
            ->leftJoin('users', 'comments.user_id', 'users.id')
            ->where('comments.product_id', $id)
            ->orderBy('comments.created_at', 'desc')
            ->get();

        $rating = Rating::where('product_id', $id)->where('user_id', Auth::user()->id)->value('count');

        $avgRating = ceil(Rating::where('product_id', $id)->avg('count'));

        return view('user.dashboard.detail', compact('product', 'comments', 'rating', 'avgRating'));
    }

    public function comment(Request $request)
    {
        Comment::create([
            "user_id"    => $request->userId,
            "product_id" => $request->productId,
            "message"    => $request->comment,
        ]);

        return back()->with('success', 'comment Sucess');
    }

    public function commentDelete($commentId)
    {
        Comment::where('id', $commentId)->delete();

        return back();
    }

    public function rating(Request $request)
    {
        Rating::updateOrCreate([
            "user_id"    => $request->userId,
            "product_id" => $request->productId,
        ], [
            "count" => $request->productRating,
        ]);

        return back()->with('ratingsuccess', 'rating success');
    }

    public function cart()
    {
        $cartItem = Cart::select('carts.id', 'carts.user_id', 'carts.product_id', 'carts.quantity', 'products.name', 'products.price', 'products.image')
            ->leftJoin('products', 'products.id', 'carts.product_id')
            ->where('carts.user_id', Auth::user()->id)
            ->get();

        // $total = 0;
        // foreach($cartItem as $item){
        //     $total += $item->price * $item->quantity ;
        // }
        return view('user.cart.list', compact('cartItem', ));
    }

    public function addcart(Request $request)
    {
        Cart::create([
            "user_id"    => $request->userId,
            "product_id" => $request->productId,
            "quantity"   => $request->count,
        ]);

        return back()->with('cartSuccess', 'Add Success');
    }

    public function deleteCart(Request $request)
    {
        Cart::where('id', $request->cardId)->delete();

        return response()->json([
            "status"  => 200,
            "message" => "Cart deleted success",
        ]);
    }

    public function tempCart(Request $request)
    {
        Session::put('tempCart', $request->all());

        return response()->json([
            "status"  => 200,
            "message" => "Cart stored Success",
        ]);
    }

    public function payment(Request $request)
    {
        $order      = Session::get('tempCart');
        $orderCode  = $order[0]['order_code'];
        $totalPrice = collect($order)->sum('total_price') + 5000;

        $payments = Payment::orderBy('account_type', 'asc')->get();
        // dd($payments->toArray());
        return view('user.cart.payment', compact('payments', 'orderCode', 'totalPrice'));
    }

    public function paymentPost(Request $request)
    {

        $this->orderValidation($request);

        $order = Session::get('tempCart');
        $orderCode  = $order[0]['order_code'];
        $totalPrice = collect($order)->sum('total_price') + 5000;


        foreach ($order as $item) {
            Order::create($item);
        }

        $paymentHistroyData = [
            "user_id" => Auth::user()->id,
            "phone" => $request->phone,
            "address" => $request->address,
            "payment_method" => $request->paymentType,
            "order_code" => $orderCode,
            "total_amount" => $totalPrice,
        ];

        if($request->hasfile('image')) {
            $fileName = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/payslipImage/',$fileName);

            $paymentHistroyData['payslip_image'] = $fileName;
        }

        History::create($paymentHistroyData);

        Cart::where('user_id',Auth::user()->id)->delete();

        return back()->with('success','Order Success');

    }

    public function orderList(){
        $order = Order::where('user_id',Auth::user()->id)
                        ->groupBy('order_code')
                        ->orderBy('created_at','desc')
                        ->get();


        return view('user.cart.orderList',compact('order'));
    }

    public function contactPage(){

        return view('user.dashboard.contact');
    }

    public function contact(Request $request){

        $request->validate([
            'email' => 'required',
            'title' => 'required',
            'message' => 'required'
        ]);

        Contact::create([
            'user_id' => Auth::user()->id,
            'user_name' => $request->name,
            'user_email' => $request->email,
            'title' => $request->title,
            'message' => $request->message
        ]);

        return back()->with('success','message');
    }
    private function orderValidation($request)
    {
        $rules = [
            'name'        => 'required',
            'phone'       => 'required|min:8',
            'address'     => 'required|min:5',
            'paymentType' => 'required',
            'image'       => 'required|file',
        ];

        $request->validate($rules);
    }
}
