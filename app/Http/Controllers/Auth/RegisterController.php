<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Crew;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => [
                'required',
                'string',
                'max:180',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:180',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+[1-9]\d{7,14}$/',
                'unique:users,phone',
            ],

            'country' => [
                'required',
                'string',
                'max:180',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'consent' => [
                'required',
                'accepted',
            ],
        ], [
            'name.required' => 'Full name is required.',

            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',

            'phone.required' => 'WhatsApp/mobile number is required.',
            'phone.regex' => 'Please enter a valid international phone number.',
            'phone.unique' => 'This phone number is already registered.',

            'country.required' => 'Country is required.',

            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',

            'consent.accepted' => 'You must agree before creating an account.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return User
     */
    protected function create(array $data)
    {

        $user =  User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'country' => $data['country'],
            'password' => Hash::make($data['password']),
        ]);

        $crewId = DB::transaction(function () {

            $lastCrew = Crew::orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $nextNumber = 1;

            if ($lastCrew && preg_match('/(\d+)$/', $lastCrew->crew_id, $matches)) {
                $nextNumber = (int) $matches[1] + 1;
            }

            return 'CR-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        });

        Crew::create([
            'user_id' => $user->id,
            'crew_id' => $crewId,
            'full_name' => $user->name,
            'nationality' => $data['country'],
            'mobile' => $data['phone'],
            'email' => $data['email'],
        ]);

        return $user;
    }
}
