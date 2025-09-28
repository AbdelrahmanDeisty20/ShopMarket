<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\phnoNumberRequest;
use App\Http\Requests\RegisterReauest;
use App\Http\Requests\RegisterRequest;
use App\Models\Otp;
use App\Models\User;
use App\Services\TwilioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    protected $sms;

    public function __construct(TwilioService $sms)
    {
        $this->sms = $sms;
    }
    public function register()
    {
        return view('web.register');
    }
    public function sendRegister(RegisterRequest $request)
    {
        $users = User::create($request->validated());
        $users->is_admin = false;
        
        return response()->json([
            'message' => __('Registered successfully')
        ]);
    }
    public function login()
    {
        return view('web.login');
    }
    public function sendLogin(LoginRequest $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => __('Login successful'),
            ]);
        }

        return response()->json([
            'message' => __('Invalid credentials'),
        ], 401);
    }
    public function logout(Request $request)
    {
        Auth::logout(); // تسجيل خروج المستخدم الحالي

        $request->session()->invalidate(); // مسح السيشن القديم
        $request->session()->regenerateToken(); // تجديد CSRF token

        // لو هترجع رد Json (لو بتتعامل Ajax)
        if ($request->ajax()) {
            return response()->json([
                'message' => __('تم تسجيل الخروج بنجاح')
            ]);
        }

        // لو عايز ترجع مباشرة للـ Home
        return redirect()->route('web.home');
    }
    public function profile()
    {
        $user = Auth::user();
        return view('web.profile', compact('user'));
    }
    public function profileUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'min:6', 'confirmed'], // لازم تبقى new_password + new_password_confirmation
        ]);

        $user = Auth::user();

        // التحقق من الباسورد الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => __('كلمة المرور الحالية غير صحيحة')
            ], 422);
        }

        // تحديث الباسورد
        $user->update([
            $request->all()
        ]);

        return response()->json([
            'message' => __('تم تغيير كلمة المرور بنجاح'),
        ]);
    }
    public function phoneNumber()
    {
        return view('web.phone');
    }
    public function SendPhone(phnoNumberRequest $request)
    {
        $validated = $request->validated();

        $user = User::where('phone', $validated['phone'])->first();
        if (!$user) {
            return response()->json(["message" => __("الرقم غير موجود")], 404);
        };
        // $key = 'send-otp:' . $user->id;
        // if (RateLimiter::tooManyAttempts($key, 3)) {
        //     return response()->json(['message' => 'محاولات كثيرة، حاول بعد فترة.'], 429);
        // }
        // RateLimiter::hit($key, 600);
        $code = random_int(100000, 999999);
        $codeHash = Hash::make((string)$code);
        $expiresAt = now()->addMinutes(10);

        Otp::create([
            'phone' => $user->phone,
            'code' => $codeHash,
            'expires_at' => $expiresAt,
        ]);

        $body = "كود التحقق: {$code} - صالح 10 دقائق.";
        $this->sms->sendSms($user->phone, $body);

        return redirect()->route('web.changePassword');
    }
    public function changePass()
    {
        return view('web.change-pass');
    }
    public function sendCode(Request $request)
    {
        $validator = validator()->make($request->all(), [
            "code" => "required",
        ]);

        if ($validator->fails()) {
            return response()->json([
                "status" => 0,
                "message" => $validator->errors()->first()
            ]);
        }

        // هات آخر كود صالح لنفس الرقم
        $otp = Otp::where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp || !Hash::check($request->code, $otp->code)) {
            return response()->json([
                'status' => 0,
                'message' => 'الكود غير صالح أو منتهي.'
            ], 422);
        }

        $otp->update(['is_used' => true]);

        return response()->json(["message" => __('تم التحقق بنجاح'),"phone"   => $otp->phone
        ]);
    }
    public function resetPassword(Request $request)
    {
        $validator = validator()->make($request->all(),[
            "password"=>'required|confirmed',
            "phone"=>"required|exists:users,phone"
        ]);
        if($validator->fails())
        {
            return response()->json(["status"=>0,'message'=>__('هذا الحقل مطلوب ')]);
        }
        $user= User::where('phone',$request->phone)->first();
        $user->update([
            "password"=>$request->password
        ]);
        return response()->json(["status"=>1,"message"=>__('تم تغيير كلمة المرور بنجاح.')]);
    }
}
