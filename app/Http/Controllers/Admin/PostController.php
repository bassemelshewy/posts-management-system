<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Posts\StoreRequest;
use App\Http\Requests\Posts\UpdateRequest;
use App\Services\PostService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $posts = $this->postService->getAllPosts();
            return view('admin.posts.index', compact('posts'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to fetch posts. Please try again.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        try {
            $data = $request->validated();
            if (!isset($data['user_id'])) {
                $data['user_id'] = auth()->id();
            }

            $this->postService->createPost($data);

            return redirect()->route('admin.posts.index')
                ->with('success', 'Post created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to create post. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $post = $this->postService->findPost($id);
            return view('admin.posts.show', compact('post'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Post not found.');
        } catch (\Exception $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Failed to fetch post. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $post = $this->postService->findPost($id);
            return view('admin.posts.edit', compact('post'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Post not found.');
        } catch (\Exception $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Failed to fetch post for editing. Please try again.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        try {
            $data = $request->validated();
            $this->postService->updatePost($id, $data);

            return redirect()->route('admin.posts.index')
                ->with('success', 'Post updated successfully');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Post not found.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
                ->with('error', 'Failed to update post. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->postService->deletePost($id);

            return redirect()->route('admin.posts.index')
                ->with('success', 'Post deleted successfully');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Post not found.');
        } catch (\Exception $e) {
            return redirect()->route('admin.posts.index')
                ->with('error', 'Failed to delete post. Please try again.');
        }
    }
}
