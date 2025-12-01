<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Agents extends BaseController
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

        if (!has_any_permission(['agent.view', 'agent.create', 'agent.edit', 'agent.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = [
            'title' => 'Manage Agents',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('agents/agent-list', $data);
        echo view('includes/footer', $data);
    }


    public function save()
    {

        if (!has_permission('agent.create')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Permission denied.'
            ]);
        }

        $file = $this->request->getFile('featured_image');
        $filename = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('uploads/agents/', $filename);
        }

        $data = [
            'agency_name'     => $this->request->getPost('agency_name'),
            'contact_person'  => $this->request->getPost('contact_person'),
            'email'           => $this->request->getPost('email'),
            'phone'           => $this->request->getPost('phone'),
            'whatsapp'        => $this->request->getPost('whatsapp'),
            'city'            => $this->request->getPost('city'),
            'state'           => $this->request->getPost('state'),
            'country'         => $this->request->getPost('country'),
            'address'         => $this->request->getPost('address'),
            'notes'           => $this->request->getPost('notes'),
            'status'          => 1,
            'featured_image'  => $filename,
            'created'         => date('Y-m-d H:i:s'),
            'updated'         => date('Y-m-d H:i:s'),
        ];

        $result = insert_data('agents', $data);

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Agent saved successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save agent.'
            ]);
        }
    }

    public function checkUnique()
    {
        $type = $this->request->getPost('type'); // email / phone / whatsapp
        $value = $this->request->getPost('value');

        if (!in_array($type, ['email', 'phone', 'whatsapp'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid type']);
        }

        $existing = get_single_record('agents', [$type => $value,'is_deleted' => 0, 'status' => 1]);

        if ($existing) {
            return $this->response->setJSON(['status' => 'taken']);
        } else {
            return $this->response->setJSON(['status' => 'available']);
        }
    }


    public function get_agents_data()
    {

        if (!has_permission('agent.view')) {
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
            $where .= " AND (agency_name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'agency_name', 'contact_person', 'email', 'phone', 'city', 'id'];

        $sql = "SELECT * FROM agents $where";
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
                'agency_name'    => $row->agency_name,
                'contact_person' => $row->contact_person,
                'email'          => $row->email,
                'phone'          => $row->phone,
                'city'           => $row->city,
                'status'         => $row->status,
                'image'          => $row->featured_image && file_exists('uploads/agents/' . $row->featured_image)
                    ? base_url('uploads/agents/' . $row->featured_image)
                    : base_url('uploads/images/place-holder.jpg'),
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

        if (!has_permission('agent.delete')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Permission denied.'
            ]);
        }
    

        $id = $this->request->getPost('id');

        $updated = $this->CommonModel->update_data('agents', ['is_deleted' => 1], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Agent deleted successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete agent.'
            ]);
        }
    }

    public function get_agent()
    {
        $id = $this->request->getPost('id');
        $agent = $this->CommonModel->get_single('agents', ['id' => $id, 'is_deleted' => 0]);

        if ($agent) {
            $agent->image_url = $agent->featured_image
                ? base_url('uploads/agents/' . $agent->featured_image)
                : base_url('uploads/images/place-holder.jpg');
            return $this->response->setJSON(['status' => 'success', 'data' => $agent]);
        }
            return $this->response->setJSON(['status' => 'error', 'message' => 'Agent not found']);
        
    }


    public function update()
    {

        if (!has_permission('agent.edit')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Permission denied.'
            ]);
        }

        $id = $this->request->getPost('id');

        $email    = $this->request->getPost('email');
        $phone    = $this->request->getPost('phone');
        $whatsapp = $this->request->getPost('whatsapp');

        // Check duplicate Email
        $emailExists = $this->CommonModel->get_single('agents', [
            'email' => $email,
            'is_deleted' => 0,
            'id !=' => $id
        ]);

        if ($emailExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Email already exists.'
            ]);
        }

        // Check duplicate Phone
        $phoneExists = $this->CommonModel->get_single('agents', [
            'phone' => $phone,
            'is_deleted' => 0,
            'id !=' => $id
        ]);

        if ($phoneExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Phone number already exists.'
            ]);
        }

        // Check duplicate WhatsApp
        $whatsappExists = $this->CommonModel->get_single('agents', [
            'whatsapp' => $whatsapp,
            'is_deleted' => 0,
            'id !=' => $id
        ]);

        if ($whatsappExists) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'WhatsApp number already exists.'
            ]);
        }

        // ✅ All good — prepare data for update
        $data = [
            'agency_name'    => $this->request->getPost('agency_name'),
            'contact_person' => $this->request->getPost('contact_person'),
            'email'          => $email,
            'phone'          => $phone,
            'whatsapp'       => $whatsapp,
            'city'           => $this->request->getPost('city'),
            'state'          => $this->request->getPost('state'),
            'country'        => $this->request->getPost('country'),
            'address'        => $this->request->getPost('address'),
            'notes'          => $this->request->getPost('notes'),
            'updated'        => date('Y-m-d H:i:s')
        ];

        $file = $this->request->getFile('featured_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/agents/', $newName);
            $data['featured_image'] = $newName;
        }

        $updated = $this->CommonModel->update_data('agents', $data, ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Agent updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update agent.'
            ]);
        }
    }

    public function update_status()
    {

        if (!has_permission('agent.edit')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Permission denied.'
            ]);
        }    

        
        $id     = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $updated = $this->CommonModel->update_data('agents', [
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
