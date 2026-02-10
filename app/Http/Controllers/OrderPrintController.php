<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderPrintController extends Controller
{
    public function print(Order $order)
    {
        $order->load([
            'items.combination.variant.item',
            'items.combination.size',
            'items.combination.color',
        ]);

        return view('orders.print', compact('order'));
    }
}
