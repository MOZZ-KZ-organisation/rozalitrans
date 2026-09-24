<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NewsController extends Controller
{
    public function index(): ResourceCollection
    {
        $posts = Post::all();

        return PostResource::collection($posts);
    }
}
