<?php

namespace App\Http\Controllers;

use App\Models\DrinkMenu;

class OrderController extends Controller
{
    public function index()
    {
        $drinkMenus = DrinkMenu::all();

        // Kalau kamu mau orderItems dinamis, bisa disimpan di session/db, ini contoh dummy dulu
        $orderItems = [];

        $subtotal = 0;
        $discount = 0;
        $tax = 0;
        $total = 0;
        $orderNumber = '87654321';

        return view('kasir.pesanan', compact(
            'drinkMenus', 'orderItems', 'subtotal', 'discount', 'tax', 'total', 'orderNumber'
        ));
    }
}
