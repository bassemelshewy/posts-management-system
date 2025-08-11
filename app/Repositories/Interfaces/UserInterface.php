<?php

namespace App\Repositories\Interfaces;

interface UserInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function findByUsername($username);
    public function findByMobile($mobile);
    public function findByEmail($email);
    public function paginate($perPage = 15);
}
