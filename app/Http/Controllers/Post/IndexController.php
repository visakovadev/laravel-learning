<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class IndexController extends BaseController
{
    public function __invoke()
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator|Collection|Post $posts */
        $posts = Post::query()->paginate(10);
        return view('post.index', compact('posts'));
    }
}
