<?php

use Illuminate\Support\Facades\Auth;

return [
    'name' => 'Свободные ссылки',
    'sort' => 21,
    'data' => [
        'afinaLink' => [
            'name' => 'Ссылка для Afina Club',
            'placeholder' => 'Ссылка для Afina Club',
            'rules' => 'url|nullable',
        ],

    ]
];
