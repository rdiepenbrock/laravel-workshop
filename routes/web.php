<?php

use App\Models\User;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dev/login', function () {
    $user = User::first('id', 5);

    Auth::login($user);

    request()->session()->regenerate();

    return redirect()->intended(route('profiles.show', $user->profile));
})->name('login');

Route::get('/dev/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->intended('/feed');
})->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/home', [PostController::class, 'index'])->name('posts.index');
});

Route::get('/feed', function () {

    $feedItems = json_decode(json_encode([
        [
            'postedDateTime' => '3h',
            'content' => <<<str
                <p>
                    I made this! <a href="#">#myartwork</a> <a href="#">#pixl</a>
                </p>
                <img src="/resources/images/simon-chilling.png" alt="" />
            str,
            'likedCount' => 23,
            'replyCount' => 50,
            'repostCount' => 5,
            'profile' => [
                'avatar' => '/resources/images/michael.png',
                'displayName' => 'Michael',
                'handle' => 'mmich_jj',
            ],
            'replies' => [
                [
                    'postedDateTime' => '2h',
                    'content' => '<p>Heh &mdash; this looks like me!</p>',
                    'likedCount' => 33,
                    'replyCount' => 5,
                    'repostCount' => 1,
                    'profile' => [
                        'avatar' => '/resources/images/simon-chilling.png',
                        'displayName' => 'Simon',
                        'handle' => 'simonswiss',
                    ],
                ]
            ]
        ]
    ]));

    return view('feed', ['feedItems' => $feedItems]);
});

Route::get('/profile', function () {

    $feedItems = json_decode(json_encode([
        [
            'postedDateTime' => '3h',
            'content' => <<<str
                <p>
                    I made this! <a href="#">#myartwork</a> <a href="#">#pixl</a>
                </p>
                <img src="resources/images/simon-chilling.png" alt="" />
            str,
            'likedCount' => 23,
            'replyCount' => 50,
            'repostCount' => 5,
            'profile' => [
                'avatar' => 'resources/images/michael.png',
                'displayName' => 'Michael',
                'handle' => 'mmich_jj',
            ],
            'replies' => [
                [
                    'postedDateTime' => '2h',
                    'content' => '<p>Heh &mdash; this looks like me!</p>',
                    'likedCount' => 33,
                    'replyCount' => 5,
                    'repostCount' => 1,
                    'profile' => [
                        'avatar' => 'resources/images/simon-chilling.png',
                        'displayName' => 'Simon',
                        'handle' => 'simonswiss',
                    ],
                ]
            ]
        ]
    ]));

    return view('profile', ['feedItems' => $feedItems]);
});

Route::get('/{profile:handle}', [ProfileController::class, 'show'])->name('profiles.show');
Route::get('/{profile:handle}/with_replies', [ProfileController::class, 'replies'])->name('profiles.replies');

Route::scopeBindings()->group(function () {
    Route::get('/{profile:handle}/status/{post}', [PostController::class, 'show'])->name('posts.show');
});
