<?php

use App\Models\Category;
use Illuminate\Support\Facades\Route;

use App\Models\Post;
use App\Models\User;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});


Route::get('/about', function () {
    return view('about', ['name' => 'Ridho Ronaldo', 'title' =>'About', ]);
});

Route::get('/posts', function () {
    return view('posts', [
        'title' => 'Blog',
        'posts' => Post::filter(request(['search', 'category', 'author']))->latest()->simplePaginate(10)->withQueryString()
    ]);
});

Route::get('/posts/{post:slug}', function (Post $post) {

    // $post = Post::find($slug);

    return view('post', [

        'title' => $post['title'],
        'post'  => $post
    ]);
}); 

Route::get('/authors/{user:user_name}', function (User $user) {
    // $posts = $user->posts->load('category', 'author');
    return view('posts', [
        'title' => count($user->posts) . 'Articles by ' . $user->name,
        'posts' => $user->posts
    ]);
});

Route::get('/categories/{category:slug}', function (Category $category) {
    // $posts = $category->posts->load('category', 'author');
    return view('posts', [
        'title' => 'Articles in:' . $category->name,
        'posts' => $category->posts
    ]);
});


Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
});