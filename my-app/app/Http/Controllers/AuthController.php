<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'user_id' => 'required|string',
            'password' => 'required|string',
        ]);

        // 테스트 계정 데이터
        $testUsers = [
            'admin' => ['password' => 'admin', 'role' => 'admin', 'name' => '관리자'],
            'cage_manager' => ['password' => 'cage_manager', 'role' => 'cage_manager', 'name' => '케이지 관리자'],
            'ethics_manager' => ['password' => 'ethics_manager', 'role' => 'ethics_manager', 'name' => '윤리 관리자'],
            'user' => ['password' => 'user', 'role' => 'user', 'name' => '양희재'],
        ];

        $userId = $credentials['user_id'];
        $password = $credentials['password'];

        // 테스트 계정 확인
        if (isset($testUsers[$userId]) && $testUsers[$userId]['password'] === $password) {
            $userData = $testUsers[$userId];
            
            // 세션에 사용자 정보 저장
            session([
                'user_id' => $userId,
                'user_name' => $userData['name'],
                'user_role' => $userData['role'],
                'authenticated' => true
            ]);


            // 역할에 따른 리다이렉트
            if ($userData['role'] === 'user') {
                return redirect()->route('general-user-dashboard');
            }
            
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'user_id' => '사용자 ID 또는 비밀번호가 올바르지 않습니다.',
        ])->withInput($request->only('user_id'));
    }

    public function logout(Request $request)
    {
        // 세션 무효화
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function getCurrentUser()
    {
        if (session('authenticated')) {
            return new User([
                'id' => session('user_id'),
                'name' => session('user_name'),
                'role' => session('user_role'),
            ]);
        }

        return null;
    }
}
