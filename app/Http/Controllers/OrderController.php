<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function home()
    {
        return view('home');
    }

    public function order()
    {
        // instructs model(Order) to pick all data from the database
        $accounts = Order::all();
        return view('order', compact('accounts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $accounts = new Order();
        $accounts->fullName = $request->input('fullName');
        $accounts->date = $request->input('Email');
        $accounts->location = $request->input('location');
        $accounts->phoneNumber = $request->input('WhatsApp');
        $accounts->Eventtype = $request->input('Event type');
        $accounts->Pickupdate = $request->input('Pickup date');
        $accounts->Pickup_time = $request->input('Pickup time');
        $accounts->Order_type = $request->input('Order type');
        $accounts->Delivery_location = $request->input('Delivery location');
        $accounts->What_would_you_like = $request->input('What would you like');
        $accounts->Flavour = $request->input('Flavour');
        $accounts->Size_weight = $request->input('Size / weight');
        $accounts->Approx_servings = $request->input('Approx_servings');
        $accounts->Budget_UGX = $request->input('Budget (UGX)');
        $accounts->Message_on_cake = $request->input('Message on cake');
        $accounts->Design_idea_extra_details = $request->input('Design idea &amp; extra details');

        $accounts->save();
        return redirect(route('order'));
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function admin($id)
    {
        $account = Order::findOrFail($id);
        return view('admin', compact('account'));
    }

    
    public function update(Request $request, $id)
    {
        $account = Order::findOrFail($id);
        $account->fullName = $request->input('fullName');
        $account->date = $request->input('date');
        $account->location = $request->input('location');
        $account->email = $request->input('email');
        $account->whatsapp = $request->input('whatsapp');
        $account->event_type = $request->input('event_type');
        $account->pickup_date = $request->input('pickup_date');
        $account->pickup_time = $request->input('pickup_time');
        $account->order_type = $request->input('order_type');
        $account->location = $request->input('location');
        $account->budget = $request->input('budget');
        $account->message = $request->input('message');
        $account->details = $request->input('details');
        $account->product_type = $request->input('product_type');
        $account->flavour = $request->input('flavour');
        $account->size = $request->input('size');
        
        $account->save();
        return redirect(route('order'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    // WHEN DELETEING WE SHALL DELETE WHILE TARGETTING THE PRIMARY KEY(id)
    public function destroy($id)
    {
        $accounts = Order::findOrFail($id);
        $accounts->delete();
        return redirect(route('order'));
    }
}


