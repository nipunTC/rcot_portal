<?php

namespace App\Controllers;

class PastPaperController extends BaseController
{
    public function index()
    {
            $data['title'] = 'Manage Past Papers';
            // load course list
            $courseModel = new \App\Models\CourseModel();
            $data['courses'] = $courseModel->findAll();

            return view('admin/add_pastpaper', $data);
        }
        public function getSubjects($courseId) {
        $subjectModel = new \App\Models\SubjectModel();  // Fixed variable name
        $subjects = $subjectModel->where('course_id', $courseId)->findAll();
        
        if ($subjects) {
            return $this->response->setJSON(['subjects' => $subjects]);
        } else {
            return $this->response->setJSON(['subjects' => []]);  // Return empty array instead of 404
        }
    }
    public function addPastpaper(){
        $pastPaperModel = new \App\Models\PastPaperModel();
        
        // Get all form data to var
        $paperTitle = $this->request->getPost('courseTitle');
        $courseId = $this->request->getPost('course');
        $paperSemester = $this->request->getPost('course_semester');
        $paperSubjectId = $this->request->getPost('subject');
        $paperExamType = $this->request->getPost('exam_type');
        $paperYear = $this->request->getPost('exam_year');
        $paperMonth = $this->request->getPost('exam_month');
        $driveLink = $this->request->getPost('drive_url');
        $uploader = $this->request->getPost('uploader_id');
        $verifiedBy = $this->request->getPost('uploader_id');
        $isActive = true;
        
        // Validation
        if (empty($paperTitle) || empty($courseId) || empty($paperSemester) || 
            empty($paperSubjectId) || empty($paperExamType) || empty($paperYear) || 
            empty($paperMonth) || empty($driveLink) || empty($uploader)) {
            return redirect()->back()->with('error', 'All fields are required.')->withInput();
        }
        
        // Check if paper already exists
        $existingPaper = $pastPaperModel
            ->where('course_id', $courseId)
            ->where('semester_id', $paperSemester)
            ->where('subject_id', $paperSubjectId)
            ->where('exam_type_id', $paperExamType)
            ->where('year', $paperYear)
            ->where('month', $paperMonth)
            ->first();
        
        if ($existingPaper) {
            return redirect()->back()->with('error', 'This past paper already exists in the system.')->withInput();
        }
        
        // Prepare data array
        $data = [
            'title'           => $paperTitle,
            'course_id'       => $courseId,
            'semester_id'     => $paperSemester,
            'subject_id'      => $paperSubjectId,
            'exam_type_id'    => $paperExamType,
            'year'            => $paperYear,
            'month'           => $paperMonth,
            'drive_link'      => $driveLink,
            'uploader_id'     => $uploader,
            'download_count'  => 0,
            'is_verified'     => 1, // Set to 0 until verified by admin
            'verified_by'     => $uploader, // Fixed typo from $uploade to $uploader
            'verified_at'     => date('Y-m-d H:i:s'),
            'is_active'       => $isActive,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s')
        ];
        
        // Insert data
        if ($pastPaperModel->insert($data)) {
            return redirect()->to('/pastpapers')->with('success', 'Past paper added successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to add past paper. Please try again.')->withInput();
        }
    }

