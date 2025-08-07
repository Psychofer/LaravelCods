<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Product;

class SellerController extends Controller
{
    //
    function list(){
        return Seller::find(1)->ProductData;
    }

    function manyRel(){
        return Seller::find(2)->ProductMany;
    }

    function ManyToOne(){
        return Product::with('seller')->get();
    }
}
