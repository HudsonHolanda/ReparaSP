<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Agent;

class AgentAuthController extends Controller
{
    public function page()
    {
        return view('web/agent-login');
    }

    public function registerOrLogin(Request $request)
    {
        if ($request->has('register')) {
            // Cadastro
            $request->validate([
                'name' => 'required|min:3',
                'email' => 'required|email|unique:agents,email',
                'password' => 'required|min:6',
            ]);

            $agent = Agent::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Auth::guard('agent')->login($agent);
            return redirect()->route('dashboard');
        }

        // Login
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('agent')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Credenciais incorretas.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('agent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('agent.page');
    }
}
