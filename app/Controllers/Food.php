<?php

namespace App\Controllers;

class Food extends BaseController
{
    public function index()
    {
        $data = [
            'nama' => 'Nasi Goreng',
            'harga' => 15000,
            'minuman' => 'Es Teh'
        ];

        return view('food_view', $data);
    }
}