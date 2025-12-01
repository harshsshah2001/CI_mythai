<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Users extends BaseController
{
    public function __construct()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'))->send();
        }
        $this->CommonModel = new CommonModel();
    }

    public function index()
    {

        if (!has_any_permission(['user.view', 'user.create', 'user.edit', 'user.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = [
            'title' => 'Manage Users',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('role_permissions/user-list', $data);
        echo view('includes/footer', $data);
    }

    public function get_users_data()
    {

        if (!has_permission('user.view')) {
            return $this->response->setJSON(['draw' => 0, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => []]);
        }


        $where = "WHERE is_deleted = 0";

        if (!empty($_REQUEST['search']['value'])) {
            $search = $_REQUEST['search']['value'];
            $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'name', 'email', 'phone', 'id'];

        $sql = "SELECT * FROM users $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'    => ++$no,
                'id'    => $row->id,
                'name'  => $row->name,
                'email' => $row->email,
                'phone' => $row->phone,
                'status' => $row->status
            ];
        }

        return $this->response->setJSON([
            'draw'            => intval($_REQUEST['draw']),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }

    public function save()
    {

        if (!has_permission('user.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }


        $name     = $this->request->getPost('name');
        $email    = $this->request->getPost('email');
        $phone    = $this->request->getPost('phone');
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        $role_id  = $this->request->getPost('role_id');

        // Email Duplicate Check
        $checkEmail = $this->CommonModel->get_single('users', ['email' => $email, 'is_deleted' => 0]);
        if ($checkEmail) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email already exists.'
            ]);
        }

        $userData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'status' => 1,
            'is_deleted' => 0,
            'created' => date('Y-m-d H:i:s'),
            'updated' => date('Y-m-d H:i:s')
        ];

        $user_id = $this->CommonModel->insert_data('users', $userData);

        if ($user_id) {
            // Assign Role
            $this->CommonModel->insert_data('user_roles', [
                'user_id' => $user_id,
                'role_id' => $role_id
            ]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User saved successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save user.'
            ]);
        }
    }

    public function get_user()
    {

        if (!has_permission('user.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }

        $id = $this->request->getPost('id');
        $user = $this->CommonModel->get_single('users', ['id' => $id, 'is_deleted' => 0]);
        $user_role = $this->CommonModel->get_single('user_roles', ['user_id' => $id]);

        if ($user) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $user,
                'role_id' => $user_role ? $user_role->role_id : null
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'User not found.'
            ]);
        }
    }

    public function update()
    {

        if (!has_permission('user.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }

        $id    = $this->request->getPost('id');
        $name  = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $phone = $this->request->getPost('phone');
        $role_id = $this->request->getPost('role_id');
        $password = $this->request->getPost('password');

        // Email Duplicate Check
        $checkEmail = $this->CommonModel->get_single('users', [
            'email' => $email,
            'is_deleted' => 0,
            'id !=' => $id
        ]);
        if ($checkEmail) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email already exists.'
            ]);
        }

        $updateData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'updated' => date('Y-m-d H:i:s')
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $updated = $this->CommonModel->update_data('users', $updateData, ['id' => $id]);

        if ($updated) {
            // Update Role
            $this->CommonModel->update_data('user_roles', ['role_id' => $role_id], ['user_id' => $id]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update user.'
            ]);
        }
    }

    public function delete()
    {

        if (!has_permission('user.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }

        $id = $this->request->getPost('id');

        $updated = $this->CommonModel->update_data('users', [
            'is_deleted' => 1,
            'updated' => date('Y-m-d H:i:s')
        ], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete user.'
            ]);
        }
    }

    public function update_status()
    {

        if (!has_permission('user.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Access Denied']);
        }

        $id     = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $updated = $this->CommonModel->update_data('users', [
            'status' => $status,
            'updated' => date('Y-m-d H:i:s')
        ], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Status updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update status']);
        }
    }
}
