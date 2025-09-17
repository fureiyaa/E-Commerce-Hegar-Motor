<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index(){
        $data['member']= Auth::user()->member;
        $data['user']= Auth::user();
        return view('profil',$data);
    }
    public function edit(String $id)
{
    try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e){
            return redirect()->back()->with('danger',$e->getMessage());
        }
    $data['user'] = Auth::user();
    $data['member'] = Auth::user()->member;
    return view('editprof', $data);
}
public function update(Request $request, $id)
{
    try {
    $id = Crypt::decrypt($id);
} catch (DecryptException $e) {
    return redirect()->back()->with('danger', $e->getMessage());
}

$validate = $request->validate([
    'name' => 'required|max:50|string',
    'number' => 'required|min:12|numeric',
    'address' => 'required|string',
    'image' => 'image|mimes:png,jpg,jpeg,webp|max:5120',
]);

$member = Member::find($id);
if ($request->hasFile('image')) {
    if (Storage::exists('image/' . $member->image)) {
        Storage::delete('image/' . $member->image);
    }

    $foto = $request->file('image');
    $filename = time() . "." . $foto->getClientOriginalExtension();
    $foto->storeAs('image', $filename, 'public');

    $validate['image'] = $filename;
}

$validate['users_id'] = '1';
$member->update($validate);
return redirect('/profil')->with('success', 'Data berhasil diperbarui');

}
}
