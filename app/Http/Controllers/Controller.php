<?php

namespace App\Http\Controllers;

abstract class Controller
{
  public function index()
    {
        $docMenu = [
            [
                'title' => 'Giới thiệu',
                'children' => [
                    [
                        'title' => 'Mục tiêu',
                        'children' => [
                            ['title' => 'Phạm vi áp dụng'],
                        ],
                    ],
                    ['title' => 'Đối tượng thực hiện'],
                ],
            ],
            [
                'title' => 'Quy trình',
                'children' => [
                    ['title' => 'Bước 1: Chuẩn bị'],
                ],
            ],
        ];

        return view('doc', ['docMenu' => $docMenu]);
    }
}
