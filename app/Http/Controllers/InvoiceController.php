<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index(){

        if(Auth::user()->level == "member"){
            $data['invoice'] = Invoice::where('members_id', Auth::user()->member->id)->get();
            return view('status', $data);
        }else{
            $data['invoice'] = Invoice::get();
            return view('admin.statusadm', $data);
        }
    }
    public function update(Request $request, String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch(DecryptException $e){
            return redirect()->back();
        }
        Invoice::where('no_invoice', $id)->update(['status'=>$request->status]);
        return redirect()->back();
    }

    public function pay(String $id){
        try{
            $id = Crypt::decrypt($id);
        }catch (DecryptException $e){
            return redirect('/');
        }
        $data['invoice'] = Invoice::where('no_invoice', $id)->first();

        return view('invoice', $data);
    }

    public function confirm(Request $request,String $id){
        try{
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $validation = $request->validate([
            'profil' => 'image|mimes:png,jpg,jpeg|max:5096'
        ]);
        $invoice = Invoice::where('no_invoice', $id)->first();

        if($request->hasFile('profil')) {
            if (Storage::exists('invoice/' . $invoice->profil)){
                Storage::delete('invoice/' . $invoice->profil);
            }
            $image = $request->file('profil');
            $filename = time() . "." . $image->getClientOriginalExtension();
            $image->storeAs('invoice',$filename, 'public');

            $validation['profil'] = $filename;

        }
        $invoice->update($validation);

        return redirect('/');
}
}
