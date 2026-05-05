<?php
namespace App\http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\http\Controllers\controller;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
public function showLogin() {
return view('Auth.login');
}
public function showRegister() {
return view('Auth.register');
}

public function register(Request $request) {

$request->validate([
    'email'=>'required|unique:users'
 ]);

$data = $request ->all();

// $UserExist = User::where('email', $request->email)->exists();
// if($UserExist){
//     return back()->with('error','Cet utilisateur existe deja');
// }

$user = User::create([
'name' => $request->name,
'email' => $request->email,
'password' => Hash::make($request->password),
]);

return redirect('/login')->with('error','Compte crée avec succes');

Auth::login($user);
return redirect('/dashboard');
}
public function login(Request $request) {
if (Auth::attempt($request->only('email','password'))) {
return redirect('/dashboard');
}
return back()->with('error','Identifiants incorrects');
}
public function logout() {
Auth::logout();
return redirect('/');
}
}
