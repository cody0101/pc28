<?php

namespace App\Admin\Controllers;

use Dcat\Admin\Http\Controllers\AuthController as BaseAuthController;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseAuthController
{
    protected $view = 'admin.login';

    public function captcha() {
        $phrase = new PhraseBuilder();
        $code = $phrase->build(4);
        $builder = new CaptchaBuilder($code, $phrase);
        $builder->setBackgroundColor(220, 210, 230);
        $builder->setMaxAngle(15);
        $builder->setMaxBehindLines(0);
        $builder->setMaxFrontLines(0);
        $builder->build(300, 80);
        $phrase = $builder->getPhrase();
        Session::put('code', $phrase);
        Session::save();
        $builder->output();
    }
    public function postLogin(Request $request)
    {
        $credentials = $request->only([$this->username(), 'password']);
        $remember = (bool) $request->input('remember', false);

        $captcha = $request->input('captcha', null);
        $validator = Validator::make($credentials, [
            $this->username()   => 'required',
            'password'          => 'required'
        ]);


        if ($validator->fails()) {
            return $this->validationErrorsResponse($validator);
        }
        if (strcasecmp(Session::get('code'), $captcha) !== 0) {
            $validator->errors()->add('captcha', '验证码错误'); // 添加验证码错误
            return $this->validationErrorsResponse($validator); // 返回验证错误
        }
        Session::remove('code');
        if ($this->guard()->attempt($credentials, $remember)) {
            return $this->sendLoginResponse($request);
        }

        return $this->validationErrorsResponse([
            $this->username() => $this->getFailedLoginMessage(),
        ]);
    }
}
