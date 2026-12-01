<?php
// app/Models/ManageLookupDataModel.php

namespace App\Models;
use CodeIgniter\Model;
class ManageLookupDataModel extends Model
{
    protected $table = 'subtag';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'name' => 'required|is_unique[subtag.name]',
    ];
    protected $validationMessages = [
        'name' => [
            'required' => 'Subtag name is required.',
            'is_unique' => 'Subtag name must be unique.',
        ],
    ];
    protected $skipValidation = false;
    public function getSubtags($perPage = 15, $page = 1)
    {
        return $this->orderBy('created_at', 'DESC')->paginate($perPage, 'default', $page);
    }
    public function getSubtagById($id)
    {
        return $this->find($id);
    }
    public function createSubtag($data)
    {
        return $this->insert($data);
    }
    public function updateSubtag($id, $data)
    {
        return $this->update($id, $data);
    }
    public function deleteSubtag($id)
    {
        return $this->delete($id);
    }
}
