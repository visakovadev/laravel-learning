<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\UpdateReguest;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostTag;
use App\Models\Tag;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    public function __invoke(UpdateReguest $request, Post $post)
    {
        $data = request()->validate();
        $tags = $data['tags'];
        unset($data['tags']);

        $post->update($data);
        $post ->tags()->sync($tags);
        return redirect()->route('post.show', $post->id);

    }
}
