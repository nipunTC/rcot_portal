<?php

namespace App\Controllers;

class GetCourseDataController extends BaseController
{
    public function index(): string
    {
        $courseModel = new \App\Models\CourseModel();
        $data['courses'] = $courseModel->findAll();
        return view('get_course_data', $data);
    }
}
