<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Stmt\Catch_;

class CategoryController extends Controller
{
    public function create(){
        $data['category'] = Category::all();
        return view('admin.createcat', $data);
    }
    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required|string|max:50',
            'image' => 'required|image|max:3072|mimes:png,jpg,webp,jpeg'
        ]);

        $image = $request->file('image');
        $fileName = time()."-".$request->name.".".$image->getClientOriginalExtension();
        $image->storeAs('category', $fileName, 'public');

        $validate['image'] = $fileName;

        Category::create($validate);

        return redirect()->route('admin.categoryadmin')->with('success','Saved Data Succesfull');
    }
    public function delete(String $id){
        $id = $this->decryptId($id);

        $category = Category::findOrFail($id);
        $category->delete();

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

        $data['category'] = Category::find($id);
        return view('admin.editcat',$data);

   }
   public function update(Request $request, string $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $validate = $request->validate([
            'name' => 'required|max:50|string',
            'image' => 'image|mimes:png,jpg,jpeg,webp|max:5120'
        ]);

        $category = Category::find($id);

        if($request->hasFile('image')){
            if(Storage::exists('storage/category'.$category->image)){
                Storage::delete('storage/category'.$category->image);
            }

            $foto = $request->file('image');
            $filename = time().".".$foto->getClientOriginalExtension();
            $foto->storeAs('category', $filename, 'public');

            $validate['image'] = $filename;
        }

        $category->update($validate);
        return redirect('/admincat')->with('success', 'Data berhasil diubah');

}
}
