<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Invoice;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        $data['invoices']= Invoice::with('invoicedetail')->get();
        $data['product'] = Product::all();
        $data['member'] = Member::all();
        $data['category'] = Category::all();

    return view('admin.homeadmin', $data);
    }
    public function category() {
    $data['category'] = Category::orderBy('name')->get();
    return view('admin.categoryadmin', $data);
    }
    public function product(){
        $data['product'] = Product::orderBy('name')->get();
        return view('admin.productadmin', $data);
    }
    public function member() {
        $data['member'] = Member::orderBy('name')->get();
        return view('admin.memberadmin', $data);

    }
}
