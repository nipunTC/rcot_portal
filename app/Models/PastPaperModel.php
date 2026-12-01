<?php
// app/Models/ManageLookupDataModel.php

namespace App\Models;
use CodeIgniter\Model;
class PastPaperModel extends Model
{
    protected $table = 'paper';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['title', 'description', 'course_id','semester_id', 'subject_id', 'exam_type_id', 'year', 'month','drive_link','uploader_id', 'download_count', 'is_verified', 'verified_by', 'verified_at','is_active','created_at','updated_at'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

// get years based on selected course and subject
    public function getYearsByCourseAndSubject($courseId, $subjectId)
    {
        return $this->select('year')
                    ->where('course_id', $courseId)
                    ->where('subject_id', $subjectId)
                    ->where('is_active', 1)
                    ->distinct()
                    ->orderBy('year', 'DESC')
                    ->findAll();
    }
     public function searchPapers($filters)
        {
            $builder = $this->db->table('paper p');

            $builder->select('
                p.id,
                p.title,
                p.year,
                p.month,
                p.drive_link,
                p.download_count,
                c.course_name,
                s.semester_name,
                sub.subject_name,
                e.type_name AS exam_type
            ');

            $builder->join('course c', 'c.id = p.course_id', 'left');
            $builder->join('semester s', 's.id = p.semester_id', 'left');
            $builder->join('subject sub', 'sub.id = p.subject_id', 'left');
            $builder->join('exam_type e', 'e.id = p.exam_type_id', 'left');

            $builder->where('p.is_active', 1);

            if (!empty($filters['course'])) {
                $builder->where('p.course_id', $filters['course']);
            }

            if (!empty($filters['semester'])) {
                $builder->where('p.semester_id', $filters['semester']);
            }

            if (!empty($filters['subject'])) {
                $builder->where('p.subject_id', $filters['subject']);
            }

            if (!empty($filters['exam_type'])) {
                $builder->where('p.exam_type_id', $filters['exam_type']);
            }

            if (!empty($filters['year'])) {
                $builder->where('p.year', $filters['year']);
            }

            $builder->orderBy('p.year', 'DESC');

            return $builder->get()->getResultArray();
        }
}   