<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Validator;
use App\Rules\MatchOldPassword;
use Hash;
use stdClass;
use Response;
use Auth;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    // Đổi mật khẩu
    public function changePass ()
    {
        return view('auth.passwords.change_pass');
    }

    public function updatePass (Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'old_password' => ['required', new MatchOldPassword],
                'password' => 'required|min:6|regex:/^[a-zA-Z0-9\@\$\!\%\*\#\?\&]+$/',
                'password_confirmation' => 'required|same:password',
            ],
            [
                'old_password.required' => 'Bắt buộc nhập',
                'old_password.MatchOldPassword' => 'Mật khẩu hiện tại không đúng',
                'password.required' => 'Bắt buộc nhập',
                'password.min' => 'Mật khẩu phải dài ít nhất 6 ký tự',
				'password.regex' => 'Mật khẩu không hợp lệ',
				'password_confirmation.required' => 'Chưa xác nhận mật khẩu',
				'password_confirmation.same' => 'Mật khẩu xác nhận sai',
            ]
        );

        

        if ($validate->fails()) {
            $message = array(
                "message" => "Có lỗi xảy ra!",
                "alert-type" => "warning"
            );

            return back()
                ->withErrors($validate)
                ->with($message)
                ->withInput();
        }

        $employ = \App\Employee::find(Auth::user()->id);

        $employ->password = Hash::make($request->password);
        $employ->save();

        $message = array(
            "message" => "Cập nhật mật khẩu thành công!",
            "alert-type" => "warning"
        );
        return redirect('/')->with($message);
    }

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
}
