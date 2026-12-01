<?php
// app/Models/CourseModel.php

// fileds - id	course_code	course_name	description	total_semesters	is_active	created_by	created_at	updated_at	


namespace App\Models;
use CodeIgniter\Model;

class CourseModel extends Model
{
    protected $table = 'course';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'course_code', 'course_name', 'description', 'total_semesters', 'is_active', 'created_by', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'course_code' => 'required|is_unique[course.course_code]',
        'course_name' => 'required|min_length[2]|max_length[100]',
        'description' => 'permit_empty|max_length[255]',
        'total_semesters' => 'required|integer|greater_than[0]',
        'is_active' => 'in_list[0,1]', 
        'created_by' => 'required|integer',
    ];
    protected $validationMessages = [
        'course_code' => [
            'required' => 'Course code is required.',
            'is_unique' => 'Course code must be unique.',
        ],
        'course_name' => [
            'required' => 'Course name is required.',
            'min_length' => 'Course name must be at least 2 characters long.',
            'max_length' => 'Course name cannot exceed 100 characters.',
        ],
        'description' => [
            'max_length' => 'Description cannot exceed 255 characters.',
        ],
        'total_semesters' => [
            'required' => 'Total semesters is required.',
            'integer' => 'Total semesters must be an integer.',
            'greater_than' => 'Total semesters must be greater than 0.',
        ],
        'is_active' => [
            'boolean' => 'Is active must be a boolean value.',
        ],
        'created_by' => [
            'required' => 'Created by is required.',
            'integer' => 'Created by must be an integer.',
        ],
    ];
    protected $skipValidation = false;
    public function getCourses($perPage = 15, $page = 1)
    {
        return $this->orderBy('created_at', 'DESC')->paginate($perPage, 'default', $page);
    }
    public function getCourseById($id)
    {
        return $this->find($id);
    }
    public function createCourse($data)
    {
        return $this->insert($data);
    }
    public function updateCourse($id, $data)
    {
        return $this->update($id, $data);
    }
    public function deleteCourse($id)
    {
        return $this->delete($id);
    }
}