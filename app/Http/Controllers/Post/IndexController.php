<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Filters\PostFilter;
use App\Http\Requests\Post\FilterReguest;
use App\Models\Post;
class IndexController extends BaseController
{
    public function __invoke(FilterReguest $request)
    {
        $data = $request->validated();

        $filter = app()->make(PostFilter::class, ['queryParams'=> array_filter($data)]);
        $posts = Post::filter($filter)->paginate(10);


//        /** @var \Illuminate\Pagination\LengthAwarePaginator|Collection|Post $posts */
//        $posts = Post::query()->paginate(10);
          return view('post.index', compact('posts'));
    }
}
