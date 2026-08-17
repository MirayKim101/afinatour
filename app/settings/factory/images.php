<?php

use Illuminate\Support\Facades\Auth;

return [
    'name' => 'SVG',
    'visible' => function () {
        return Auth::user()->isDevAdmin();
    },
    'data' => [
        'imagesFirst' => [
            'name' => 'Изображение',
            'type' => 'image',
            'rules' => 'nullable',
            'model' => \Modules\Services\App\Models\Service::class,
            'prefix' => 'imagesFirstSettings'
        ],
        'imagesSecond' => [
            'name' => 'Изображение',
            'type' => 'image',
            'rules' => 'nullable',
            'model' => \Modules\Services\App\Models\Service::class,
            'prefix' => 'imagesSecondSettings'
        ]
    ]
];
