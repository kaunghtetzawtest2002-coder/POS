<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class SaleInformationController extends Controller
{
    public function infoList() {

        $saleInfo = Order::where('status','success')
                        ->when(request("orderCode"), function($query){
                                    // $query->where("name", request("searchKey"));
                                    $query->where('order_code','like' ,'%'.request('orderCode').'%');
                                })
                        ->get();

        $total = 0;

        foreach($saleInfo as $item){
            $total += $item['total_price'];
        }
        return view('admin.saleInfo.list',compact('saleInfo','total'));
    }
}
