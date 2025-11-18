<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PatientController extends Controller
{
  
    public function login(): View
    {
        return view('auth.login');
    }

    
    public function loginUser(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('patients.index'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',


        ]);
    }


    
    public function register(): View
    {
        return view('auth.register');
    }


    public function registerUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->intended(route('patients.index'));
    }

    // Added dashboard method to resolve BadMethodCallException
    public function dashboard(): View
    {
        return view('dashboard');
    }

   

   
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function patients(): View
    {
        $patients = Patient::latest()->get();
        return view('patients.index', ['patients' => $patients]);
    }

    public function createPatient(): View
    {
        return view('patients.create');
    }
    public function storePatient(Request $request): RedirectResponse
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email', // Assumes a 'patients' table
            'password' => 'required|string|min:6|confirmed',
        ]);

        Patient::create([
            'full_name' => $request->input('full_name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient added successfully.');
    }

    public function showPatient(Patient $patient): View
    {
        return view('patients.show', ['patient' => $patient]);
    }

    public function editPatient(Patient $patient): View
    {
        return view('patients.edit', ['patient' => $patient]);
    }

    public function updatePatient(Request $request, Patient $patient): RedirectResponse
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'password' => 'nullable|string|min:6',
        ]);

        $patient->full_name = $request->input('full_name');
        $patient->email = $request->input('email');

        if ($request->filled('password')) {
            $patient->password = Hash::make($request->input('password'));
        }

        $patient->save();

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    public function destroyPatient(Patient $patient): RedirectResponse
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }

}