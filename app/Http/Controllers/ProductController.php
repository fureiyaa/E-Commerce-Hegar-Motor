<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function home(){
        $data['product']= Product::latest()->take(4)->get();
        return view('home', $data);
    }
    public function index(){
        $data['category']= Category::all();
        return view('product', $data);
    }

    public function isi(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException) {
            return redirect()->back();
        }
        $data['product']= Product::find($id);
        return view('isi', $data);
    }

    public function create(){
        $data['category'] = Category::all();
        return view('admin.createpro', $data);
    }

    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'categories_id' => 'required',
            'image' => 'required|image|max:3072|mimes:png,jpg,webp,jpeg'
        ]);

        $image = $request->file('image');
        $fileName = time()."-".$request->name.".".$image->getClientOriginalExtension();
        $image->storeAs('imgprd', $fileName,'public');

        $validate['image'] = $fileName;

        Product::create($validate);

        return redirect()->route('admin.productadmin')->with('success','Saved Data Succesfull');
    }

        public function delete(String $id){
        $id = $this->decryptId($id);

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->back()->with('success','Product has been deleted');
    }
    private function decryptId($id){
        try {
            return Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404);
        }
    }

    public function edit(String $id){

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e){
            return redirect()->back()->with('danger',$e->getMessage());
        }

        $data['product'] = Product::find($id);
        $data['category'] = Category::all();
        return view('admin.editpro',$data);

   }
   public function update(Request $request, string $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $validate = $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'categories_id' => 'required',
            'image' => 'required|image|max:3072|mimes:png,jpg,webp,jpeg'
        ]);

        $product = Product::find($id);

        if($request->hasFile('image')){
            if(Storage::exists('storage/imgprd'.$product->image)){
                Storage::delete('storage/imgprd'.$product->image);
            }

            $foto = $request->file('image');
            $filename = time().".".$foto->getClientOriginalExtension();
            $foto->storeAs('imgprd', $filename, 'public');

            $validate['image'] = $filename;
        }

        $product->update($validate);
        return redirect('/adminpro')->with('success', 'Data berhasil diubah');

}
public function search(Request $request)
{

    $search = $request->input('search');


    $data['product'] = Product::where('name', 'like', '%' . $search . '%')->orWhere('description', 'like', '%' . $search . '%')->get();
    $data['category'] = Category::all();

    return view('search', $data);
}
}
