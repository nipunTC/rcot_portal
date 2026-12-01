<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
         $courseModel = new \App\Models\CourseModel();
        $data['courses'] = $courseModel->findAll();
        return view('home', $data);
    }

    public function notFound()
    {
        return view('admin/error_404');
    }
}
