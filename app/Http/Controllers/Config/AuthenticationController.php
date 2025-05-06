<?php

namespace App\Http\Controllers\Config;

use App\Http\Controllers\Controller;
use App\Helpers\ResponseHelper;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Mail\PasswordResetOtpMail;
use App\Models\UserDevice;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AuthenticationController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            $credentials = $request->validated();

            // Use the 'jwt' guard explicitly
            if ($token = auth('jwt')->attempt($credentials)) {
                return ResponseHelper::jsonResponse(200, 'Login successful', [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('jwt')->factory()->getTTL() * 60,
                ]);
            }

            $user = auth()->user();

            // Simpan data device
            UserDevice::create([
                'user_id' => $user->id,
                'firebase_id' => $request->device['firebase_id'],
                'device_imei' => $request->device['device_imei'],
                'device_name' => $request->device['device_name'],
                'device_os' => $request->device['device_os'],
                'device_platform' => $request->device['device_platform'],
                'app_version' => $request->device['app_version']
            ]);

            return ResponseHelper::jsonResponse(401, 'Invalid credentials', null);
        } catch (ValidationException $e) {
            $flattenedErrors = collect($e->errors())->flatten()->all();
            return ResponseHelper::jsonResponse(
                422,
                'Validation error',
                $flattenedErrors
            );
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(
                500,
                'Login failed',
                $e->getMessage()
            );
        }
    }

    public function register(RegisterRequest $request)
    {
        try {
            $validated = $request->validated();

            $user = User::create([
                'name'     => $validated['fullname'],
                'email'    => $validated['email'],
                'phone'    => $validated['phone'],
                'level_id'    => 2,
                'status'   => 1,
                'password' => Hash::make($validated['password']),
            ]);

            return ResponseHelper::jsonResponse(201, 'Register successful', $user);
        } catch (ValidationException $e) {
            return ResponseHelper::jsonResponse(
                422,
                'Validation error',
                $e->errors()
            );
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(
                500,
                'Registration failed',
                $e->getMessage()
            );
        }
    }

    public function forgotPassword(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email|exists:users,email']);

            $user = User::where('email', $request->email)->first();
            $otp = rand(100000, 999999);

            // Hapus OTP lama jika ada
            DB::table('password_resets')->where('email', $request->email)->delete();

            // Simpan OTP baru
            DB::table('password_resets')->insert([
                'email' => $request->email,
                'otp' => $otp,
                'expires_at' => now()->addMinutes(15),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Mail::to($user->email)->send(new PasswordResetOtpMail($otp));

            return ResponseHelper::jsonResponse(200, 'OTP sent to email');
        } catch (ValidationException $e) {
            return ResponseHelper::jsonResponse(422, 'Validation error', $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Failed to send OTP', $e->getMessage());
        }
    }

    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'otp' => 'required|numeric'
            ]);

            $passwordReset = DB::table('password_resets')
                ->where('email', $request->email)
                ->where('otp', $request->otp)
                ->first();

            if (!$passwordReset) {
                return ResponseHelper::jsonResponse(401, 'OTP tidak valid');
            }

            if (now()->isAfter($passwordReset->expires_at)) {
                DB::table('password_resets')->where('email', $request->email)->delete();
                return ResponseHelper::jsonResponse(401, 'OTP sudah kadaluarsa');
            }

            // Generate token untuk reset password
            $token = Str::random(60);
            
            // Update token di database
            DB::table('password_resets')
                ->where('email', $request->email)
                ->update([
                    'otp' => $token,
                    'expires_at' => now()->addMinutes(15),
                    'updated_at' => now()
                ]);

            return ResponseHelper::jsonResponse(200, 'OTP terverifikasi', ['token' => $token]);
        } catch (ValidationException $e) {
            return ResponseHelper::jsonResponse(422, 'Validation error', $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Gagal memverifikasi OTP', $e->getMessage());
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'token' => 'required',
                'password' => 'required|min:6'
            ]);

            $passwordReset = DB::table('password_resets')
                ->where('email', $request->email)
                ->where('otp', $request->token)
                ->first();

            if (!$passwordReset || now()->isAfter($passwordReset->expires_at)) {
                return ResponseHelper::jsonResponse(401, 'Token tidak valid atau sudah kadaluarsa');
            }

            $user = User::where('email', $request->email)->first();
            $user->password = Hash::make($request->password);
            $user->save();

            // Hapus data reset password
            DB::table('password_resets')->where('email', $request->email)->delete();

            return ResponseHelper::jsonResponse(200, 'Password berhasil direset');
        } catch (ValidationException $e) {
            return ResponseHelper::jsonResponse(422, 'Validation error', $e->errors());
        } catch (\Exception $e) {
            return ResponseHelper::jsonResponse(500, 'Gagal reset password', $e->getMessage());
        }
    }
}
