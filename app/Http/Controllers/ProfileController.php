<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function editProfile() {
        return view("admin.profile.edit");
    }

    public function updateProfile(Request $request) {
        $this->profileValidation($request);
        $profileData = $this->getProfileData($request);

        if($request->hasFile('image')){

            if(Auth::user()->profile != null){
                if(file_exists(public_path('profileImg/'.Auth::user()->profile))){
                    unlink(public_path('profileImg/'.Auth::user()->profile));
                }
            }

            $newImg = uniqid()."_". $request->file('image') ->getClientOriginalName();
            $request->image->move(public_path('profileImg/'),$newImg);

            $profileData['profile'] = $newImg;
        }

        User::where('id',Auth::user()->id)->update($profileData);
        return back();

    }
    public function passwordChangePage() {
        return view('admin.profile.passwordChange');
    }

    public function passwordChange(Request $request){
        $userRegisterPassword = Auth::user()->password;

        if(Hash::check( $request->oldPassword, $userRegisterPassword)){
            $this->passwordValidation($request);

            User::where('id',Auth::user()->id)->update([
                'password' => Hash::make($request->newPassword),
            ]);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return to_route('login');

        }else{
            return back()->with('fail','Fail to match Registered password');
        };



    }

    private function getProfileData($request) {
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,

        ];
    }




    private function passwordValidation($request) {
        $request ->validate([
            'oldPassword' => ['required','min:8'],
            'newPassword' => ['required','min:8'],
            "confirmPassword" => "required|min:8|same:newPassword"
        ]);
    }

    private function profileValidation($request) {
        $rules = [
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ];

        $request -> validate($rules);
    }
}
