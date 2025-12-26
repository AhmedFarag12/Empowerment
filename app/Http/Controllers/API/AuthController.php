<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use App\Models\Client;
use App\Mail\SignupCode;
use App\Mail\ForgetPassword;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Requests\API\RegisterClient;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\SubscriptionsResource;
use App\Http\Requests\API\UpdateProfileRequest;
use App\Http\Requests\API\SocialLoginRequest;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $validator = Validator::make(request()->all(), [
            'email'         => 'required|string',
            'password'      => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'   => 'failed',
                'message'  => $validator->errors()->first()
            ], 422);
        }

        $credentials = request(['email', 'password']);

        if (!$token = auth('client')->attempt($credentials)) {
            return response()->json([
                'status'     => 'failed',
                'message'    => __('auth.failed')
            ], 422);
        } else if (auth('client')->user()->status == '0') {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.inactive'),
            ], 422);
        } else {
            $client = auth('client')->user()->load([
                'courses',
                'packages.courses',
                'researches',
                'consultations'
            ]);

            // Get subscriptions
            $subscriptions = collect();

            // Get individual courses
            $allCourses = $client->courses()
                ->withPivot('type', 'created_at')
                ->get();

            // Get package subscriptions with their courses
            $packageSubscriptions = $client->packages()
                ->with('courses')
                ->withPivot('type', 'created_at')
                ->get();

            // Filter individual courses (not part of packages)
            $individualCourses = $allCourses->filter(function ($course) {
                return !$course->packages->count();
            });

            // Merge individual courses
            $subscriptions = $subscriptions->merge($individualCourses);

            // Add package subscriptions
            foreach ($packageSubscriptions as $package) {
                $subscriptions->push($package);
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'client' => $client,
                    'token' => $token,
                    // 'subscriptions' => SubscriptionsResource::collection($subscriptions)
                ],
            ], 200);
        }

        $client = auth('client')->user()->load('courses', 'packages', 'researches', 'consultations');

        if (is_null($client->email_verified_at)) {
            $code = mt_rand(100000, 999999);
            $expireTime = Carbon::now()->addMinutes(5);
            $client->code = $code;
            $client->expire = $expireTime;
            $client->save();

            Mail::to($client->email)->send(new SignupCode($code));

            return response()->json([
                'status'  => 0,
                'message' => 'Email not verified. A new verification code has been sent to your email.',
            ], 403);
        }

        $data['token'] = $token;
        return response()->json([
            'status'    => 'success',
            'client'   => $client,
            'data'      => $data,
        ], 200);
    }
    public function confirmSignupCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $client = Client::where('code', $request->code)->first();
        if (!$client || $client->code != $request->code) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Invalid Code',
            ], 403);
        }

        $current_time = Carbon::now();
        if ($current_time->greaterThan($client->expire)) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Code Expired',
            ], 403);
        }

        $client->status               = '1'; // Activate the client
        $client->code                 = null;
        $client->expire               = null;
        $client->email_verified_at    = Carbon::now(); // Add verification timestamp
        $client->save();

        $token = Auth::guard('client')->login($client);

        return response()->json([
            'status'  => 'success',
            'message' => 'Code confirmed and logged in successfully.',
            'token'   => $token,
            'client'    => $client,
        ], 200);
    }

    public function ConfrimCode(Request $request)
    {
        $rules = [
            'code' => 'required', // تأكد من وجود الكود في الطلب
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $client = Client::where('code', $request->code)->first();
        if (!$client || $client->code != $request->code) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Invalid Code',
            ], 403);
        }

        // تحقق من انتهاء صلاحية الكود
        $current_time = Carbon::now();
        if ($current_time->greaterThan($client->expire)) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Code Expired',
            ], 403);
        }

        $token = Auth::guard('client')->login($client);

        return response()->json([
            'status'  => 'success',
            'message' => 'Confirm Code Successfully and Logged In',
            'token'   => $token,
        ], 200);
    }
    public function confirmPassword(Request $request)
    {
        $rules = [
            'password'      => 'required|min:8',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $token = $request->bearerToken();
        if (!$token) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Token not provided',
            ], 401);
        }

        $client = Auth::guard('client')->setToken($token)->client();
        if (!$client) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'Invalid token or client not authenticated',
            ], 401);
        }

        $client->update([
            'password' => $request->password,
            'code'     => null,
            'expire'   => null,
        ]);

        return response()->json([
            'status'  => 'true',
            'message' => 'Password Updated Successfully',
        ], 200);
    }
    public function profile()
    {

        $client  = auth('client')->user()->load('country', 'city', 'courses', 'packages', 'researches', 'consultations');


        $subscriptions = collect();

        $allCourses           = $client->courses()
            ->withPivot('type', 'created_at')
            ->get();

        $packageSubscriptions = $client->packages()
            ->with('courses')
            ->withPivot('type', 'created_at')
            ->get();

        $individualCourses = $allCourses->filter(function ($course) {
            return !$course->packages->count();
        });

        $subscriptions = $subscriptions->merge($individualCourses);

        foreach ($packageSubscriptions as $package) {
            $subscriptions->push($package);
        }



        return response()->json([
            'status' => 'success',
            'data'   => [
                'client'           => $client->toArray(),
                //  'subscriptions'     => SubscriptionsResource::collection($subscriptions),
            ]
        ], 200);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        // auth('client')->user()->update($request->validated());

        // return response()->json([
        //     'status' => 'success',
        //     'message' => __('lang.updated'),
        //     'data' => auth('client')->user(),
        // ], 200);

        $rules = Client::rules();
        $rules['name']                  = 'sometimes|string|max:255';
        $rules['phone']                 = 'sometimes|string|digits:11|regex:/\d{11}/|unique:clients,phone,' . auth('client')->user()->id;
        $rules['email']                 = 'sometimes|string';
        $rules['image']                 = 'nullable|image|mimes:jpeg,png,jpg';
        $rules['gender']                = 'sometimes|in:male,female';
        $rules['password']              = 'sometimes|string|min:8';
        $rules['password_confirmation'] = 'required_with:password|same:password';
        $rules['country_id']            = 'sometimes|exists:countries,id';
        $rules['city_id']               = 'sometimes|exists:cities,id';
        $rules['status']                = 'sometimes|in:0,1';

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $client = auth('client')->user();

        $validatedData = $validator->validated();
        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image');
        }

        $client->update($validatedData);

        return response()->json([
            'status' => 'success',
            'data'   => $client,
        ], 200);
    }


    public function logout()
    {
        auth('client')->user()->fcm_token = NULL;
        auth('client')->user()->save();
        auth('client')->logout();


        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
        ], 200);
    }

    public function updateFCMToken(Request $request)
    {
        auth('client')->user()->update([
            'fcm_token' =>  $request->fcm_token ?? NULL,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => __('lang.success'),
            'data' => auth('client')->user(),
        ], 200);
    }

    public function register(RegisterClient $request)
    {
        $clientData = $request->validated();
        $client = Client::create($clientData);
        $client->status = '0';
        $code               = mt_rand(1000, 9999);
        $expireTime         = Carbon::now()->addMinutes(5);
        $client->code      = $code;
        $client->expire    = $expireTime;
        $client->save();
        Mail::to($client->email)->send(new SignupCode($code));

        return response()->json([
            'status'    => 'success',
            'message'   => 'Signup successful. Please check your email for the verification code.',
        ], 200);
    }

    public function changePassword(Request $request)
    {
        $rules = [
            'current_password'          => 'required',
            'new_password'              => 'required|min:8|confirmed',
        ];

        $messages = [
            'current_password.required' => __('auth.current_password-required'),
            'new_password.required'     => __('auth.new_password-required'),
            'new_password.min'          => __('auth.new_password-min'),
            'new_password.confirmed'    => __('auth.new_password-confirmed'),
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status'    => 'failed',
                'message'   => $validator->errors()->first(),
            ], 422);
        }

        //  Get User
        $client = auth('client')->user();

        // Check Password
        if (!Hash::check($request->current_password, $client->password)) {
            return response()->json([
                'status'    => 'failed',
                'message'   => __('auth.current_password_incorrect'),
            ], 422);
        }


        $client->password = $request->new_password;
        $client->save();

        return response()->json([
            'status'    => 'success',
            'message'   => __('auth.password_changed'),
        ], 200);
    }

    public function forgotPassword(Request $request)
    {
        $rules = [
            'email'     => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'failed',
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $email  = $request->email;
        $client   = Client::where('email', $email)->first();
        if (!$client) {
            return response()->json([
                'status'  => 'failed',
                'message' => 'This Email Not Found',
            ], 404);
        }

        $code                   = mt_rand(1000, 9999);
        $expireTime             = Carbon::now()->addMinutes(3);
        $client->update([
            'code'       => $code,
            'expire'     => $expireTime,
        ]);

        Mail::to($client->email)->send(new ForgetPassword($code));

        return response()->json([
            'status'  => 'success',
            'message' => 'Check Your Email',
        ], 200);
    }
    public function socialLogin(SocialLoginRequest $request)
    {
        try {
            $providerUser = Socialite::driver($request->validated()['provider'])->userFromToken($request->validated()['token']);
            if (!$providerUser) {
                return response()->json([
                    'status' => 'failed',
                    'message' => __('auth.failed'),
                ], 422);
            }
            $user = Client::where('email', $providerUser->getEmail())->first();
            if (!$user) {
                $user = Client::create([
                    'name' => $providerUser->getName(),
                    'email' => $providerUser->getEmail(),
                    'status' => '1',
                    'image' => $providerUser->getAvatar(),
                    'provider' => $request->validated()['provider'],
                ]);
            } else {
                if ($user->status == '0') {
                    return response()->json([
                        'status' => 'failed',
                        'message' => __('lang.inactive'),
                    ], 422);
                }
            }
            $token = auth('client')->login($user);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'user' => $user,
                    'token' => $token
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'message' => __('lang.warning'),
            ], 422);
        }
    }
}
