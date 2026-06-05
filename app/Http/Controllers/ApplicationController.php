<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function applicationForm()
    {
        $orders = Order::all();
        $payments = Payment::all();
        return view('users.orders.create', compact('orders', 'payments'));
    }

    public function application(Request $request)
    {
        Application::create([
           'order_id'=>$request->order,
           'date'=>$request->date,
           'payment_id'=>$request->payment,
            'status_id'=>1,
            'user_id'=>Auth::id(),
        ]);
        return redirect()->route('cabinet');
    }

    public function review(Request $request, Application $application)
    {
        $application->update([
            'review'=>$request->review,
        ]);
        return back();
    }

    public function status(Request $request, Application $application)
    {
        $application->update([
            'status_id'=>$request->status,
        ]);
        return back()->with('success', 'Статус обновлен');
    }
}
