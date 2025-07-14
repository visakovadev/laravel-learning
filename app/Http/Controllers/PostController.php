<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $postsArr = [
            [
                'title' => 'title of post from phpstorm',
                'content' => 'some interesting content',
                'image' => 'imageblabla.jpg',
                'likes' => 20,
                'is_published' => 1,
            ],
            [
                'title' => 'another title of post from phpstorm',
                'content' => 'another some interesting content',
                'image' => 'another imageblabla.jpg',
                'likes' => 50,
                'is_published' => 1,
            ],
        ];

        foreach ($postsArr as $item) {
            Post::create([
                'title' => $item['title'],
                'content' => $item['content'],
                'image' => $item['image'],
                'likes' => $item['likes'],
                'is_published' => $item ['is_published'],
            ]);
        }
        dd('created');
    }


    public function update()
    {
        $post = Post::find(6);

        $post->update([
            'title' => '1111 updated',
            'content' => '1111 updated',
        ]);
        dd('updated');
    }

    public function delete(){
        $post = Post::find(7);
        $post->delete();
        dd('deleted');
    }

    // firstOrCreate
    //updateOrCreate

    public function firstOrCreate()
    {
        $post = Post::find(1);

        $anotherPost = [
            'title' => 'some post from phpstorm',
            'content' => 'some interesting content',
            'image' => 'some imageblabla.jpg',
            'likes' => 5000,
            'is_published' => 1,
        ];

        $Post = Post::firstOrCreate([
            'title' => ' some title from phpstorm'
        ],[
            'title' => 'some title from phpstorm',
            'content' => 'another some interesting content',
            'image' => 'another imageblabla.jpg',
            'likes' => 50,
            'is_published' => 1,
        ]);
        dump($post->contented);
        dd('finished');
    }

    public function updateOrCreate()
    {
        $anotherPost = [
            'title' => 'updateorcreate some post',
            'content' => 'updateorcreate some content',
            'image' => 'updateorcreate some imageblabla.jpg',
            'likes' => 500,
            'is_published' => 0,
        ];
        $post = Post::updateOrCreate([
            'title' => 'some title not phpstorm'
        ], [
            'title' => 'some title phpstorm',
            'content' => 'its not update some content',
            'image' => 'its not update some imageblabla.jpg',
            'likes' => 500,
            'is_published' => 0,
        ]);
    dump($post->content);
        dd(22222);
    }
}
