<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * 生成魔术链接
     */
    public function generateMagicLink()
    {
        $token = Str::random(32);
        $magicLink = route('magic.link', ['token' => $token]);
        
        // 这里可以将token存储到数据库或缓存中，为了简化直接使用token
        return response()->json([
            'magic_link' => $magicLink,
            'token' => $token
        ]);
    }
    
    /**
     * 处理魔术链接访问
     */
    public function handleMagicLink($token)
    {
        // 设置永久cookie（5年有效期）
        $cookie = Cookie::make('auth_token', $token, 5 * 365 * 24 * 60); // 5年
        
        return redirect('/assets')
            ->cookie($cookie);
    }
    
    /**
     * 验证cookie
     */
    public static function validateAuthToken(Request $request)
    {
        return $request->cookie('auth_token') && strlen($request->cookie('auth_token')) === 32;
    }
}