    // viewPasspapers 
    public function viewPassPaers()
    {
        $pastPaperModel = new \App\Models\PastPaperModel();
        
        // Pagination configuration
        $perPage = 10;
        
        // Get filter parameters
        $filters = [
            'search' => $this->request->getVar('search'),
            'verified' => $this->request->getVar('verified'),
            'active' => $this->request->getVar('active'),
            'course_id' => $this->request->getVar('course_id'),
            'semester_id' => $this->request->getVar('semester_id'),
            'subject_id' => $this->request->getVar('subject_id'),
            'exam_type_id' => $this->request->getVar('exam_type_id'),
            'year' => $this->request->getVar('year'),
            'month' => $this->request->getVar('month'),
            'sort_by' => $this->request->getVar('sort_by') ?? 'id',
            'sort_order' => $this->request->getVar('sort_order') ?? 'DESC'
        ];
        
        // Build query with filters
        $query = $pastPaperModel;
        
        if (!empty($filters['search'])) {
            $query->groupStart()
                ->like('title', $filters['search'])
                ->orLike('course_id', $filters['search'])
                ->orLike('semester_id', $filters['search'])
                ->orLike('subject_id', $filters['search'])
                ->orLike('exam_type_id', $filters['search'])
                ->orLike('year', $filters['search'])
                ->orLike('month', $filters['search'])
                ->orLike('uploader_id', $filters['search'])
                ->groupEnd();
        }
        
        if ($filters['verified'] !== null && $filters['verified'] !== '') {
            $query->where('is_verified', $filters['verified']);
        }
        
        if ($filters['active'] !== null && $filters['active'] !== '') {
            $query->where('is_active', $filters['active']);
        }
        
        if (!empty($filters['course_id'])) {
            $query->where('course_id', $filters['course_id']);
        }
        
        if (!empty($filters['semester_id'])) {
            $query->where('semester_id', $filters['semester_id']);
        }
        
        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }
        
        if (!empty($filters['exam_type_id'])) {
            $query->where('exam_type_id', $filters['exam_type_id']);
        }
        
        if (!empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }
        
        if (!empty($filters['month'])) {
            $query->where('month', $filters['month']);
        }
        
        // Apply sorting
        $allowedSortFields = ['id', 'title', 'course_id', 'semester_id', 'subject_id', 
                            'exam_type_id', 'year', 'month', 'uploader_id', 
                            'download_count', 'is_verified', 'is_active', 'created_at'];
        if (in_array($filters['sort_by'], $allowedSortFields)) {
            $query->orderBy($filters['sort_by'], $filters['sort_order']);
        } else {
            $query->orderBy('id', 'DESC');
        }
        
        // Get paginated results
        $data['pastPapers'] = $query->paginate($perPage);
        $data['pager'] = $pastPaperModel->pager;
        $data['total'] = $pastPaperModel->countAllResults(false);
        $data['perPage'] = $perPage;
        $data['currentPage'] = $this->request->getVar('page') ?? 1;
        
        // Statistics
        $data['totalPapers'] = $pastPaperModel->countAll();
        $data['verifiedPapers'] = $pastPaperModel->where('is_verified', 1)->countAllResults();
        $data['pendingPapers'] = $pastPaperModel->where('is_verified', 0)->countAllResults();
        $data['activePapers'] = $pastPaperModel->where('is_active', 1)->countAllResults();
        
        // Pass filters back to view
        $data['filters'] = $filters;
        
