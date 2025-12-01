<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Roles extends BaseController
{
    public function __construct()
    {
        // Require login
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'))->send();
        }
        $CommonModel = new CommonModel();
    }

    public function index()
    {

        if (!has_any_permission(['role.view', 'role.create', 'role.edit', 'role.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = [
            'title' => 'Manage Roles',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('role_permissions/role-list', $data);
        echo view('includes/footer', $data);
    }


    public function save()
    {

        if (!has_permission('role.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $data = [
            'name'     => $this->request->getPost('role_name'),
            'description'  => $this->request->getPost('description'),
            'status'          => 1,
            'created'         => date('Y-m-d H:i:s'),
            'updated'         => date('Y-m-d H:i:s'),
        ];

        $result = insert_data('roles', $data);

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Role saved successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save Role.'
            ]);
        }
    }

    public function checkUnique()
    {
        $type = $this->request->getPost('type'); // email / phone / whatsapp
        $value = $this->request->getPost('value');

        if (!in_array($type, ['name'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid type']);
        }

        $existing = get_single_record('role', [$type => $value,'is_deleted' => 0, 'status' => 1]);

        if ($existing) {
            return $this->response->setJSON(['status' => 'taken']);
        } else {
            return $this->response->setJSON(['status' => 'available']);
        }
    }


    public function get_role_data()
    {

        if (!has_permission('role.view')) {
            return $this->response->setJSON([
                'draw' => 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $where = "WHERE is_deleted = 0";

        if (!empty($_REQUEST['search']['value'])) {
            $search = $_REQUEST['search']['value'];
            $where .= " AND (name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'name', 'description', 'id'];

        $sql = "SELECT * FROM roles $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'             => ++$no,
                'id'             => $row->id,
                'name'           => $row->name,
                'description'    => $row->description,
                'status'         => $row->status
            ];
        }

        return $this->response->setJSON([
            'draw'            => intval($_REQUEST['draw']),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }

    public function delete()
    {

        if (!has_permission('role.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');

        $updated = $this->CommonModel->update_data('roles', ['is_deleted' => 1], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Role deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete role.'
            ]);
        }
    }

    public function get_role()
    {

        if (!has_permission('role.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }
    

        $id = $this->request->getPost('id');
        $role = $this->CommonModel->get_single('roles', ['id' => $id, 'is_deleted' => 0]);

        if ($role) {
            return $this->response->setJSON(['status' => 'success', 'data' => $role]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Role not found']);
        }
    }


    public function update()
    {


        if (!has_permission('role.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');

        $name    = $this->request->getPost('role_name');
        $description    = $this->request->getPost('description');
        $whatsapp = $this->request->getPost('whatsapp');

        // Check duplicate Email
        $nameExists = $this->CommonModel->get_single('roles', [
            'name' => $name,
            'is_deleted' => 0,
            'id !=' => $id
        ]);

        if ($nameExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Role already exists.'
            ]);
        }



        // ✅ All good — prepare data for update
        $data = [
            'name'           => $name ,
            'description'    => $description,
            'updated'        => date('Y-m-d H:i:s')
        ];

        $updated = $this->CommonModel->update_data('roles', $data, ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Role updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update role.'
            ]);
        }
    }

    public function update_status()
    {

        if (!has_permission('role.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id     = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $updated = $this->CommonModel->update_data('roles', [
            'status'  => $status,
            'updated' => date('Y-m-d H:i:s')
        ], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Status updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Update failed']);
        }
    }







}
