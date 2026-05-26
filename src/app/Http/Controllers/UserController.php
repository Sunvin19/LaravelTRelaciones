<?php

namespace App\Http\Controllers;

use App\Models\Adress;
use App\Models\Phone;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('phones', 'adresses')->get();
        return view('user.index', compact('users'));
    }
    function showPhone(String $phone)
    {
        // Find the user by phone number
        $phone = Phone::where('number', $phone)->first();
        if (!$phone) {
            return redirect()->route('users.index')->with('error', 'Phone number not found.');
        } else {
            $user = $phone->user;
            if (!$user) {
                return redirect()->route('users.index')->with('error', 'User not found.');
            } else {
                // Return the user details view
                return view('user.show', compact('user'));
            }
        }
    }
    function showAdress(String $adress)
    {
        // Find the user by Adress
        $adress = Adress::where('adress', $adress)->first();
        if (!$adress) {
            return redirect()->route('users.index')->with('error', 'Adress number not found.');
        } else {
            $user = $adress->user;
            if (!$user) {
                return redirect()->route('users.index')->with('error', 'User not found.');
            } else {
                // Return the user details view
                return view('user.show', compact('user'));
            }
        }
    }
}
