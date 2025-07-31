<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Resources\Post\PostResource;
use App\Services\PostService;
//use App\Models\Category;
//use App\Models\Post;
//use App\Models\PostTag;
//use App\Models\Tag;
use Illuminate\Http\Request;

class StoreController extends BaseController
{
    public function __invoke(StoreRequest $request)
    {
        $data = $request->validated();

        $post = $this->service->store($data);

        return new PostResource($post);

//        $arr =[
//            'title' => $post -> title,
//            'content' => $post -> content,
//            'image' => $post -> image,
//        ];
//        return $arr;
//        return redirect()->route('post.index');
    }
}
