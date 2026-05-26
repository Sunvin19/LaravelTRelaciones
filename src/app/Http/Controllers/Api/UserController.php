<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Adress;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * La relacion 1 a 1 es singular a muchos es plural
     */
    public function index(): JsonResponse
    {
        return response()->json(UserResource::collection(
            User::with('phones','adresses')->get()
        ));
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function showPhone( String $phone): JsonResponse
    {
        $phone = Phone::where('number', $phone)->first();
        if (!$phone) {
            return response()->json([
                'status' => 'error',
                'message' => 'Phone number not found.'
            ], 404);
        } else {
            $user = $phone->user;
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.'
                ], 404);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'User found.',
                    'data' => new UserResource($user)
                ], 200);
            }
        }
    }

    public function showAdress( String $adress): JsonResponse
    {
        $adress = Adress::where('adress', $adress)->first();
        if (!$adress) {
            return response()->json([
                'status' => 'error',
                'message' => 'Adress not found.'
            ], 404);
        } else {
            $user = $adress->user;
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.'
                ], 404);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'User found.',
                    'data' => new UserResource($user)
                ], 200);
            }
        }
    }
        public function showPoblation( String $poblation): JsonResponse
    {
        $poblation = Adress::where('poblation', $poblation)->first();
        if (!$poblation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Poblation not found.'
            ], 404);
        } else {
            $user = $poblation->user;
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found.'
                ], 404);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'User found.',
                    'data' => new UserResource($user)
                ], 200);
            }
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
