<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\InboxController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    $posts = \App\Models\Post::orderBy('order')->get();
    $cards = \App\Models\Card::orderBy('order')->get();
    $stats = \App\Models\Stat::orderBy('order')->get();
    return view('welcome', compact('posts', 'cards', 'stats'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/pesan', [MessageController::class, 'index'])->name('pesan');
Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::patch('/messages/{message}', [MessageController::class, 'update'])->middleware('auth');
Route::patch('/messages/{message}/reply', [MessageController::class, 'reply'])->middleware('auth');
Route::delete('/messages/{message}/reply', [MessageController::class, 'destroyReply'])->middleware('auth');
Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->middleware('auth');

Route::get('/posts/{post}', [ContentController::class, 'showPost'])->name('posts.show');
Route::get('/cards/{card}', [ContentController::class, 'showCard'])->name('cards.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/credentials', [ProfileController::class, 'updateCredentials'])->name('profile.credentials');
    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::post('/admin/users/{user}/password', [AdminController::class, 'changePassword'])->name('admin.password');
    Route::patch('/messages/{message}/pin', [MessageController::class, 'togglePin'])->name('messages.pin');
    Route::patch('/inbox/dm/{dm}/pin', [InboxController::class, 'pinDm'])->name('inbox.dm.pin');
    Route::get('/inbox', [InboxController::class, 'index'])->name('inbox');
    Route::post('/inbox/dm', [InboxController::class, 'sendDm'])->name('inbox.dm.send');
    Route::delete('/inbox/dm/{dm}', [InboxController::class, 'deleteDm'])->name('inbox.dm.delete');
    Route::post('/inbox/motivasi', [InboxController::class, 'sendMotivasi'])->name('inbox.motivasi.send');
    Route::delete('/inbox/motivasi/{motivasi}', [InboxController::class, 'deleteMotivasi'])->name('inbox.motivasi.delete');
    Route::patch('/inbox/motivasi/{motivasi}/react', [InboxController::class, 'reactMotivasi'])->name('inbox.motivasi.react');
    Route::get('/inbox/unread', [InboxController::class, 'unreadCount'])->name('inbox.unread');
    Route::post('/posts', [ContentController::class, 'storePost'])->name('posts.store');
    Route::post('/posts/{post}', [ContentController::class, 'updatePost'])->name('posts.update');
    Route::post('/posts/{post}/content-image', [ContentController::class, 'updateContentImage'])->name('posts.content-image');
    Route::delete('/posts/{post}/content-image', [ContentController::class, 'destroyContentImage'])->name('posts.content-image.destroy');
    Route::post('/posts/{post}/images', [ContentController::class, 'storePostImage'])->name('posts.images.store');
    Route::delete('/post-images/{postImage}', [ContentController::class, 'destroyPostImage'])->name('posts.images.destroy');
    Route::delete('/posts/{post}', [ContentController::class, 'destroyPost'])->name('posts.destroy');
    Route::post('/cards', [ContentController::class, 'storeCard'])->name('cards.store');
    Route::post('/cards/{card}', [ContentController::class, 'updateCard'])->name('cards.update');
    Route::post('/cards/{card}/images', [ContentController::class, 'storeCardImage'])->name('cards.images.store');
    Route::post('/card-images/{cardImage}', [ContentController::class, 'updateCardImage'])->name('cards.images.update');
    Route::delete('/card-images/{cardImage}', [ContentController::class, 'destroyCardImage'])->name('cards.images.destroy');
    Route::delete('/cards/{card}', [ContentController::class, 'destroyCard'])->name('cards.destroy');
    Route::post('/stats', [ContentController::class, 'storeStat'])->name('stats.store');
    Route::post('/stats/{stat}', [ContentController::class, 'updateStat'])->name('stats.update');
    Route::delete('/stats/{stat}', [ContentController::class, 'destroyStat'])->name('stats.destroy');
});
