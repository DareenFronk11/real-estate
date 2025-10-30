<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Validator;

class AuthController extends BaseController
{
    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6',
        'phone' => 'nullable|string|max:15',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 422);
    }

    $input = $request->all();
    $input['password'] = Hash::make($input['password']);
    $user = User::create($input);

    // Create a personal access token
    $success['token'] = $user->createToken('qwertyuiop')->accessToken;
    $success['name'] = $user->name;
    $success['user_id'] = $user->id;
    $success['email'] = $user->email;
    $success['phone'] = $user->phone;

    return response()->json(['success' => $success], 200);
}

    public function login (Request $request)
    {
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $user = Auth::user();
            $success['token'] = $user->createToken('qwertyuiop')->accessToken;
            $success['name'] = $user->name;
            $success['user_id'] = $user->id;
            $success['email'] = $user->email;
            $success['phone'] = $user->phone;
            return $this->sendResponse($success , 'User login successfully');
        }

        else{
            return $this->sendError('unauthorised' , ['error' , 'unauthorised']);
        }
    }


    public function logout(Request $request)
    {
        $request->user()->token()->revoke();
        return response()->json(['message'=>'successfully logged out']);
    }
}
