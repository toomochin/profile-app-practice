<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // 表示するデータを準備（今回はDBを使わず固定値）
        $data = [
            'name' => '山田太郎',
            'age' => 25,
            'hobbies' => ['プログラミング', '読書', '旅行'],
        ];

        // ビューにデータを渡して表示
        return view('profile', $data);
    }
}
