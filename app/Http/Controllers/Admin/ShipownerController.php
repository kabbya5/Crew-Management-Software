<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Shipowner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ShipownerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180',

            'company' => 'required|string|max:180',

            'email' => 'required|email|max:180|unique:users,email',

            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+[1-9]\d{7,14}$/',
                'unique:users,phone',
            ],

            'country' => 'required|string|max:180',

            'password' => 'required|string|min:8|confirmed',

            'agree' => 'required|accepted',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'role' => 'shipowner',
            'password' => Hash::make($validated['password']),
        ]);

        $shipowner = Shipowner::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'company' => $validated['company'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'country' => $validated['country'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('shipowner.dashboard')
            ->with('success', 'Your Shipowner account has been created successfully.');
    }
}
