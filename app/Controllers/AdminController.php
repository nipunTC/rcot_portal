<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    public function index(): string
    {
        // title page admin dashboard
        $data['title'] = 'Admin Dashboard';
        $userModel = new \App\Models\UserModel();
        $data['totalStudentUsers'] = $userModel->where('user_type', 'student')->countAllResults();
        $data['totalLecturerUsers'] = $userModel->where('user_type', 'lecturer')->countAllResults();
        return view('admin/dashboard', $data);
    }
    public function manage_users(): string
    {
        // title page admin settings
        $data['title'] = 'Manage Users';
        // load user model
        $userModel = new \App\Models\UserModel();
        $perPage = $this->request->getGet('per_page') ?? 15;
         $data['users'] = $userModel->paginate($perPage);
         $data['pager'] = $userModel->pager;
        return view('admin/manage_users', $data);
    }
    // edit user
    public function edit_user($id): string
    {
        // title page admin edit user
        $data['title'] = 'Edit User';
        // load user model
        $userModel = new \App\Models\UserModel();
        $data['user'] = $userModel->find($id); 
        return view('admin/edit_user', $data);
    }
    // update user
   public function updateUser($id)
{
    $userModel = new \App\Models\UserModel();
    $session = \Config\Services::session();
    
    // Find the user first
    $user = $userModel->find($id);
    if (!$user) {
        $session->setFlashdata('error', 'User not found');
        return redirect()->to('/admin/manage-users');
    }
    
    // Validation rules
    $validationRules = [
        'first_name' => 'required|min_length[2]|max_length[50]',
        'last_name' => 'required|min_length[2]|max_length[50]',
        'email' => "required|valid_email|is_unique[user.email,id,{$id}]",
        'registration_no' => "permit_empty|is_unique[user.registration_no,id,{$id}]",
        'role' => 'required|in_list[admin,contributor,user]',
        'user_type' => 'permit_empty|in_list[student,lecturer]',
        'is_active' => 'required|in_list[0,1]'
    ];
    
    // Add password validation only if password is provided
    if ($this->request->getPost('password')) {
        $validationRules['password'] = 'min_length[6]|matches[confirm_password]';
        $validationRules['confirm_password'] = 'matches[password]';
    }
    
    // Run validation
    if (!$this->validate($validationRules)) {
        $session->setFlashdata('errors', $this->validator->getErrors());
        $session->setFlashdata('old', $this->request->getPost());
        return redirect()->to('/admin/edit-user/' . $id);
    }
    
    // Prepare data
    $data = [
        'first_name' => $this->request->getPost('first_name'),
        'last_name' => $this->request->getPost('last_name'),
        'email' => $this->request->getPost('email'),
        'registration_no' => $this->request->getPost('registration_no'),
        'role' => $this->request->getPost('role'),
        'user_type' => $this->request->getPost('user_type'),
        'is_active' => $this->request->getPost('is_active'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Update password if provided
    if ($this->request->getPost('password')) {
        $data['password_hash'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
    }
    
    // Get database instance
    $db = \Config\Database::connect();
    
    try {
        // Try to update
        $builder = $db->table('user');
        $builder->where('id', $id);
        $results = $builder->update($data);
        
        if ($results) {
            $session->setFlashdata('success', 'User updated successfully.');
            return redirect()->to('/admin/manage-users');
        } else {
            // Get the actual database error
            $error = $db->error();
            
            // Create error message with actual database error
            $errorMessage = 'Failed to update user. ';
            
            if (!empty($error['message'])) {
                $errorMessage .= 'Database Error: ' . $error['message'];
            } elseif (!empty($userModel->errors())) {
                $errorMessage .= 'Model Error: ' . print_r($userModel->errors(), true);
            } else {
                $errorMessage .= 'Unknown error occurred.';
            }
            
            $session->setFlashdata('error', $errorMessage);
            $session->setFlashdata('old', $this->request->getPost());
            
            return redirect()->to('/admin/edit-user/' . $id);
        }
        
    } catch (\Exception $e) {
        // Catch any exceptions
        $errorMessage = 'Failed to update user. Error: ' . $e->getMessage();
        $session->setFlashdata('error', $errorMessage);
        $session->setFlashdata('old', $this->request->getPost());
        return redirect()->to('/admin/edit-user/' . $id);
    }
}
    //delete user
    public function delete_user($id)
    {
        $userModel = new \App\Models\UserModel();
        $userModel->delete($id);
        return redirect()->to('/admin/manage-users')->with('success', 'User deleted successfully.');
    }
    //add new user
    public function add_user()
    {
        // title page admin add user
        $data['title'] = 'Add New User';
        return view('admin/add_user', $data);
    }
    // add user post
    public function addUserPost()
    {
        $userModel = new \App\Models\UserModel();
        $session = session();
        
        // Validation rules
        $validationRules = [
            'first_name' => 'required|min_length[2]|max_length[50]',
            'last_name' => 'required|min_length[2]|max_length[50]',
            'email' => 'required|valid_email|is_unique[user.email]',
            'registration_no' => 'required|is_unique[user.registration_no]',
            'password' => 'required|min_length[6]|matches[re_password]',
            're_password' => 'required|matches[password]',
            'role' => 'required|in_list[admin,moderator,user]',
            'user_type' => 'required|in_list[student,lecturer]',
            'is_active' => 'required|in_list[0,1]'
        ];
        
        // Validation messages
        $validationMessages = [
            'email' => [
                'is_unique' => 'This email is already registered.'
            ],
            'registration_no' => [
                'is_unique' => 'This registration number is already registered.'
            ],
            'password' => [
                'matches' => 'Passwords do not match.'
            ]
        ];
        
        // Validate
        if (!$this->validate($validationRules, $validationMessages)) {
            // Store errors in session
            $session->setFlashdata('errors', $this->validator->getErrors());
            $session->setFlashdata('old', $this->request->getPost());
            
            return redirect()->back()->withInput();
        }
        
        // Prepare data
        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name' => $this->request->getPost('last_name'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'is_active' => $this->request->getPost('is_active'),
            'user_type' => $this->request->getPost('user_type'),
            'registration_no' => $this->request->getPost('registration_no'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),

        ];
        
        try {
            $result = $userModel->insert($data);
            
            if ($result) {
                $session->setFlashdata('success', 'User added successfully.');
                return redirect()->to('/admin/manage-users');
            } else {
                $session->setFlashdata('error', 'Failed to add user. Please try again.');
                $session->setFlashdata('old', $this->request->getPost());
                return redirect()->back();
            }
            
        } catch (\Exception $e) {
            log_message('error', 'User addition error: ' . $e->getMessage());
            
            $session->setFlashdata('error', 'An error occurred: ' . $e->getMessage());
            $session->setFlashdata('old', $this->request->getPost());
            return redirect()->back();
        }
    }
 public function search()
    {
        $userModel = new \App\Models\UserModel();

        $textbox   = $this->request->getPost('search_text');
        $userType  = $this->request->getPost('type_filter');
        $userRole  = $this->request->getPost('role_filter');
        $userStatus= $this->request->getPost('status_filter');

        $perPage = $this->request->getGet('per_page') ?? 15;

        // --- Apply filters ---
        if (!empty($userType)) {
            $userModel->where('user_type', $userType);
        }

        if (!empty($userRole)) {
            $userModel->where('role', $userRole);
        }

        if (!empty($userStatus)) {
            $userModel->where('is_active', $userStatus);
        }

        // --- Search text ---
        if (!empty($textbox)) {
            $userModel->groupStart()
                ->like('first_name', $textbox)
                ->orLike('last_name', $textbox)
                ->orLike('email', $textbox)
                ->orLike('registration_no', $textbox)
            ->groupEnd();
        }

        // --- Pagination ---
        $data['users'] = $userModel->paginate($perPage);
        $data['pager'] = $userModel->pager;

        return view('admin/manage_users', $data);
    }



}
