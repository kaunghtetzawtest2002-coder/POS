<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminDashboard extends Controller
{
    public function dashboard(){
        $userCount = User::where('role','user')->count();
        $adminCount = User::whereIn('role',['admin','superadmin'])->count();
        $penSucCount = Order::whereIn('status',['penging','success'])->count();
        $rejectCount = Order::where('status','rejected')->count();


        return view("admin.dashboard.home",compact('userCount','adminCount','penSucCount','rejectCount'));
    }

    public function createAdminPage() {
        return view('admin.profile.createAdmin');
    }

    public function createAdmin(Request $request) {
        $this->adminDataValidation($request);
        $data = $this->getAdminData($request);

        User::create($data);
        return back()->with('success' , 'Admin Created successfully');



    }
    public function List($accountType) {
        $accountData = User::select('id','name','email','address','created_at','phone','role','provider');

        if($accountType == 'admin'){
            $accountData = $accountData->whereIn('role',['admin','superadmin']);
        }else if($accountType == 'user'){
            $accountData = $accountData->where('role','user');
        }


        if (request('searchKey')) {
            $key         = request('searchKey');
            $accountData -> where(function ($query) use ($key){
                // $query->orWhere("name", "like", "%" . $key . "%");
                // $query->orWhere("email", "like", "%" . $key . "%");
                // $query->orWhere("address", "like", "%" . $key . "%");
                // $query->orWhere("phone", "like", "%" . $key . "%");

                $query->whereAny(["name","email","address","phone"],"like", "%". $key ."%");
            });
        }

        $accountData = $accountData->orderByDesc('created_at')->get();


        return view($accountType == 'admin' ? 'admin.profile.adminList' : 'admin.profile.userList',compact('accountData'));
    }

    public function detail($id){
        $adminData = User::find($id);

        return view('admin.profile.adminDetail',compact('adminData'));
    }

    public function delete($id){
        User::destroy($id);
        return back();
    }



    private function getAdminData($request){
        return  [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'provider' => 'simple'
        ];
    }

    private function adminDataValidation($request) {
        $rules = [
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:8',
            'confirmPassword' => 'required|same:password'

        ];

        $request->validate($rules);
    }
}
