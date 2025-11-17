<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\LoginUserRequest;;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    // Register
    public function register(StoreUserRequest $request) {
        $data= $request->validated();
        $user=User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password' => bcrypt($data['password']),
        ] );

       $token =$user->createToken('api_token')->plainTextToken;
       return response()->json([
        'message'=>'create new account',
        'user' => $user,
        'token' => $token,
       ],201);
    }


    //login
       public function login(LoginUserRequest $request){
          $data=$request->validated();
          $user=User::where('email',$data['email'])->first();
          if(!$user || !Hash::check($data['password'],$user->password))
              return response()->json(['message' => 'No Authuntication'], 401);

         $token = $user->createToken('api_token')->plainTextToken;
         return response()->json([
            'message' => 'you have logged in successfully',
            'user' => $user,
            'token' => $token,
        ]);
       }

     

       //logout
       public function logout(Request $request){
        $request->user()->tokens()->delete();
        return Response()->json([
            'message'=>'user logout'
        ]);
       }
}
