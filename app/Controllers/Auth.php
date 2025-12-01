<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('logged_in')) {
            return redirect()->to(base_url());
        }
    
        return view('auth/login', ['title' => 'Admin Login']);
    }
    

    public function checkLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
    
        if (empty($email) || empty($password)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email and Password are required.'
            ]);
        }
    
        $admin = get_single_record('users', [
            'email' => $email,
            'status' => 1
        ]);
    
        if ($admin) {
            if (password_verify($password, $admin->password)) {
                // Set basic session
                session()->set([
                    'logged_in'  => true,
                    'user_id'    => $admin->id,
                    'user_name'  => $admin->name,
                    'user_email' => $admin->email,
                ]);
    
                // 🚀 FETCH ROLES & PERMISSIONS USING CUSTOM QUERY
                $sql = "
                    SELECT permissions.key 
                    FROM user_roles 
                    JOIN role_permissions ON role_permissions.role_id = user_roles.role_id
                    JOIN permissions ON permissions.id = role_permissions.permission_id
                    WHERE user_roles.user_id = {$admin->id}
                    AND permissions.status = 1
                    AND permissions.is_deleted = 0
                ";

              
                $permissionsData = $this->CommonModel->custom_query($sql);

    
              
                    $permissions = [];
                    foreach ($permissionsData as $perm) {
                        $permissions[] = $perm->key;
                    }
    
                // Save permissions into session
                session()->set('user_permissions', $permissions);
    
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Login successful!',
                    'redirect' => base_url()
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Incorrect password.'
                ]);
            }
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Admin account not found or inactive.'
            ]);
        }
    }
    


    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('auth/login'));
    }

}
