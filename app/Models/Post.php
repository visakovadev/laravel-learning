<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use SoftDeletes;

//    protected $fillable = [
//        'title',
//        'content',
//        'image',
//        'likes',
//        'is_published'
//    ];
//
//    protected $casts = [
//        'is_published' => 'boolean'
//    ];
    protected $table = 'posts';
    protected $guarded = false;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags','post_id', 'tag_id');
    }
}
