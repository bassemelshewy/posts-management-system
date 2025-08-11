<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posts\StoreRequest;
use App\Http\Requests\Posts\UpdateRequest;
use App\Services\PostService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class UserPostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Display a listing of posts
     */
    public function index()
    {
        try {
            $posts = $this->postService->getLatestPaginated(15);
            return view('posts.index', compact('posts'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to fetch posts. Please try again.');
        }
    }

    /**
     * Show the form for creating a new post
     */
    public function create()
    {
        // dd('create');
        return view('posts.create');
    }

    /**
     * Store a newly created post
     */
    public function store(StoreRequest $request)
    {
        // dd('store');
        try {
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            if (strlen($data['description']) > 2048) {
                return redirect()->back()->withInput()
                    ->with('error', 'Description must be less than 2KB in size.');
            }

            $this->postService->createPost($data);

            return redirect()->route('posts.index')
                ->with('success', 'Post created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create post. Please try again.');
        }
    }

    /**
     * Display a specific post
     */
    public function show($id)
    {
        // dd('show');
        // dd($this->postService->findPost($id));
        try {
            $post = $this->postService->findPost($id);
            return view('posts.show', compact('post'));
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->route('posts.index')
                ->with('error', 'Failed to fetch post. Please try again.');
        }
    }

    /**
     * Show the form for editing a post
     */
    public function edit($id)
    {
        // dd('edit');
        try {
            $post = $this->postService->findPost($id);

            if ($post->user_id !== auth()->id()) {
                return redirect()->route('posts.index')
                    ->with('error', 'You can only edit your own posts.');
            }

            return view('posts.edit', compact('post'));
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->route('posts.index')
                ->with('error', 'Failed to fetch post for editing. Please try again.');
        }
    }

    /**
     * Update a post
     */
    public function update(UpdateRequest $request, $id)
    {
        // dd('update');
        try {
            $post = $this->postService->findPost($id);

            if (!$post) {
                return redirect()->route('posts.index')
                    ->with('error', 'Post not found.');
            }

            if ($post->user_id !== auth()->id()) {
                return redirect()->route('posts.index')
                    ->with('error', 'You can only edit your own posts.');
            }

            $data = $request->validated();

            if (strlen($data['description']) > 2048) {
                return redirect()->back()->withInput()
                    ->with('error', 'Description must be less than 2KB in size.');
            }

            $this->postService->updatePost($id, $data);

            return redirect()->route('posts.index')
                ->with('success', 'Post updated successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update post. Please try again.');
        }
    }

    /**
     * Delete a post
     */
    public function destroy($id)
    {
        try {
            $post = $this->postService->findPost($id);

            if ($post->user_id !== auth()->id()) {
                return redirect()->route('posts.index')
                    ->with('error', 'You can only delete your own posts.');
            }

            $this->postService->deletePost($id);

            return redirect()->route('posts.index')
                ->with('success', 'Post deleted successfully');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->route('posts.index')
                ->with('error', 'Failed to delete post. Please try again.');
        }
    }

}
