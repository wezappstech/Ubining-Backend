<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Resources\Admin\AdminAuthResource;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function Login(LoginRequest $request)
    {


        $admin = Admin::where('email', $request->email)->first();

        if (! $admin || ! Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }



        return $this->TokenGenerate($admin, $request);
    }


    public function TokenGenerate(Admin $admin, Request $request)
    {

        $token = $admin->createToken('admin-token');
        $token->accessToken->forceFill([
            'user_agent' => $request->header('User-Agent'),
            'ip_address' => $request->ip(),
        ])->save();
        // return (new AuthResource($admin))
        //         ->additional(['meta' => [
        //             'admin-token' => $token,
        //             'token_type' => 'Bearer',
        //         ]]);

        return AdminAuthResource::make([
            'user' => [
                'name' => $admin->name,
                'email' => $admin->email,
                'phone' => $admin->phone,
            ],
            'token' => $token->plainTextToken
        ]);
    }


    public function logout(Request $request)
    {

        $request->user()->tokens()->delete();

        return response()->json([
            'status' => 200,
            'message' => 'successfully logout'
        ]);
    }

    public function me(Request $request)
    {

        return AdminAuthResource::make($request->user());
    }
}
