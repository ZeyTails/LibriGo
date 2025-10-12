<?php

namespace App\Http\Controllers\Auth;
use App\Models\Teacher;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Enums\DepartmentEnum;
use App\Enums\SpecializationEnum;
use App\Enums\LevelEnum;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Jobs\SendEmailVerification;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
    // On passe des tableaux de strings à la vue (pas les cases)
        $departments     = array_column(DepartmentEnum::cases(), 'value');
        $specializations = array_column(SpecializationEnum::cases(), 'value');
        $levels          = array_column(LevelEnum::cases(), 'value');

        return view('auth.register', compact('departments', 'specializations', 'levels'));

    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $depValues  = implode(',', array_column(DepartmentEnum::cases(), 'value'));
        $specValues = implode(',', array_column(SpecializationEnum::cases(), 'value'));
        $lvlValues  = implode(',', array_column(LevelEnum::cases(), 'value'));

        $validated = $request->validate([
            'first_name' => ['required','string','max:50'],
            'last_name'  => ['required','string','max:50'],
            'username'   => ['required','string','max:50','unique:users,username'],
            'email'      => ['required','string','email','max:100','unique:users,email'],
            'phone'      => ['nullable','string','max:20'],
            'gender'     => ['nullable','in:Male,Female'],
            'password'   => ['required','confirmed', Rules\Password::defaults()],
            'role'       => ['required','in:Student,Teacher'],

            // Student
            'major'      => [Rule::requiredIf(fn()=>$request->role==='Student'), 'in:'.$depValues],
            'level'      => [Rule::requiredIf(fn()=>$request->role==='Student'), 'in:'.$lvlValues],

            // Teacher
            'departments'       => [Rule::requiredIf(fn()=> $request->role==='Teacher'),'array','min:1'],
            'departments.*'     => ['in:'.$depValues],
            'specializations'   => [Rule::requiredIf(fn()=> $request->role==='Teacher'),'array','min:1'],
            'specializations.*' => ['in:'.$specValues],
        ]);

        // Création user
        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'username'   => $validated['username'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'gender'     => $validated['gender'] ?? null,
            'password'   => Hash::make($validated['password']),
            'role'       => $validated['role'],
            'status'     => 'offline',
        ]);

        if ($user->role === 'Student') {
            $user->student()->create([
                'major' => $validated['major'],
                'level' => $validated['level'],
            ]);
        } else {
        $departments     = array_values(array_map('trim', (array) $request->input('departments', [])));
        $specializations = array_values(array_map('trim', (array) $request->input('specializations', [])));

        // DEBUG 1x si besoin
        // dd(['departments'=>$departments, 'specializations'=>$specializations]);

        $teacher = new Teacher();
        $teacher->user_id = $user->id;
        $teacher->departments = $departments;       // ← array (cast JSON)
        $teacher->specializations = $specializations; // ← array (cast JSON)
        $teacher->save();
        }
        event(new Registered($user));
        // Envoi asynchrone de l'email de confirmation de compte
        SendEmailVerification::dispatch($user->id);

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
