<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\phone_code;
use App\Models\role_user;
use App\Models\role;
use Log;
use Symfony\Contracts\Service\Attribute\Required;

class UserController extends Controller
{
    public function createSignup(Request $request)
    {
        $request->validate([
            "phoneNumber" => ['required', "max:11"],
            "password" => ["required"]
        ], [
            "phoneNumber.required" => "شماره موبایل ضروری است",
            "phoneNumber.max" => "باید 11 کاراکتر باشد",
            "password.required" => "رمز ضروری می باشد"
        ]);

        $phoneNumber = $request->input("phoneNumber");
        $password = $request->input("password");
        $user = User::where("phoneNumber", $phoneNumber)->first();
        if ($user) {
            return redirect()->back()->with('message', 'این شماره تلفن قبلا استفاده شده');
        }
        if (!$user) {
            $user_id=User::insertGetId([
                'phoneNumber' => $phoneNumber,
                'password' => Hash::make($password)
            ]);
            role_user::create([
                'role_id'=>2,
                'user_id'=>$user_id
            ]);
            $user = User::where("phoneNumber", $phoneNumber)->first();
            Auth::login($user);
            return to_route('home');
        }
    }
    public function logOut()
    {
        Auth::logout();
        return to_route('home');
    }
    public function sendCode(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        if ($user) {
            return response()->json(false);
        }
        $code = rand(1000, 10000);
        phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
        $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
            'Content-Type: application/json'
        ]);
        $payload = [
            'code' => '7fvdx77gveizxqn',
            'attributes' => [
                'activation_code' => $code,
            ],
            'recipient' =>  $request->phoneNumber,
            'line_number' => '50002178584000',
            'number_format' => 'english'
        ];
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $response = curl_exec($ch);
        return response()->json(true);
    }
    public function sendLoginCode(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        if (!$user) {
            return response()->json(false);
        }
        $code = rand(1000, 10000);
        phone_code::upsert(['phoneNumber' => $request->phoneNumber, 'code' => $code], ['phoneNumber'], ['code']);
        $ch = curl_init('https://api.iranpayamak.com/ws/v1/sms/pattern');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Api-Key: M1MIQPQ9s85i6dxdzTeRGx9t87AtRQJlXNiu01e7awuQz94TkI',
            'Content-Type: application/json'
        ]);
        $payload = [
            'code' => '7fvdx77gveizxqn',
            'attributes' => [
                'activation_code' => $code,
            ],
            'recipient' =>  $request->phoneNumber,
            'line_number' => '50002178584000',
            'number_format' => 'english'
        ];
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        $response = curl_exec($ch);
        return response()->json(true);
    }
    public function CheckActivationCode(Request $request)
    {
        $phone = phone_code::where("phoneNumber", $request->phoneNumber)->first();
        if ($phone) {
            if ($phone->code == $request->code) {
                return response()->json(true);
            }
        }
        return response()->json(false);
    }
    public function loginPass(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();

        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                Auth::login($user);
                return response()->json(["type" => true]);
            }
            if (!Hash::check($request->password, $user->password)) {
                return response()->json(["message" => "رمز عبور اشتباه هست", "type" => false]);
            }
        }
        if (!$user) {
            return response()->json(["message" => "این کاربر ثبت نام نکرده لطفا ثبت نام کنید", "type" => false]);
        }
    }
    public function LoginUser(Request $request)
    {
        $user = User::where("phoneNumber", $request->phoneNumber)->first();
        Auth::login($user);
        return redirect('/');
    }
    public function loginCode(Request $request)
    {
        $user = phone_code::where("phoneNumber", $request->phoneNumber)->first();
        if ($user) {
            if ($user->code == $request->code) {
                return response()->json(true);
            }
            return response()->json(false);
        }
        return response()->json(false);
    }
    public function profile(){
        $user=Auth::user();
        return view('admin.user.profile' , ['user'=>$user]);
    }
    public function edit(User $user){
        $roles=role::all();
        return view('admin.user.edit' , ['user'=>$user , 'roles'=>$roles]);
    }
    public function update(User $user ,Request $request){
        $user->name=$request->name;
        $user->family=$request->family;
        $user->phoneNumber=$request->phoneNumber;
        if($request->password){
            $user->password=$request->password;
        }
        $user->save();
        return to_route('User.profile');
    }
}