        return view('admin/view_pastpapers', $data);
        
       
    }

    // get subjects based on course and semester
    public function getSubjectsByCourseAndSemester($courseId, $semesterId) {
            $subjectModel = new \App\Models\SubjectModel();
            $subjects = $subjectModel->where('course_id', $courseId)
                                    ->where('semester_id', $semesterId)
                                    ->findAll();
            
            if ($subjects) {
                return $this->response->setJSON(['subjects' => $subjects]);
            } else {
                return $this->response->setJSON(['subjects' => []]);  // Return empty array instead of 404
            }
        }

        // public search papers function
        public function searchPapers()
        {
            $filters = [
                'course'    => $this->request->getPost('course'),
                'semester'  => $this->request->getPost('semester'),
                'subject'   => $this->request->getPost('subject'),
                'exam_type' => $this->request->getPost('exam_type'),
                'year'      => $this->request->getPost('year')
            ];

            $pastPaperModel = new \App\Models\PastPaperModel();
            $papers = $pastPaperModel->searchPapers($filters);
            if (!empty($papers)) {
                return $this->response->setJSON(['papers' => $papers]);
            } else {
                return $this->response->setJSON(['papers' => []]);  // Return empty array instead of 404
            }
        }
        // pastpaper approval function and rejection function
        public function approve($id)
        {
            $pastPaperModel = new \App\Models\PastPaperModel();
            $paper = $pastPaperModel->find($id);

            if (!$paper) {
                return redirect()->back()->with('error', 'Past paper not found.');
            }

            $data = [
                'is_verified' => 1,
                'verified_by' => session()->get('user_id'), // Assuming you have user session
                'verified_at' => date('Y-m-d H:i:s')
            ];

            if ($pastPaperModel->update($id, $data)) {
                return redirect()->back()->with('success', 'Past paper approved successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to approve past paper. Please try again.');
            }
        }
        // rejection function
        public function reject($id)
        {
            $pastPaperModel = new \App\Models\PastPaperModel();
            $paper = $pastPaperModel->find($id);

            if (!$paper) {
                return redirect()->back()->with('error', 'Past paper not found.');
            }

            $data = [
                'is_verified' => 0,
                'verified_by' => session()->get('user_id'), // Assuming you have user session
                'verified_at' => date('Y-m-d H:i:s')
            ];

            if ($pastPaperModel->update($id, $data)) {
                return redirect()->back()->with('success', 'Past paper rejected successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to reject past paper. Please try again.');
            }
        }
        // pastpaper update function
        public function update()
        {   

            $id = $this->request->getPost('id');

            $pastPaperModel = new \App\Models\PastPaperModel();

            $paper = $pastPaperModel->find($id);

            if (!$paper) {
                return redirect()->back()->with('error', 'Past paper not found.');
            }

            // Get all form data to var
            $paperTitle = $this->request->getPost('title');
            $courseId = $this->request->getPost('course_id');
            $paperSemester = $this->request->getPost('semester_id');
            $paperSubjectId = $this->request->getPost('subject_id');
            $paperExamType = $this->request->getPost('exam_type_id');
            $paperYear = $this->request->getPost('year');
            $paperMonth = $this->request->getPost('month');
            $driveLink = $this->request->getPost('drive_link');

            

            // Validation
            if (empty($paperTitle) || empty($courseId) || empty($paperSemester) || 
                empty($paperSubjectId) || empty($paperExamType) || empty($paperYear) || 
                empty($paperMonth) || empty($driveLink)) {
                return redirect()->back()->with('error', 'All fields are required.')->withInput();
            }

            // Prepare data array
            $data = [
                'title'           => $paperTitle,
                'course_id'       => $courseId,
                'semester_id'     => $paperSemester,
                'subject_id'      => $paperSubjectId,
                'exam_type_id'    => $paperExamType,
                'year'            => $paperYear,
                'month'           => $paperMonth,
                'drive_link'      => $driveLink,
                'updated_at'      => date('Y-m-d H:i:s')
            ];

            // Update data
            if ($pastPaperModel->update($id, $data)) {
                return redirect()->to('/admin/pastpaper-list')->with('success', 'Past paper updated successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to update past paper. Please try again.')->withInput();
            }
        }
        // update download count function
        public function incrementDownloadCount($id)
        {
            $pastPaperModel = new \App\Models\PastPaperModel();
            $paper = $pastPaperModel->find($id);

            if (!$paper) {
                return redirect()->back()->with('error', 'Past paper not found.');
            }

            $newCount = $paper['download_count'] + 1;

            if ($pastPaperModel->update($id, ['download_count' => $newCount])) {
                return redirect()->back()->with('success', 'Download count updated successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to update download count. Please try again.');
            }
        }
        // toggle status function
        public function toggleStatus($id)
        {
            $pastPaperModel = new \App\Models\PastPaperModel();
            $paper = $pastPaperModel->find($id);

            if (!$paper) {
                return redirect()->back()->with('error', 'Past paper not found.');
            }

            $newStatus = !$paper['is_active'];

            if ($pastPaperModel->update($id, ['is_active' => $newStatus])) {
                $statusText = $newStatus ? 'activated' : 'deactivated';
                return redirect()->back()->with('success', "Past paper has been {$statusText} successfully.");
            } else {
                return redirect()->back()->with('error', 'Failed to update past paper status. Please try again.');
            }
        }
    // function to show pending approval papers
    public function pendingApprovalPapers()
    {
        $pastPaperModel = new \App\Models\PastPaperModel();
        $data['pendingPapers'] = $pastPaperModel->where('is_verified', 0)->findAll();
        return view('admin/approvel_pastpapers', $data);
    }
}