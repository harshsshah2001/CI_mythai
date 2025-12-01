<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;
use Dompdf\Dompdf; 

class Bookings extends BaseController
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

        // if (!has_any_permission(['agent.view', 'agent.create', 'agent.edit', 'agent.delete'])) {
        //     return redirect()->to(base_url())->with('error', 'Access Denied!');
        // }

        $data = [
            'title' => 'Manage Bookings',
            'agents' => $this->CommonModel->get_by_condition('agents', ['is_deleted' => 0]),
            'packages' => $this->CommonModel->get_all_data('tour_packages'),
        ];


        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('bookings/booking-list', $data);
        echo view('includes/footer', $data);
    }

    public function add_booking()
    {

        // if (!has_any_permission(['agent.view', 'agent.create', 'agent.edit', 'agent.delete'])) {
        //     return redirect()->to(base_url())->with('error', 'Access Denied!');
        // }

        $data = [
            'title' => 'Add Bookings',
            'agents' => $this->CommonModel->get_by_condition('agents', ['is_deleted' => 0]),
           // 'packages' => $this->CommonModel->get_by_condition('packages', ['is_deleted' => 0]),
            'attractions' => $this->CommonModel->get_by_condition('attractions', ['is_deleted' => 0]),
        ];

        
        $data['package_groups'] = $this->CommonModel->custom_query("
                                    SELECT 
                                        p.id AS package_id, 
                                        p.package_name AS package_title, 
                                        t.tour_name
                                    FROM tour_packages p
                                    JOIN tours t ON t.id = p.tour_id
                                    WHERE t.is_deleted = 0
                                    ORDER BY t.tour_name ASC, p.package_name ASC
                                ");

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('bookings/add-booking', $data);
        echo view('includes/footer', $data);
    }

    public function save()
    {

        $transport = $this->request->getPost('transport');
        $transport_other = $this->request->getPost('transport_other');
        $final_transport = ($transport === 'Other') ? $transport_other : $transport;

        $payment = $this->request->getPost('payment_status');
        $payment_other = $this->request->getPost('payment_other');
        $final_payment = ($payment === 'Other') ? $payment_other : $payment;

        $data = [
            'agent_id'       => $this->request->getPost('agent_id'),
            'package_id'     => $this->request->getPost('package_id'),
            'booking_date'   => $this->request->getPost('booking_date'),
            'service_date'   => $this->request->getPost('service_date'),
            'guest_name'     => $this->request->getPost('guest_name'),
            'no_of_pax'      => $this->request->getPost('no_of_pax'),
            'mobile'         => $this->request->getPost('mobile'),
            'attraction'     => $this->request->getPost('attraction'),
            'transport'      => $final_transport,
            'pickup_from'    => $this->request->getPost('pickup_from'),
            'payment_status' => $final_payment,
        ];

        $insert = $this->CommonModel->insert_data('bookings', $data);

        if ($insert) {

            $agent = $this->CommonModel->get_single('agents', ['id' => $data['agent_id']]);
            $agent_email = $agent->email ?? 'default@example.com';
            $publicPath = FCPATH . 'uploads/agents/' . $agent->featured_image;
            $data['agent_logo'] = file_exists($publicPath) ? $publicPath : '';
           
            // Prepare additional data
            $data['voucher_no'] = strtoupper(uniqid());
            $data['booking_date'] = date('d-m-Y');

            // Fetch package name
            $package = $this->CommonModel->get_single('tours', ['id' => $data['package_id']]);
            $data['package_name'] = $package->tour_name ?? 'N/A';

            // Generate PDF
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml(view('bookings/booking-voucher', ['data' => $data]));
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $pdf = $dompdf->output();


            // ✅ Save to writable/vouchers/
            $pdfPath = WRITEPATH . 'vouchers/booking_' . $insert . '.pdf';

            $voucherFileName = 'booking_' . $insert . '.pdf';

            // Ensure folder exists
            if (!is_dir(WRITEPATH . 'vouchers')) {
                mkdir(WRITEPATH . 'vouchers', 0777, true);
            }

            // Get agent email
            $agent = $this->CommonModel->get_single('agents', ['id' => $data['agent_id']]);
            $agent_email = $agent->email ?? 'default@example.com';

            file_put_contents($pdfPath, $pdf);

            $this->CommonModel->update_data('bookings', ['voucher_file' => $voucherFileName], ['id' => $insert]);

            // Send Email
            // $email = \Config\Services::email();
            // $email->setFrom('booking@maiholiday.com', 'MAHI HOLIDAY CO LTD');
            // $email->setTo($agent_email);
            // $email->setSubject('Booking Voucher for ' . $data['guest_name']);
            // $email->setMessage('Dear Agent,<br><br>Please find attached the booking voucher for your client <strong>' . $data['guest_name'] . '</strong>.<br><br>Regards,<br>MAHI HOLIDAY CO LTD');
            // $email->attachContent($pdf, 'application/pdf', 'booking-voucher.pdf');
            // $email->send();



            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Booking saved successfully'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to save booking'
            ]);
        }
    

        return redirect()->to(base_url('bookings'));
    }

    public function get_bookings_data()
    {
        if (!has_permission('booking.view')) {
            return $this->response->setJSON([
                'draw' => 0,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }

       $where = "WHERE b.is_deleted = 0";

        // Server-side search filters
        if (!empty($_POST['payment_status'])) {
            $where .= " AND b.payment_status = '" . esc($_POST['payment_status']) . "'";
        }
        if (!empty($_POST['service_date'])) {
            $where .= " AND b.service_date = '" . esc($_POST['service_date']) . "'";
        }
        if (!empty($_POST['booking_date'])) {
            $where .= " AND b.booking_date = '" . esc($_POST['booking_date']) . "'";
        }
        if (!empty($_POST['agency'])) {
            $where .= " AND a.agency_name LIKE '%" . esc($_POST['agency']) . "%'";
        }
        if (!empty($_POST['package_name'])) {
            $where .= " AND p.package_name LIKE '%" . esc($_POST['package_name']) . "%'";
        }
        if (!empty($_REQUEST['search']['value'])) {
            $search = $_REQUEST['search']['value'];
            $where .= " AND (a.agency_name LIKE '%$search%' OR b.guest_name LIKE '%$search%')";
        }


        $columns = ['b.id', 'a.agency_name', 'b.guest_name', 't.tour_name', 'b.booking_date', 'b.service_date', 'b.payment_status', 'b.id'];

        $sql = "SELECT b.*, a.agency_name, p.package_name 
                FROM bookings b 
                LEFT JOIN agents a ON a.id = b.agent_id 
                LEFT JOIN tour_packages p ON p.id = b.package_id 
                $where";

        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'            => ++$no,
                'agency_name'   => $row->agency_name,
                'guest_name'    => $row->guest_name,
                'package_name'  => $row->package_name,
                'booking_date'  => date('d-m-Y', strtotime($row->booking_date)),
                'service_date'  => date('d-m-Y', strtotime($row->service_date)),
                'payment_status'=> ucfirst($row->payment_status),
                'id'            => $row->id
            ];
        }

        return $this->response->setJSON([
            'draw'            => intval($_REQUEST['draw']),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }

    public function edit($id)
    {
        $booking = $this->CommonModel->get_single('bookings', ['id' => $id, 'is_deleted' => 0]);
        if (!$booking) {
            return redirect()->to(base_url('bookings'))->with('error', 'Booking not found.');
        }

        $data = [
            'title' => 'Edit Booking',
            'booking' => $booking,
            'agents' =>  $this->CommonModel->get_by_condition('agents', ['is_deleted' => 0]),
            'packages' => $this->CommonModel->get_by_condition('tours', ['is_deleted' => 0]),
            'attractions' => $this->CommonModel->get_by_condition('attractions', ['is_deleted' => 0]),
        ];
        
        $data['package_groups'] = $this->CommonModel->custom_query("
                            SELECT 
                                p.id AS package_id, 
                                p.package_name AS package_title, 
                                t.tour_name
                            FROM tour_packages p
                            JOIN tours t ON t.id = p.tour_id
                            WHERE t.is_deleted = 0
                            ORDER BY t.tour_name ASC, p.package_name ASC
                        ");

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('bookings/edit-booking', $data);
        echo view('includes/footer', $data);
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        $transport = $this->request->getPost('transport');
        $transport_other = $this->request->getPost('transport_other');
        $final_transport = ($transport === 'Other') ? $transport_other : $transport;

        $payment = $this->request->getPost('payment_status');
        $payment_other = $this->request->getPost('payment_other');
        $final_payment = ($payment === 'Other') ? $payment_other : $payment;

        $data = [
            'agent_id'       => $this->request->getPost('agent_id'),
            'package_id'     => $this->request->getPost('package_id'),
            'booking_date'   => $this->request->getPost('booking_date'),
            'service_date'   => $this->request->getPost('service_date'),
            'guest_name'     => $this->request->getPost('guest_name'),
            'no_of_pax'      => $this->request->getPost('no_of_pax'),
            'mobile'         => $this->request->getPost('mobile'),
            'attraction'     => $this->request->getPost('attraction'),
            'transport'      => $final_transport,
            'pickup_from'    => $this->request->getPost('pickup_from'),
            'payment_status' => $final_payment,
        ];
        
        

        $update =  $this->CommonModel->update_data('bookings', $data, ['id' => $id]);


        
        if ($update) {
          return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Booking updated successfully.'
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update booking.'
            ]);
        }
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
      

        $delete =  $this->CommonModel->update_data('bookings', ['is_deleted' => 1], ['id' => $id]);

        return $this->response->setJSON([
            'status' => $delete ? 'success' : 'error',
            'message' => $delete ? 'Booking deleted successfully.' : 'Failed to delete booking.'
        ]);
    }


    public function update_payment_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        if (!$id || !$status) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Missing booking ID or status.'
            ]);
        }

        $updated = $this->CommonModel->update_data('bookings', ['payment_status' => $status], ['id' => $id]);

        return $this->response->setJSON([
            'status' => $updated ? 'success' : 'error',
            'message' => $updated ? 'Payment status updated successfully.' : 'Failed to update payment status.'
        ]);
    }

    public function download_voucher($id)
    {
        $booking = $this->CommonModel->get_single('bookings', ['id' => $id]);

        if (!$booking) {
            return show_404();
        }

        // Delete old voucher file if exists
        if (!empty($booking->voucher_file)) {
            $oldPath = WRITEPATH . 'vouchers/' . $booking->voucher_file;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Get agent
        $agent = $this->CommonModel->get_single('agents', ['id' => $booking->agent_id]);
        $agent_email = $agent->email ?? 'default@example.com';

        // Get agent logo as base64
        $agent_logo = '';
        if (!empty($agent->featured_image)) {
            $imgPath = FCPATH . 'uploads/agents/' . $agent->featured_image;
            if (file_exists($imgPath)) {
                $imgData = base64_encode(file_get_contents($imgPath));
                $imgMime = mime_content_type($imgPath);
                $agent_logo = "data:$imgMime;base64,$imgData";
            }
        }

        // Get package name from tours table
        $package = $this->CommonModel->get_single('tour_packages', ['id' => $booking->package_id]);

        // Format data
        $data = [
            'voucher_no'     => strtoupper(uniqid()),
            'booking_date'   => date('d-m-Y', strtotime($booking->booking_date)),
            'service_date'   => $booking->service_date,
            'guest_name'     => $booking->guest_name,
            'mobile'         => $booking->mobile,
            'package_name'   => $package->package_name ?? 'N/A',
            'no_of_pax'      => $booking->no_of_pax,
            'pickup_from'    => $booking->pickup_from,
            'attraction'     => $booking->attraction,
            'transport'      => $booking->transport,
            'payment_status' => $booking->payment_status,
            'agent_logo'     => $agent_logo
        ];

        // Generate new PDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml(view('bookings/booking-voucher', ['data' => $data]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();

        // Save new PDF to file system
        $filename = 'booking_' . $booking->id . '_latest.pdf';
        $filePath = WRITEPATH . 'vouchers/' . $filename;

        if (!is_dir(WRITEPATH . 'vouchers')) {
            mkdir(WRITEPATH . 'vouchers', 0777, true);
        }

        file_put_contents($filePath, $pdf);

        // Update DB
        $this->CommonModel->update_data('bookings', ['voucher_file' => $filename], ['id' => $booking->id]);

        // Return PDF
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdf);
    }



    public function download_invoice($id)
    {
        $booking = $this->CommonModel->get_single('bookings', ['id' => $id]);
        if (!$booking) return show_404();

        // Remove old invoice if exists
        if (!empty($booking->invoice_file)) {
            $oldPath = WRITEPATH . 'invoices/' . $booking->invoice_file;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Get agent + logo
        $agent = $this->CommonModel->get_single('agents', ['id' => $booking->agent_id]);
        $agent_logo = '';
        if (!empty($agent->featured_image)) {
            $imgPath = FCPATH . 'uploads/agents/' . $agent->featured_image;
            if (file_exists($imgPath)) {
                $imgData = base64_encode(file_get_contents($imgPath));
                $imgMime = mime_content_type($imgPath);
                $agent_logo = "data:$imgMime;base64,$imgData";
            }
        }

        // Get package
        $package = $this->CommonModel->get_single('tour_packages', ['id' => $booking->package_id]);

        // Prepare data
        $data = [
            'invoice_no'     => 'INV-' . strtoupper(uniqid()),
            'booking_date'   => date('d-m-Y', strtotime($booking->booking_date)),
            'guest_name'     => $booking->guest_name,
            'mobile'         => $booking->mobile,
            'package_name'   => $package->package_name ?? 'N/A',
            'no_of_pax'      => $booking->no_of_pax,
            'service_date'      => $booking->service_date,
            'transport'      => $booking->transport,
            
            'payment_status' => ucfirst($booking->payment_status),
            'agent_logo'     => $agent_logo
            // add more if needed
        ];

        // Generate PDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml(view('bookings/invoice-template', ['data' => $data]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $pdf = $dompdf->output();

        // Save new invoice
        $filename = 'invoice_' . $booking->id . '_latest.pdf';
        $filePath = WRITEPATH . 'invoices/' . $filename;
        if (!is_dir(WRITEPATH . 'invoices')) {
            mkdir(WRITEPATH . 'invoices', 0777, true);
        }
        file_put_contents($filePath, $pdf);

        // Update DB
        $this->CommonModel->update_data('bookings', ['invoice_file' => $filename], ['id' => $booking->id]);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($pdf);
    }










}