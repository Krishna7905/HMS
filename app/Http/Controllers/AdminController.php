<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Bed;

class AdminController extends Controller
{
    public function login() {
        return view('admin.login');
    }

    public function authenticate(Request $request) {
        if ($request->username === 'admin' && $request->password === '12345') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }
        return back()->with('error', 'Invalid Username or Password');
    }

    public function dashboard() {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'You must login first.');
        }

        return view('admin.dashboard', [
            'patients' => Patient::count(),
            'doctors' => Doctor::count(),
            'medicines' => Medicine::count(),
            'beds' => Bed::count(),
        ]);
    }

    public function logout() {
        session()->forget('admin_logged_in');
        return redirect()->route('home');
    }
}
