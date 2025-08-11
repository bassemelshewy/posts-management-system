<?php

namespace App\Repositories\Interfaces;

interface PostInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getLatestPaginated($perPage = 15);
    public function findByUser($userId);
    public function getTodayPosts();
}
