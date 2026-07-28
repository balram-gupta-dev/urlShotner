<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\invitation;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $data = Invitation::where('token', $request->token)->where('is_active', 1)->first();
        if (!$data) {
            return view('invalidInvite');
        }
        return view('auth.register', compact('data'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $data = Invitation::where('token', $request->token)->where('is_active', 1)->first();
         if (!$data) {
            return view('invalidInvite');
        }
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class,'in:'.$data->email],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'company_name' => ['required', 'string', 'max:255', 'in:'.$data->company],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $data->email,
            'password' => Hash::make($request->password),
            'company_name' => $data->company,
            'role' => $data->role,
        ]);

        $data->is_active = 0;
        $data->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
