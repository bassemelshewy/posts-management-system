<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posts\StoreRequest;
use App\Http\Requests\Posts\UpdateRequest;
use App\Services\PostService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    use ApiResponse;
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = $this->postService->getAllPosts($request->get('per_page', 15));

        $posts->getCollection()->transform(function ($post) {
            $post->description = $post->short_description;
            return $post;
        });

        return $this->successResponse($posts, 'Posts retrieved successfully');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        $post = $this->postService->createPost($data);

        return $this->createdResponse($post, 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = $this->postService->findPost($id);

        if (!$post) {
            return $this->notFoundResponse('Post not found');
        }

        return $this->successResponse($post, 'Post retrieved successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        $post = $this->postService->findPost($id);

        if (!$post) {
            return $this->notFoundResponse('Post not found');
        }

        if (Auth::id() != $post->user_id) {
            return $this->forbiddenResponse('You are not authorized to update this post');
        }

        $data = $request->validated();
        $updatedPost = $this->postService->updatePost($post, $data);

        return $this->successResponse($updatedPost, 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = $this->postService->findPost($id);

        if (!$post) {
            return $this->notFoundResponse('Post not found');
        }

        // Check if the authenticated user owns the post
        if (Auth::id() != $post->user_id) {
            return $this->forbiddenResponse('You are not authorized to delete this post');
        }

        $this->postService->deletePost($post);

        return $this->noContentResponse('Post deleted successfully');
    }
}
