<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Shipowner;
use App\Models\User;
use App\Services\Tenancy\TenantDefaults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegistrationController extends Controller
{
  public function shipowner(Request $request)
  {
    return $this->register($request, 'shipowner');
  }
  public function agency(Request $request)
  {
    return $this->register($request, 'agency');
  }

  private function register(Request $request, string $type)
  {

    abort_if(Auth::check(), 403, 'Sign out before registering a new company.');

    $data = $request->validate([
      'name' => ['required', 'string', 'max:180'],
      'company' => ['required', 'string', 'max:180'],
      'email' => ['required', 'email', 'max:180', 'unique:users,email'],
      'phone' => ['required', 'string', 'max:30', 'regex:/^\+[1-9]\d{7,14}$/', 'unique:users,phone'],
      'country' => ['required', 'string', 'max:180'],
      'licence' => $type === 'agency' ? ['required', 'file','mimes:jpg,jpeg,png,pdf', 'max:5120'] : ['nullable', 'string', 'max:100'],
      'password' => ['required', 'confirmed', Password::min(8)],
      'agree' => ['required', 'accepted']
    ]);

    [$user, $org] = DB::transaction(function () use ($data, $type, $request) {
      $user = User::create([
        'name' => $data['name'],
        'phone' => $data['phone'],
        'email' => $data['email'],
        'country' => $data['country'],
        'role' => $type === 'agency' ? 'agent' : 'shipowner',
        'password' => Hash::make($data['password'])
      ]);

      $common = [
        'name' => $data['name'],
        'company' => $data['company'],
        'phone' => $data['phone'],
        'email' => $data['email'],
        'country' => $data['country'],
        'user_id' => $user->id
      ];

      $licencePath = null; 

      if ($request->hasFile('licence')) {

          $file = $request->file('licence');

          $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

          $file->move(public_path('licence'), $fileName);

          $licencePath = 'licence/' . $fileName;
      }

      $org = $type === 'agency'
        ? Agency::create($common + ['licence' => $licencePath, 'status' => 'pending'])
        : Shipowner::create($common + ['name' => $data['name'], 'approval_status' => 'pending']);
      TenantDefaults::initialize($type, $org->id);
      return [$user, $org];
    });

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->route($type . '.dashboard')->with('success', 'Registration submitted. Company verification is pending Super Admin approval.');
  }
}
