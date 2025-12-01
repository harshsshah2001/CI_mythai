<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\CommonModel;

class Attractions extends BaseController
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
        if (!has_any_permission(['attraction.view', 'attraction.create', 'attraction.edit', 'attraction.delete'])) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data['title'] = 'Manage Attractions';

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('attractions/attraction-list', $data);
        echo view('includes/footer');
    }

    public function save()
    {
        if (!has_permission('attraction.create')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $file = $this->request->getFile('featured_image');
        $filename = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $filename = $file->getRandomName();
            $file->move('uploads/attractions/', $filename);
        }

        $data = [
            'name' => $this->request->getPost('attraction_name'),
            'description' => $this->request->getPost('description'),
            'featured_image' => $filename,
            'created' => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->CommonModel->insert_data('attractions', $data);

        return $insert_id
            ? $this->response->setJSON(['status' => 'success', 'message' => 'Attraction saved successfully.', 'id' => $insert_id])
            : $this->response->setJSON(['status' => 'error', 'message' => 'Something went wrong.']);
    }

    public function get_attractions_data()
    {
        if (!has_permission('attraction.view')) {
            return $this->response->setJSON([
                'draw' => 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

        $where = "WHERE is_deleted = 0";

        if (!empty($_REQUEST['search']['value'])) {
            $search = esc($_REQUEST['search']['value']);
            $where .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
        }

        $columns = ['id', 'id', 'name', 'description', 'id'];

        $sql = "SELECT * FROM attractions $where";
        $total = count($this->CommonModel->custom_query($sql));
        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];

        $rows = $this->CommonModel->custom_query($sql);
        $data = [];
        $no = $_REQUEST['start'];

        foreach ($rows as $row) {
            $data[] = [
                'no' => ++$no,
                'name' => $row->name,
                'description' => $row->description,
                'image' => $row->featured_image && file_exists('uploads/attractions/' . $row->featured_image)
                    ? base_url('uploads/attractions/' . $row->featured_image)
                    : base_url('uploads/images/place-holder.jpg'),
                'id' => $row->id
            ];
        }

        return $this->response->setJSON([
            'draw' => intval($_REQUEST['draw']),
            'recordsTotal' => $total,
            'recordsFiltered' => $total,
            'data' => $data
        ]);
    }

    public function delete()
    {
        if (!has_permission('attraction.delete')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $id = $this->request->getPost('id');
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid ID']);
        }

        $updated = $this->CommonModel->update_data('attractions', ['is_deleted' => 1], ['id' => $id]);

        return $updated
            ? $this->response->setJSON(['status' => 'success', 'message' => 'Attraction deleted successfully'])
            : $this->response->setJSON(['status' => 'error', 'message' => 'Failed to delete']);
    }

    public function get_attraction()
    {
        $id = $this->request->getPost('id');
        $data = $this->CommonModel->get_single('attractions', ['id' => $id, 'is_deleted' => 0]);

        if ($data) {
            $data->image_url = $data->featured_image
                ? base_url('uploads/attractions/' . $data->featured_image)
                : base_url('uploads/images/place-holder.jpg');
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Attraction not found']);
    }

    public function update()
    {
        if (!has_permission('attraction.edit')) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.']);
        }

        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('attraction_name'),
            'description' => $this->request->getPost('description'),
            'updated' => date('Y-m-d H:i:s')
        ];

        $file = $this->request->getFile('featured_image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/attractions/', $newName);
            $data['featured_image'] = $newName;
        }

        $updated = $this->CommonModel->update_data('attractions', $data, ['id' => $id]);

        return $updated
            ? $this->response->setJSON(['status' => 'success', 'message' => 'Attraction updated successfully'])
            : $this->response->setJSON(['status' => 'error', 'message' => 'Update failed']);
    }

    public function get_attraction_options()
    {
        if (!has_permission('attraction.view')) {
            return $this->response->setJSON(['html' => '']);
        }

        $rows = $this->CommonModel->get_by_condition('attractions', ['is_deleted' => 0]);
        $html = '<optgroup label="">';
        foreach ($rows as $a) {
            $html .= '<option value="' . $a->id . '">' . $a->name . '</option>';
        }
        $html .= '</optgroup>';

        return $this->response->setJSON(['html' => $html]);
    }
}
