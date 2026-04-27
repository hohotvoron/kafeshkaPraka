<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\LoginEmployeeRequest;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(StoreEmployeeRequest $request){
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        return Employee::create($data);
    }
    public function login(LoginEmployeeRequest $request){
        if(!Auth::attempt($request->only(['login', 'password']))){
            return response()->json([
                'message'=>'неправилен логин или пароль!',
                'uu'=>$request['login'],
                'ii'=>$request['password'],
            ],401);
        }
        $user = Auth::user();
        $token = $user->createToken('auth_token', [$user->group])->plainTextToken;
        return response()->json([
            'name'=>$user->name,
            'token'=>$token,
            'message'=>'вы успешный авторизованыый!',
            'вы'=>$user->group,
        ],201);
    }
    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message'=>'вы вышли из системы!',
        ]);
    }
    
}
