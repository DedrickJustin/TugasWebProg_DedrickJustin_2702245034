<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
}); 

Route::get('/writers', function () {
    return view('writers');
});

Route::get('/writers/{slug}', function ($slug) {
    $writers = [
        'raka-putra-wicaksono' => [
            'name' => 'Raka Putra Wicaksono',
            'specialist' => 'Spesialis Interactive Multimedia',
            'photo' => asset('img/4140037.png'),
            'articles' => [
                [
                    'title' => 'Design for Interaction',
                    'date' => '01 Nov 2025',
                    'author' => 'Raka',
                    'desc' => 'Artikel ini membahas prinsip-prinsip desain interaktif yang menarik dan fungsional menggunakan multimedia interaktif modern.',
                    'img' => asset('img/article1.jpg')
                ],
            ],
        ],
        'bia-mecca-annisa' => [
            'name' => 'Bia Mecca Annisa',
            'specialist' => 'Spesialis Data Science',
            'photo' => asset('img/4140051.png'),
            'articles' => [
                [
                    'title' => 'Machine Learning Basics',
                    'date' => '14 May 2024',
                    'author' => 'Bia',
                    'desc' => 'Pengantar dasar tentang algoritma Machine Learning dan penerapannya dalam dunia nyata.',
                    'img' => asset('img/ml.jpg')
                ],
                [
                    'title' => 'Deep Learning vs Traditional AI',
                    'date' => '10 Jul 2024',
                    'author' => 'Bia',
                    'desc' => 'Membedakan antara pendekatan tradisional dan deep learning dalam AI modern.',
                    'img' => asset('img/dl.jpg')
                ],
            ],
        ],
        'abi-firmansyah' => [
            'name' => 'Abi Firmansyah',
            'specialist' => 'Spesialis Network Security',
            'photo' => asset('img/4140037.png'),
            'articles' => [
                [
                    'title' => 'Network Security Basics',
                    'date' => '10 Apr 2024',
                    'author' => 'Abi',
                    'desc' => 'Mengenal konsep dasar keamanan jaringan untuk mencegah serangan siber.',
                    'img' => asset('img/netsec.jpg')
                ],
            ],
        ],
    ];

    if (!array_key_exists($slug, $writers)) {
        abort(404);
    }

    $writer = $writers[$slug];

    return view('writers-detail', compact('writer'));
})->name('writer.detail');

Route::get('/about', function () {
    return view('about');
});

Route::get('/popular', function () {
    return view('popular');
});

Route::get('/category/interactive', function () {
    return view('interactive');
});

Route::get('/category/software', function () {
    return view('software');
});