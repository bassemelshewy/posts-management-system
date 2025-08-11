<?php

namespace App\Services;

use App\Events\PostCreated;
use App\Repositories\Interfaces\PostInterface;

class PostService
{
    protected $postRepository;

    public function __construct(PostInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function createPost(array $data)
    {
        $post = $this->postRepository->create($data);
        return $post;
    }

    public function getAllPosts($perPage = 15)
    {
        return $this->postRepository->getLatestPaginated($perPage);
    }

    public function updatePost($id, array $data)
    {
        return $this->postRepository->update($id, $data);
    }

    public function deletePost($id)
    {
        return $this->postRepository->delete($id);
    }

    public function findPost($id)
    {
        // dd('s');
        // dd($this->postRepository->find($id));
        return $this->postRepository->find($id);
    }

    public function getUserPosts($userId)
    {
        return $this->postRepository->findByUser($userId);
    }
    public function getLatestPaginated($userId)
    {
        return $this->postRepository->getLatestPaginated($userId);
    }
}
