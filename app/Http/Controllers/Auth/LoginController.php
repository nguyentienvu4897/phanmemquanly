<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Validator;
use Tymon\JWTAuth\Facades\JWTFactory;
use JWTAuth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        if (!session()->has('url.intended'))
        {
            session(['url.intended' => url()->previous()]);
        }
        return view('auth.login');
    }

    public function postLogin (Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'email' => 'email|required',
                'password' => 'required',
            ],
            [
                'email.required' => 'Chưa nhập email đăng nhập',
                'email.email' => 'Email đăng nhập chưa đúng',
                'password.required' => 'Chưa nhập mật khẩu',
            ]
        );

        if ($validate->fails()) {
            $message = array(
                "message" => "Thông tin đăng nhập chưa đúng!",
                "alert-type" => "warning"
            );
            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        $remember = true;
        // if(isset($request->remember_me)) {
        //     $remember = true;
        // }
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => 1], $remember)) {
            // Đăng nhập thành công
            $token = JWTAuth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => 1]);
            $current_user = Auth::user();
            $companies = $current_user->companies;
            if (count($companies) == 1) {
                session(['current_company' => $companies[0]]);
            }
            $message = array(
                "message" => "Đăng nhập thành công!",
                "alert-type" => "success",
                "token" => $token
            );
            return redirect()->intended('dashboard')->with($message);
        } else {
            // Đăng nhập thất bại, trả về thông báo lỗi.
            $message = array(
                "message" => "Đăng nhập thất bại, vui lòng thử lại!",
                "alert-type" => "warning"
            );
            return redirect()->route('login')->with($message);
        }
    }

    public function logout() {
        Auth::logout();
        $message = array(
            "logout" => "logout"
        );
        session()->forget('current_company');
        return redirect()->route('login')->with($message);
    }
}
