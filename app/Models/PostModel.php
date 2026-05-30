<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PostModel — the SUT for PostModelTest.
 *
 * Demonstrates a typical CI4 model: allowedFields, validation rules,
 * automatic timestamps, and one custom finder method.
 */
class PostModel extends Model
{
    protected $table         = 'posts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['title', 'body'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title' => 'required|min_length[2]|max_length[200]',
        'body'  => 'required|min_length[2]',
    ];

    public function findByTitle(string $title): ?array
    {
        return $this->where('title', $title)->first();
    }
}
