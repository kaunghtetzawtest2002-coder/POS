<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function orderList($state = ''){

        $orderlist = Order::select('orders.id as order_id','orders.order_code','orders.created_at','orders.status','users.name as user_name')
                            ->leftJoin('users','orders.user_id','users.id')
                            ->when(request("orderCode"), function($query){
                                    // $query->where("name", request("searchKey"));
                                    $query->where('orders.order_code','like' ,'%'.request('orderCode').'%');
                                });

        if($state == 'rejected'){
            $orderlist = $orderlist->where('orders.status','=','rejected');
        }else{
            $orderlist = $orderlist->where('orders.status','!=','rejected');
        }

            $orderlist = $orderlist ->groupBy('orders.order_code')
                                    ->orderBy('orders.created_at','desc')
                                    ->paginate(6);


        return view('admin.order.list',compact('orderlist'));
    }

    public function orderDetail($orderCode){
        $orderData = Order::select('users.name','users.phone','users.address','orders.order_code','orders.created_at','orders.status')
                            ->leftJoin('users','orders.user_id','users.id')
                            ->where('orders.order_code',$orderCode)
                            ->get();


        $historyData = History::select('histories.total_amount','histories.phone','histories.address','histories.created_at','histories.payslip_image','payments.account_type')
                                ->leftJoin('payments','histories.payment_method','payments.id')
                                ->where('histories.order_code',$orderCode)
                                ->get();

        $orderBoard = Order::select('products.id as productId','products.image','products.name','products.price','products.stock','orders.count','orders.total_price')
                            ->leftJoin('products','orders.product_id','products.id')
                            ->where('orders.order_code',$orderCode)
                            ->get();



        return view('admin.order.detail',compact('orderData','historyData','orderBoard'));
    }

    public function orderReject(Request $request){
        Order::where('order_code', $request->orderCode)
            ->update([
                "status" => "rejected"
            ]);
        return response()->json([
            'status' => 'rejected',
            'message' => 'order Rejected'
        ]);
    }

    public function orderAccept(Request $request){
        Order::where('order_code', $request->orderCode)
            ->update([
                "status" => "success"
            ]);

        foreach($request['data'] as $item){
            Product::where('id', $item['productId'])
                    -> decrement('stock',$item['qty']);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'order Confirmed'
        ]);
    }
}
