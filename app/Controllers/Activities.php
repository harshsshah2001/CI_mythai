<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Activities extends BaseController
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

        if (!has_any_permission(['activity.view', 'activity.create', 'activity.edit', 'activity.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }
    

        $data = [
            'title' => 'Manage Activities',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('activities/activities-list', $data);
        echo view('includes/footer', $data);
    }


    public function save()
    {
        if (!has_permission('activity.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $file = $this->request->getFile('featured_image');
        $filename = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('uploads/activities/', $filename);
        }

        $data = [
            'name'          => $this->request->getPost('activity_name'),
            'description'   => $this->request->getPost('description'),
            'featured_image'=> $filename,
            'created'       => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->CommonModel->insert_data('activities', $data);

        if ($insert_id) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Activity saved successfully.',
                'id' => $insert_id
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again.'
            ]);
        }
    }


    public function get_activities_data()
    {


        if (!has_permission('activity.view')) {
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
            $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'name', 'description', 'id'];

        $sql = "SELECT * FROM activities $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'          => ++$no,
                'name'        => $row->name,
                'description' => $row->description,
               'image' => $row->featured_image && file_exists('uploads/activities/' . $row->featured_image)
                ? base_url('uploads/activities/' .$row->featured_image)
                : base_url('uploads/images/place-holder.jpg'), // Your custom placeholder here
                'id'          => $row->id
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

        if (!has_permission('activity.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid ID']);
        }

        $updated = $this->CommonModel->update_data('activities', ['is_deleted' => 1], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Activity deleted successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to delete activity']);
        }
    }

    public function get_activity()
    {

        

        $id = $this->request->getPost('id');
        $activity = $this->CommonModel->get_single('activities', ['id' => $id, 'is_deleted' => 0]);

        if ($activity) {
            $activity->image_url = base_url('uploads/activities/'.$activity->featured_image ?: 'uploads/images/place-holder.jpg');
            return $this->response->setJSON(['status' => 'success', 'data' => $activity]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Activity not found']);
    }

    public function update()
    {

        if (!has_permission('activity.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('activity_name'),
            'description'   => $this->request->getPost('description'),
            'updated'       => date('Y-m-d H:i:s')
        ];

        // Check if a new image was uploaded
        $file = $this->request->getFile('featured_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/activities', $newName);
            $data['featured_image'] = $newName;
        }

        $updated = $this->CommonModel->update_data('activities', $data, ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Activity updated successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Update failed']);
        }
    }

    public function get_activity_options()
    {

        if (!has_permission('activity.view')) {
            return $this->response->setJSON(['html' => '']);
        }

        $filter = ['is_deleted' => 0];
        $activities = $this->CommonModel->get_by_condition('activities', $filter);
    
        $options = '<optgroup label="">'; // Optional: you can put "All Activities" if needed
    
        foreach ($activities as $a) {
            $options .= '<option value="' . $a->id . '">' . $a->name . '</option>';
        }
    
        $options .= '</optgroup>';
    
        return $this->response->setJSON(['html' => $options]);
    }
    






}