<?php
// app/Models/CourseModel.php

// id	course_id	semester 	subject_code	subject_name	is_active	created_at	updated_at	


namespace App\Models;

use CodeIgniter\Model;
class SubjectModel extends Model{
    protected $table = 'subject';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'subject_code', 'subject_name', 'semester', 'course_id', 'is_active', 'created_by', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $validationRules = [
        'subject_code' => 'required|is_unique[subject.subject_code]',
        'subject_name' => 'required|min_length[2]|max_length[100]',
        'semester' => 'required|integer',
        'course_id' => 'required|integer',
        'is_active' => 'in_list[0,1]', 
        'created_by' => 'required|integer',
    ];

    function getSubjectsByCourseAndSemester($courseId, $semester)
    {
        return $this->where('course_id', $courseId)
                    ->where('semester', $semester)
                    ->where('is_active', 1)
                    ->findAll();
    }
}