<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function create(){
        return view("admin.createmember");
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'number'=>'required|max:13',
            'address'=>'required|string',
            'image' => 'required|image|max:5096|mimes:png,jpg,webp,jpeg',
            'password' => 'required',
        ]);

        $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'level' => 'member',
            'password'=>bcrypt($request->password)
        ]);

        if($request->hasFile('image')){
            $image = $request->file('image');
            $filename = time() .'-'.$user->id.'.'. $image->getClientOriginalExtension();
            $image->storeAs('image', $filename, 'public');
        }
        else{
            $filename = '-';
        }
        Member::create([
            'name' => $request->name,
            'number' => $request->number,
            'address' => $request->address,
            'image' => $filename,
            'users_id' => $user->id
        ]);
        return redirect()->route('admin.memberadmin')->with('success','New Member Saved');
    }
    public function edit(String $id){

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e){
            return redirect()->back()->with('danger',$e->getMessage());
        }

        $data['member'] = Member::find($id);
        return view('admin.editmem',$data);

   }
   public function update(Request $request, string $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back()->with('danger', $e->getMessage());
        }

        $validate = $request->validate([
            'name' => 'required|max:50|string',
            'number' => 'required|min:12|numeric',
            'address' => 'required|string',
            'image' => 'image|mimes:png,jpg,jpeg,webp|max:5120'
        ]);

        $member = Member::find($id);

        if($request->hasFile('image')){
            if(Storage::exists('image/'.$member->image)){
                Storage::delete('image/'.$member->image);
            }

            $foto = $request->file('image');
            $filename = time().".".$foto->getClientOriginalExtension();
            $foto->storeAs('image', $filename, 'public');

            $validate['image'] = $filename;
        }

        $validate['users_id'] = '1';
        $member->update($validate);
        return redirect('/adminmember')->with('success', 'Data has been changed');

    }
    public function delete(String $id){
        $id = $this->decryptId($id);


        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->back()->with('succes','Product deleted succesfully');
    }

    private function decryptId($id){
        try {
            return Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404);
        }
    }
}
