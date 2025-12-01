<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Admin extends BaseController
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

        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('auth/login'));
        }

        $data = [
            'title' => 'Admin Dashboard',
            // add more data if needed
        ];

        $data['total_agents']       = $this->CommonModel->count_data('agents', ['is_deleted' => 0]);
        $data['total_destinations'] = $this->CommonModel->count_data('destinations', ['is_deleted' => 0]);
        $data['total_activities']   = $this->CommonModel->count_data('activities', ['is_deleted' => 0]);
        $data['total_tours']        = $this->CommonModel->count_data('tours', ['is_deleted' => 0]);
        $data['total_bookings']        = $this->CommonModel->count_data('bookings', ['is_deleted' => 0]);
        $data['total_packages']     = $this->CommonModel->count_data('tour_packages');
        $data['latest_bookings'] = $this->CommonModel->custom_query("
            SELECT 
                b.id, 
                b.guest_name, 
                b.booking_date, 
                b.payment_status, 
                t.tour_name
            FROM bookings b
            LEFT JOIN tour_packages p ON p.id = b.package_id
            LEFT JOIN tours t ON t.id = p.tour_id
            WHERE b.is_deleted = 0
            ORDER BY b.id DESC
            LIMIT 10
        ");



        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('admin/dashboard', $data);
        echo view('includes/footer', $data);
    }
}
