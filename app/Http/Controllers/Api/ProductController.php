<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Laravel Sticker Pack',
                'price' => 150.00,
                'description' => 'A pack of awesome Laravel and PHP stickers.',
            ],
            // ... (other products)
        ];

        return response()->json($products);
    }
}