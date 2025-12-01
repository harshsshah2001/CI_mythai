<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class RolePermissions extends BaseController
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
        $data = [
            'title' => 'Role Permissions',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('role_permissions/role-permission-list', $data);
        echo view('includes/footer', $data);
    }

    public function get_roles()
    {
        $where = "WHERE is_deleted = 0";

        if (!empty($_REQUEST['search']['value'])) {
            $search = $_REQUEST['search']['value'];
            $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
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
            ];
        }

        return $this->response->setJSON([
            'draw'            => intval($_REQUEST['draw']),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }

    public function get_permissions_by_role()
    {
        $role_id = $this->request->getPost('role_id');

        // All permissions
        $all_permissions = $this->CommonModel->get_by_condition('permissions', ['is_deleted' => 0, 'status' => 1]);

        // Assigned permissions
        $assigned = $this->CommonModel->custom_query("
            SELECT permission_id FROM role_permissions WHERE role_id = $role_id
        ");

        $assigned_ids = array_map(function($a) {
            return $a->permission_id;
        }, $assigned);

        return $this->response->setJSON([
            'status' => 'success',
            'permissions' => $all_permissions,
            'assigned' => $assigned_ids
        ]);
    }

    public function save_permissions()
    {
        $role_id = $this->request->getPost('role_id');
        $permissions = $this->request->getPost('permissions');

        // Clear old permissions
        $this->CommonModel->delete_data('role_permissions', ['role_id' => $role_id]);

        // Insert new ones
        if (!empty($permissions)) {
            foreach ($permissions as $permission_id) {
                $this->CommonModel->insert_data('role_permissions', [
                    'role_id' => $role_id,
                    'permission_id' => $permission_id
                ]);
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Permissions updated successfully.'
        ]);
    }
}
