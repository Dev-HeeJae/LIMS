<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function test()
    {
        // 의도적으로 오류를 발생시켜 예외 렌더러 테스트
        throw new \Exception('테스트 예외 - syntax-highlight 컴포넌트 테스트');
    }
}
