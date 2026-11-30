<?php
namespace App\Http\Controllers;
use App\Order;
use Illuminate\Http\Request;
class PublicController extends Controller 
{
    public function index(Request $request)
    {
        $order=null;
        if($request->hasAny(['invoice_number','customer_number']))
        {
            $request->validate(['invoice_number'=>'required|string|max:255','customer_number'=>'required|string|max:255']);
            $order=Order::with('photoEvidences')->where('invoice_number',$request->invoice_number)->whereHas('customer', function ($q) use ($request) { $q->where('customer_number', $request->customer_number); })->first();
        }
        return view('public.home',compact('order'));
    }
}
