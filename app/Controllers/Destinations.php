<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Destinations extends BaseController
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

        if (!has_any_permission(['destination.view', 'destination.create', 'destination.edit', 'destination.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = [
            'title' => 'Manage Destinations',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('destinations/destination-list', $data);
        echo view('includes/footer', $data);
    }

    public function get_destination_options()
    {
        if (!has_permission('destination.view')) {
            return $this->response->setJSON(['html' => '']);
        }
    
        $filter = ["is_deleted" => 0];
        $destinations = $this->CommonModel->get_by_condition('destinations', $filter);
    
        // Step 1: Build a parent map
        $tree = [];
        $orphans = [];
    
        // Create list of all destination IDs
        $all_parent_ids = array_column($destinations, 'id');
    
        foreach ($destinations as $d) {
            if ($d->parent_id == 0) {
                $tree[$d->id] = ['name' => $d->name, 'children' => []];
            }
        }
    
        foreach ($destinations as $d) {
            if ($d->parent_id != 0) {
                // If parent exists and is not soft-deleted
                if (isset($tree[$d->parent_id])) {
                    $tree[$d->parent_id]['children'][] = $d;
                } else {
                    // Handle orphaned destination
                    $orphans[] = $d;
                }
            }
        }
    
        // Step 2: Build the HTML options
        $options = '<option disabled value="">Please Select Value</option>';
        $options .= '<optgroup label="Main Destinations">';
        
        foreach ($tree as $parent_id => $parent) {
            $options .= '<option value="' . $parent_id . '">' . $parent['name'] . '</option>';
            foreach ($parent['children'] as $child) {
                $options .= '<option value="' . $child->id . '">— ' . $child->name . '</option>';
            }
        }
    
        $options .= '</optgroup>';
    
        if (!empty($orphans)) {
            $options .= '<optgroup label="Orphaned Destinations">';
            foreach ($orphans as $orphan) {
                $options .= '<option value="' . $orphan->id . '">⚠ ' . $orphan->name . '</option>';
            }
            $options .= '</optgroup>';
        }
    
        return $this->response->setJSON(['html' => $options]);
    }
    


    public function save()
    {
        if (!has_permission('destination.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }


        $name = $this->request->getPost('destination_name');
        $parent_id = $this->request->getPost('parent_id') ?? 0;
    
        if (empty($name)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Destination name is required.'
            ]);
        }
    
        // Check for duplicate (same name, not deleted)
        $exists = $this->CommonModel->get_single('destinations', [
            'name' => $name,
            'is_deleted' => 0
        ]);
    
        if ($exists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'This destination already exists.'
            ]);
        }
    
        // Prepare insert data
        $data = [
            'name' => $name,
            'parent_id' => $parent_id,
            'status' => 1,
            'is_deleted' => 0,
            'created' => date('Y-m-d H:i:s'),
            'updated' => date('Y-m-d H:i:s')
        ];
    
        $insert_id = $this->CommonModel->insert_data('destinations', $data);
    
        if ($insert_id) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Destination saved successfully.',
                'id' => $insert_id
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again.'
            ]);
        }
    }
    
    public function get_destinations_data()
    {

        if (!has_permission('destination.view')) {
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
            $where .= " AND (name LIKE '%$search%')";
        }
    
        $columns = ['id', 'name', 'parent_id', 'status'];
    
        $sql = "SELECT * FROM destinations $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));
    
        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);
    
        $data = [];
        $no = $_REQUEST['start'];
    
        foreach ($result as $row) {
            $parentName = '-';
            if ($row->parent_id != 0) {
                $parentRow = $this->CommonModel->get_single('destinations', ['id' => $row->parent_id]);
                $parentName = $parentRow ? $parentRow->name : '-';
            }
    
            $data[] = [
                'no'         => ++$no,
                'id'         => $row->id,
                'name'       => $row->name,
                'parent'     => $parentName,
                'status'     => $row->status
            ];
        }
    
        return $this->response->setJSON([
            'draw' => intval($_REQUEST['draw']),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }
    

    public function delete()
    {

        if (!has_permission('destination.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');
    
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid ID']);
        }
    
        $deleted = $this->CommonModel->update_data('destinations', ['is_deleted' => 1], ['id' => $id]);
    
        if ($deleted) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Destination deleted successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to delete']);
        }
    }
    

    public function get_destination()
    {

        if (!has_permission('destination.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');
        $record = $this->CommonModel->get_single('destinations', ['id' => $id, 'is_deleted' => 0]);
    
        if ($record) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $record
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Destination not found.'
            ]);
        }
    }
    

    public function update()
    {

        if (!has_permission('destination.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');
        $name = $this->request->getPost('destination_name');
        $parent_id = $this->request->getPost('parent_id') ?? 0;
    
        // Optional: check for duplicates excluding current ID
    
        $data = [
            'name' => $name,
            'parent_id' => $parent_id,
            'updated' => date('Y-m-d H:i:s')
        ];
    
        $updated = $this->CommonModel->update_data('destinations', $data, ['id' => $id]);
    
        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Destination updated successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update']);
        }
    }
    

    public function update_status()
    {

        if (!has_permission('destination.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied']);
        }

        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
    
        $updated = $this->CommonModel->update_data('destinations', ['status' => $status], ['id' => $id]);
    
        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Status updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to update status']);
        }
    }
    







}
