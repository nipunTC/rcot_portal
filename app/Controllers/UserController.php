<?php
// app/Controllers/UserController.php

namespace App\Controllers;

use App\Models\UserModel;
// use App\Models\CourseModel;
use CodeIgniter\API\ResponseTrait;
use Config\Services;

class UserController extends BaseController
{
    use ResponseTrait;
    
    protected $userModel;
    
    public function __construct()
    {
        helper(['form', 'url', 'session']);
        
        $this->userModel = new UserModel();
        // $this->courseModel = new CourseModel();
        $this->validation = Services::validation();
        $this->session = Services::session();
    }
   
    // user login part
    public function login()
    {
        $session = \Config\Services::session();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validation->getErrors(), 400);
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return $this->fail('Invalid email or password', 401);
        }

        if (!$this->userModel->isActive($user['id'])) {
            return $this->fail('Account is inactive. Please contact support.', 403);
        }

        // user color generation based on name
        function getUserLightColor($name) {
                // Generate a hash from the name
                $hash = crc32($name);
                
                // Use hash to generate HSL values for pastel colors
                $hue = $hash % 360;           // Hue: 0-360 (color)
                $saturation = 40 + ($hash % 30);  // Saturation: 40-70% (reduced for pastel)
                $lightness = 75 + ($hash % 15);   // Lightness: 75-90% (high for pastel)
                
                // Convert HSL to RGB
                return hslToRgb($hue, $saturation, $lightness);
        }

            function hslToRgb($h, $s, $l) {
                $h /= 360;
                $s /= 100;
                $l /= 100;
                
                if ($s == 0) {
                    $r = $g = $b = $l;
                } else {
                    $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
                    $p = 2 * $l - $q;
                    $r = hue2rgb($p, $q, $h + 1/3);
                    $g = hue2rgb($p, $q, $h);
                    $b = hue2rgb($p, $q, $h - 1/3);
                }
                
                return sprintf("#%02x%02x%02x", 
                    round($r * 255), 
                    round($g * 255), 
                    round($b * 255)
                );
            }

            function hue2rgb($p, $q, $t) {
                if ($t < 0) $t += 1;
                if ($t > 1) $t -= 1;
                if ($t < 1/6) return $p + ($q - $p) * 6 * $t;
                if ($t < 1/2) return $q;
                if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;
                return $p;
            }
        // dark color for generation part
          function getUserDarkColor($name) {
                // Generate a hash from the name
                $hash = crc32($name);
                
                // Use hash to generate HSL values for darker colors
                $hue = $hash % 360;           // Hue: 0-360 (color)
                $saturation = 60 + ($hash % 20);  // Saturation: 60-80%
                $lightness = 30 + ($hash % 20);   // Lightness: 30-50%
                
                // Convert HSL to RGB
                return hslToRgb($hue, $saturation, $lightness);
          }

        $fullname = $user['first_name'] . ' ' . $user['last_name'];
        $userLightColor = getUserLightColor($fullname);
        $userDarkColor = getUserDarkColor($fullname);

        $this->session->set([
            'user_id'    => $user['id'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
            'user_type'  => $user['user_type'],
            'user_color_light' => $userLightColor,
            'user_color_dark' => $userDarkColor

        ]);

        // when user login redirect to dashboard
        if($user['role'] === 'admin'){
            return redirect()->to(site_url('/admin/dashboard'));
        } else {
           if ($user['user_type'] === 'lecturer') {
               return redirect()->to(site_url('/lecturer/dashboard'));
           } else {
               return redirect()->to(site_url('/student_dashboard'));
           }
        }
    }
    // user logout part
    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(site_url('/'));
    }
}