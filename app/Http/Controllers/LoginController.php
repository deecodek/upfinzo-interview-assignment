<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class LoginController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            return view('auth.login');
        } catch (Throwable $e) {
            Log::error('Failed to load login form', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            abort(500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LoginRequest $request)
    {
        try {
            $validated = $request->validated();

            $loggedIn = $this->authService->login(
                $validated['username'],
                $validated['password']
            );

            if (! $loggedIn) {
                Log::warning('Failed login attempt', [
                    'username' => $validated['username'],
                ]);

                return back()->withErrors([
                    'username' => 'Invalid username or password.',
                ])->onlyInput('username');
            }

            Log::info('User logged in successfully', [
                'username' => $validated['username'],
            ]);

            return redirect()->route('loan-details.index');

        } catch (Throwable $e) {
            Log::error('Login error', [
                'username' => $request->input('username'),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->withErrors([
                'username' => 'Something went wrong. Please try again.',
            ])->onlyInput('username');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return view('auth.login');
    }
}
