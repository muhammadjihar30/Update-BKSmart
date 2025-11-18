<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        try {
            // Validasi input
            $credentials = $request->validate([
                'email' => 'required|email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'password' => 'required|string',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.regex' => 'Format email tidak valid. Gunakan format email yang benar seperti: contoh@email.com',
                'password.required' => 'Password wajib diisi.',
            ]);

            $remember = $request->has('remember');
            $email = $credentials['email'];

            // Check cache for failed login attempts (rate limiting)
            $cacheKey = 'login_attempts_' . md5($email . $request->ip());
            $attempts = 0;
            try {
                $attempts = Cache::get($cacheKey, 0);
            } catch (\Exception $e) {
                // If cache fails, continue without rate limiting
                Log::warning('Cache error in login rate limiting: ' . $e->getMessage());
            }
            
            if ($attempts >= 5) {
                return back()->withErrors([
                    'email' => 'Terlalu banyak percobaan login. Silakan coba lagi setelah beberapa menit.',
                ])->onlyInput('email');
            }

            // Attempt authentication
            try {
                if (Auth::attempt($credentials, $remember)) {
                    $request->session()->regenerate();
                    
                    // Clear failed login attempts cache on success
                    try {
                        Cache::forget($cacheKey);
                    } catch (\Exception $e) {
                        Log::warning('Failed to clear login attempts cache: ' . $e->getMessage());
                    }
                    
                    // Update last login
                    try {
                        $user = Auth::user();
                        $user->last_login = now();
                        $user->save();
                        
                        // Cache user data for faster access
                        try {
                            $userCacheKey = 'user_' . $user->id;
                            Cache::put($userCacheKey, [
                                'id' => $user->id,
                                'username' => $user->username,
                                'email' => $user->email,
                                'role' => $user->role,
                                'is_active' => $user->is_active,
                            ], now()->addMinutes(30));
                            
                            // Cache user role for authorization checks
                            Cache::put('user_role_' . $user->id, $user->role, now()->addMinutes(30));
                        } catch (\Exception $cacheError) {
                            // Log cache error but don't fail login
                            Log::warning('Failed to cache user data: ' . $cacheError->getMessage());
                        }
                        
                    } catch (\Exception $e) {
                        // Log error but don't fail login
                        Log::warning('Failed to update last login: ' . $e->getMessage(), [
                            'user_id' => Auth::id(),
                            'error' => $e->getTraceAsString()
                        ]);
                    }

                    return $this->redirectToDashboard();
                }
            } catch (\Illuminate\Auth\AuthenticationException $e) {
                Log::warning('Authentication exception: ' . $e->getMessage(), [
                    'email' => $email,
                    'ip' => $request->ip()
                ]);
            } catch (\Exception $e) {
                Log::error('Auth attempt error: ' . $e->getMessage(), [
                    'email' => $email,
                    'ip' => $request->ip(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            // Increment failed login attempts
            try {
                Cache::put($cacheKey, $attempts + 1, now()->addMinutes(15));
            } catch (\Exception $e) {
                // If cache fails, continue without rate limiting
                Log::warning('Failed to cache login attempts: ' . $e->getMessage());
            }

            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Auth\AuthenticationException $e) {
            Log::error('Authentication exception in login: ' . $e->getMessage(), [
                'email' => $request->email ?? 'unknown',
                'ip' => $request->ip()
            ]);
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat proses autentikasi. Silakan coba lagi.',
            ])->withInput();
        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage(), [
                'email' => $request->email ?? 'unknown',
                'ip' => $request->ip(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat proses login. Silakan coba lagi.',
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        try {
            $userId = Auth::id();
            
            // Clear user cache on logout
            if ($userId) {
                try {
                    Cache::forget('user_' . $userId);
                    Cache::forget('user_role_' . $userId);
                } catch (\Exception $e) {
                    Log::warning('Failed to clear user cache on logout: ' . $e->getMessage());
                }
            }
            
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('success', 'Anda telah logout.');
        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Still logout even if cache clearing fails
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')->with('success', 'Anda telah logout.');
        }
    }

    private function redirectToDashboard()
    {
        $user = Auth::user();
        
        return match($user->role) {
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru_bk' => redirect()->route('guru.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect('/'),
        };
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'username' => 'required|string|max:50|unique:users|regex:/^[a-zA-Z0-9_]+$/',
                'email' => 'required|string|email|max:100|unique:users|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'password' => ['required', 'string', 'min:6', 'confirmed', 'regex:/^(?=(?:.*[a-zA-Z]){2}).+$/'],
                'nis' => 'required|string|max:20|unique:siswa|regex:/^[0-9]+$/',
                'nama_lengkap' => 'required|string|max:100|regex:/^[a-zA-Z\s]+$/',
                'kelas' => 'required|in:10,11,12',
                'jenis_kelamin' => 'required|in:L,P',
                'phone_number' => 'nullable|string|max:20|regex:/^08[0-9]{8,11}$/',
            ], [
                'username.required' => 'Username wajib diisi.',
                'username.unique' => 'Username sudah digunakan.',
                'username.regex' => 'Username hanya boleh berisi huruf, angka, dan underscore.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'email.regex' => 'Format email tidak valid. Gunakan format email yang benar seperti: contoh@email.com',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.regex' => 'Password harus mengandung minimal 2 huruf (tidak boleh hanya angka).',
                'nis.required' => 'NIS wajib diisi.',
                'nis.unique' => 'NIS sudah terdaftar.',
                'nis.regex' => 'NIS hanya boleh berisi angka.',
                'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
                'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi.',
                'kelas.required' => 'Kelas wajib dipilih.',
                'kelas.in' => 'Kelas harus dipilih dari pilihan yang tersedia (10, 11, atau 12).',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'jenis_kelamin.in' => 'Jenis kelamin harus dipilih (L atau P).',
                'phone_number.regex' => 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit angka.',
            ]);

            // Create user
            $user = User::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'siswa',
                'phone_number' => $validated['phone_number'] ?? null,
                'is_active' => true,
            ]);

            // Create siswa profile
            $user->siswa()->create([
                'nis' => $validated['nis'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'kelas' => $validated['kelas'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
            ]);

            DB::commit();

            Auth::login($user);

            return redirect()->route('siswa.dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Registration error: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat proses registrasi. Silakan coba lagi atau hubungi administrator.',
            ])->withInput();
        }
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.regex' => 'Format email tidak valid. Gunakan format email yang benar seperti: contoh@email.com',
            ]);

            // Check if user exists
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.'])->withInput();
            }

            // Generate reset token
            $token = Str::random(64);
            
            // Store token in database
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'email' => $request->email,
                    'token' => Hash::make($token),
                    'created_at' => now()
                ]
            );

            // Send email (simplified for demo - in production use proper mail service)
            $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);
            
            // For demo purposes, we'll just show the reset URL
            // In production, you would send this via email
            return back()->with('success', 'Link reset password telah dikirim ke email Anda. 
                <br><br><strong>Demo URL:</strong> <a href="' . $resetUrl . '" target="_blank">' . $resetUrl . '</a>');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Send reset link error: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Terjadi kesalahan saat mengirim link reset password. Silakan coba lagi.',
            ])->withInput();
        }
    }

    public function showResetPasswordForm(Request $request, $token = null)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'token' => 'required|string',
                'email' => 'required|email|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'password' => ['required', 'string', 'min:6', 'confirmed', 'regex:/^(?=(?:.*[a-zA-Z]){2}).+$/'],
            ], [
                'token.required' => 'Token wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.regex' => 'Format email tidak valid. Gunakan format email yang benar seperti: contoh@email.com',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak cocok.',
                'password.regex' => 'Password harus mengandung minimal 2 huruf (tidak boleh hanya angka).',
            ]);

            // Check if token exists and is valid
            $passwordReset = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$passwordReset || !Hash::check($request->token, $passwordReset->token)) {
                return back()->withErrors(['token' => 'Token reset password tidak valid atau sudah kadaluarsa.'])->withInput();
            }

            // Check if token is not older than 1 hour
            if (now()->diffInMinutes($passwordReset->created_at) > 60) {
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();
                return back()->withErrors(['token' => 'Token reset password sudah kadaluarsa. Silakan request ulang.'])->withInput();
            }

            // Update user password
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return back()->withErrors(['email' => 'User tidak ditemukan.'])->withInput();
            }

            $user->password = Hash::make($request->password);
            $user->save();

            // Delete the token
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            DB::commit();

            return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Reset password error: ' . $e->getMessage());
            return back()->withErrors([
                'error' => 'Terjadi kesalahan saat reset password. Silakan coba lagi.',
            ])->withInput();
        }
    }
}

