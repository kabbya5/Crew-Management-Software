<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AgencyController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180',
            'company' => 'required|string|max:180',
            'licence' => 'required|string|max:100',
            'email' => 'required|email|max:180',
            'phone' => 'required|string|max:30',
            'country' => 'required|string|max:180',
            'agree' => 'required|accepted',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'role' => 'agent',
            'password' => Hash::make($validated['password']),
        ]);

        Agency::create([
            'name' => $validated['name'],
            'company' => $validated['company'],
            'licence' => $validated['licence'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'country' => $validated['country'],
            'user_id' => $user->id,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('agency.dashboard')
            ->with('success', 'Agency registration submitted successfully. Your account is pending review.');
    }
}
