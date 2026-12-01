<?php

namespace App\Controllers;

class ManageLookupDataController extends BaseController
{
    public function index(): string
    {
        $data['title'] = 'Manage Lookup Data';
        // load course list
        $courseModel = new \App\Models\CourseModel();
        $data['courses'] = $courseModel->findAll();
        // load subject list
        $subjectModel = new \App\Models\SubjectModel();
        $data['subjects'] = $subjectModel->findAll();

        // subjects list pagination

        $perPage = $this->request->getGet('per_page') ?? 15;
        $data['subtags'] = $subjectModel->paginate($perPage);
        $data['pager'] = $subjectModel->pager;
        return view('admin/manage_lookup_data', $data);    
    }
    // add course function
    public function addCourse()
    {
        $courseModel = new \App\Models\CourseModel();
        $courseCode = $this->request->getPost('course_code');
        $courseName = $this->request->getPost('course_name');
        $description = $this->request->getPost('description');
        $totalSemesters = $this->request->getPost('total_semesters');
        $isActive = $this->request->getPost('is_active');

        if ($courseName) {
            $courseModel->save([
                'course_code' => $courseCode,
                'course_name' => $courseName,
                'description' => $description,
                'total_semesters' => $totalSemesters,
                'is_active' => $isActive,
                'created_by' => session()->get('user_id')
            ]);
            return redirect()->to('/admin/manage-subtags')->with('success', 'Course added successfully');
        }
        return redirect()->to('/admin/manage-subtags')->with('error', 'Course name is required');
    }
    // edit course function
    public function editCourse($id)
    {
        $courseModel = new \App\Models\CourseModel();
        
        // Get existing course data
        $existingCourse = $courseModel->find($id);
        
        if (!$existingCourse) {
            return redirect()->back()->with('error', 'Course not found');
        }
        
        // Get posted data
        $courseCode = $this->request->getPost('course_code');
        $courseName = $this->request->getPost('course_name');
        $description = $this->request->getPost('description');
        $totalSemesters = $this->request->getPost('total_semesters');
        $isActive = $this->request->getPost('is_active');
        
        // Initialize update data array
        $updateData = [];
        
        // Find changed fields
        if ($existingCourse['course_code'] != $courseCode) {
            $updateData['course_code'] = $courseCode;
        }
        
        if ($existingCourse['course_name'] != $courseName) {
            $updateData['course_name'] = $courseName;
        }
        
        if ($existingCourse['description'] != $description) {
            $updateData['description'] = $description;
        }
        
        if ($existingCourse['total_semesters'] != $totalSemesters) {
            $updateData['total_semesters'] = $totalSemesters;
        }
        
        if ($existingCourse['is_active'] != $isActive) {
            $updateData['is_active'] = $isActive;
        }
        
        // Check if any fields were changed
        if (empty($updateData)) {
            return redirect()->back()->with('info', 'No changes were made');
        }
        
        // Update only changed fields
        if ($courseModel->update($id, $updateData)) {
            return redirect()->to('/admin/manage-subtags')->with('success', 'Course updated successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to update course');
        }
    }
    // get getCourseSemesters function
    public function getCourseSemesters($courseId)
    {
        $courseModel = new \App\Models\CourseModel();
        $course = $courseModel->find($courseId);
        if ($course) {
            return $this->response->setJSON(['total_semesters' => $course['total_semesters']]);
        } else {
            return $this->response->setJSON(['error' => 'Course not found'], 404);
        }
    }
    
    // add subject function
    public function addSubject()
    {
        $subjectModel = new \App\Models\SubjectModel();
        $courseId = $this->request->getPost('course_id');
        $subjectName = $this->request->getPost('subject_name');
        $semester = $this->request->getPost('semester');
        $subjectCode = $this->request->getPost('subject_code');
        $isActive = $this->request->getPost('is_active');

        if ($subjectName) {
            $subjectModel->save([
                'course_id' => $courseId,
                'subject_name' => $subjectName,
                'semester' => $semester,
                'subject_code' => $subjectCode,
                'is_active' => $isActive,
                'created_by' => session()->get('user_id')
            ]);
            return redirect()->to('/admin/manage-subtags')->with('success', 'Subject added successfully');
        }
        return redirect()->to('/admin/manage-subtags')->with('error', 'Subject name is required');
    }
    // get exam types based on course and semester
   public function getExamTypes($courseId)
    {
        try {
            $courseId = (int)$courseId; // Ensure courseId is an integer
            $examTypeModel = new \App\Models\ExamTypesModel();

            return $this->response->setJSON(
                $examTypeModel->getExamTypesByCourse($courseId)
            );

        } catch (\Throwable $e) {
            log_message('error', 'Model Error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => false,
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    // load subjects based on selected course and semester
    public function getSubjects($courseId, $semester)
    {
        try {
            $courseId = (int)$courseId; // Ensure courseId is an integer
            $semester = (int)$semester; // Ensure semester is an integer
            $subjectModel = new \App\Models\SubjectModel();

            return $this->response->setJSON(
                $subjectModel->getSubjectsByCourseAndSemester($courseId, $semester)
            );

        } catch (\Throwable $e) {
            log_message('error', 'Model Error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => false,
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }
    // get years based on selected course and semester
    public function getYears($courseId, $subjectId)
    {
        try {
            $courseId = (int)$courseId; // Ensure courseId is an integer
            $subjectId = (int)$subjectId; // Ensure subjectId is an integer
            $pastPaperModel = new \App\Models\PastPaperModel();

            return $this->response->setJSON(
                $pastPaperModel->getYearsByCourseAndSubject($courseId, $subjectId)
            );

        } catch (\Throwable $e) {
            log_message('error', 'Model Error: ' . $e->getMessage());

            return $this->response->setJSON([
                'status' => false,
                'error' => $e->getMessage()
            ])->setStatusCode(500);
        }
    }
}
