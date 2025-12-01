<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Permissions extends BaseController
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

        if (!has_any_permission(['permission.view', 'permission.create', 'permission.edit', 'permission.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }


        $data = [
            'title' => 'Manage Permissions',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('role_permissions/permission-list', $data);
        echo view('includes/footer', $data);
    }

    public function save()
    {

        if (!has_permission('permission.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $data = [
            'key'         => $this->request->getPost('key'),
            'description' => $this->request->getPost('description'),
            'status'      => 1,
            'created'     => date('Y-m-d H:i:s'),
            'updated'     => date('Y-m-d H:i:s'),
        ];

        $result = insert_data('permissions', $data);

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Permission saved successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save Permission.'
            ]);
        }
    }

    public function checkUnique()
    {
        $type  = $this->request->getPost('type'); // Only 'key' here
        $value = $this->request->getPost('value');

        if (!in_array($type, ['key'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid type']);
        }                                                                                                                       

        $existing = get_single_record('permissions', [$type => $value, 'is_deleted' => 0, 'status' => 1]);

        if ($existing) {
            return $this->response->setJSON(['status' => 'taken']);
        } else {
            return $this->response->setJSON(['status' => 'available']);
        }
    }

    public function get_permission_data()
    {

        if (!has_permission('permission.view')) {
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
            $where .= " AND (key LIKE '%$search%' OR description LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'key', 'description', 'id'];

        $sql = "SELECT * FROM permissions $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'          => ++$no,
                'id'          => $row->id,
                'key'         => $row->key,
                'description' => $row->description,
                'status'      => $row->status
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

        if (!has_permission('permission.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');

        $updated = $this->CommonModel->update_data('permissions', ['is_deleted' => 1], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Permission deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete permission.'
            ]);
        }
    }

    public function get_permission()
    {


        if (!has_permission('permission.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');
        $permission = $this->CommonModel->get_single('permissions', ['id' => $id, 'is_deleted' => 0]);

        if ($permission) {
            return $this->response->setJSON(['status' => 'success', 'data' => $permission]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission not found']);
        }
    }

    public function update()
    {

        if (!has_permission('permission.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');

        $key         = $this->request->getPost('key');
        $description = $this->request->getPost('description');

        // Check duplicate Key
        $keyExists = $this->CommonModel->get_single('permissions', [
            'key' => $key,
            'is_deleted' => 0,
            'id !=' => $id
        ]);

        if ($keyExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Permission key already exists.'
            ]);
        }

        // ✅ All good — prepare data for update
        $data = [
            'key'         => $key,
            'description' => $description,
            'updated'     => date('Y-m-d H:i:s')
        ];

        $updated = $this->CommonModel->update_data('permissions', $data, ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Permission updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update permission.'
            ]);
        }
    }

    public function update_status()
    {

        if (!has_permission('permission.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id     = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $updated = $this->CommonModel->update_data('permissions', [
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
