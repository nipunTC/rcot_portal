<?php
// app/Models/CourseModel.php

// id	course_id	semester 	subject_code	subject_name	is_active	created_at	updated_at	


namespace App\Models;

use CodeIgniter\Model;
class ExamTypesModel extends Model{
    protected $table = 'exam_type';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'type_name', 'description', 'is_active', 'created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $validationRules = [
        'type_name' => 'required|min_length[2]|max_length[100]',
        'description' => 'permit_empty',
        'is_active' => 'in_list[0,1]',
        'created_at' => 'permit_empty',
    ];

    // get exam types based on course
    public function getExamTypesByCourse($courseId)
    {
        $builder = $this->db->table('exam_type');

        $builder->select('exam_type.id, exam_type.type_name');

        $builder->join(
            'paper',
            'paper.exam_type_id = exam_type.id',
            'inner'
        );

        $builder->where('paper.course_id', $courseId);
        $builder->where('paper.is_active', 1);
        $builder->where('exam_type.is_active', 1);

        $builder->distinct();
        $builder->orderBy('exam_type.type_name', 'ASC');

        $query = $builder->get();

        return $query->getResultArray();
    }

}