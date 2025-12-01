<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CommonModel;

class Tours extends BaseController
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

        if (!has_permission('tour.view')) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = [
            'title' => 'Manage Tours',
        ];

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/tour-list', $data);
        echo view('includes/footer', $data);
    }

    public function get_tours_data()
    {

        if (!has_permission('tour.view')) {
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
            $where .= " AND (tour_name LIKE '%$search%' OR description LIKE '%$search%')";
        }

        $columns = ['id', 'tour_name', 'tour_type', 'description', 'status', 'id'];
        $sql = "SELECT * FROM tours $where";
        $totalRecords = count($this->CommonModel->custom_query($sql));

        $sql .= " ORDER BY " . $columns[$_REQUEST['order'][0]['column']] . " " . $_REQUEST['order'][0]['dir'];
        $sql .= " LIMIT " . $_REQUEST['start'] . "," . $_REQUEST['length'];
        $result = $this->CommonModel->custom_query($sql);

        $data = [];
        $no = $_REQUEST['start'];
        foreach ($result as $row) {
            $data[] = [
                'no'           => ++$no,
                'tour_name'    => $row->tour_name,
                'tour_type'    => ucfirst($row->tour_type),
                'description'  => $row->description,
                'status'       => $row->status ? 'Active' : 'Inactive',
                'id'           => $row->id
            ];
        }

        return $this->response->setJSON([
            'draw'            => intval($_REQUEST['draw']),
            'recordsTotal'    => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data'            => $data
        ]);
    }


    public function create()
    {

        if (!has_permission('tour.create')) {
            return redirect()->to(base_url())->with('error', 'Access Denied!');
        }

        $data = ['title' => 'Create Tour'];
        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/create-tour', $data);
        echo view('includes/footer', $data);
    }



    public function save_general()
    {
        // 1. Insert main tour data (excluding destinations/activities)
        $data = [
            'tour_name'       => $this->request->getPost('tour_name'),
            'tour_type'       => $this->request->getPost('tour_type'),
            'duration_hours'  => $this->request->getPost('duration_hours'),
            'duration_minutes'=> $this->request->getPost('duration_minutes'),
            'duration_days'   => $this->request->getPost('duration_days'),
            'description'     => $this->request->getPost('description'),
            'created'         => date('Y-m-d H:i:s'),
            'updated'         => date('Y-m-d H:i:s'),
        ];
    
        $tour_id = $this->CommonModel->insert_data('tours', $data);
    
        if ($tour_id) {
            // 2. Insert into tour_destinations table
            $destinations = $this->request->getPost('destinations');
            if (!empty($destinations)) {
                foreach ($destinations as $destination_id) {
                    $this->CommonModel->insert_data('tour_destinations', [
                        'tour_id'        => $tour_id,
                        'destination_id' => $destination_id,
                    ]);
                }
            }
    
            // 3. Insert into tour_activities table
            $activities = $this->request->getPost('activity_ids');
            if (!empty($activities)) {
                foreach ($activities as $activity_id) {
                    $this->CommonModel->insert_data('tour_activities', [
                        'tour_id'      => $tour_id,
                        'activity_id'  => $activity_id,
                    ]);
                }
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'id'      => $tour_id,
                'message' => 'Tour general information saved successfully.',
                'redirect_url' => base_url("tours/edit/" . $tour_id)
            ]);
        }
    
        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Failed to save tour data.'
        ]);
    }

    public function save_itinerary_single_day()
    {
        $tourId = $this->request->getPost('tour_id');
        $itineraryPost = $this->request->getPost('itinerary');
        $itineraryFiles = $this->request->getFiles()['itinerary'] ?? [];

       
    
        if (!$tourId || empty($itineraryPost)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing data.']);
        }
    
        $submittedIds = [];
    
        foreach ($itineraryPost as $index => $item) {

            

            $existingId = $item['existing_id'] ?? null;
            $title = trim($item['title'] ?? '');
            $description = trim($item['description'] ?? '');
            $time = trim($item['time'] ?? '');
        
            // ⛔ skip fully blank new entries
            if (empty($existingId) && !$title && !$description && !$time) {
                continue;
            }
        
            $data = [
                'tour_id' => $tourId,
                'title' => $title,
                'description' => $description,
                'time' => $time,
                'updated' => date('Y-m-d H:i:s'),
            ];
        
            if (!empty($existingId)) {
                // ✅ Update existing
                $this->CommonModel->update_data('tour_itineraries', $data, ['id' => $existingId]);
                $itineraryId = $existingId;
            } else {
                // ✅ Insert new
                $data['created'] = date('Y-m-d H:i:s');
                $itineraryId = $this->CommonModel->insert_data('tour_itineraries', $data);
            }
        
            $submittedIds[] = $itineraryId;
        
            // ✅ Handle uploaded images
            if (isset($itineraryFiles[$index]['images'])) {
                foreach ($itineraryFiles[$index]['images'] as $img) {
                    if ($img->isValid() && !$img->hasMoved()) {
                        $newName = $img->getRandomName();
                        $img->move('uploads/tour_itineraries/', $newName);
                        $this->CommonModel->insert_data('tour_itinerary_images', [
                            'itinerary_id' => $itineraryId,
                            'image_url' => 'uploads/tour_itineraries/' . $newName,
                        ]);
                    }
                }
            }
        }
        
    
        return $this->response->setJSON(['status' => 'success', 'message' => 'Itinerary saved successfully.']);
    }
    
    
    

    public function save_itinerary_multi_day()
    {
        $tourId = $this->request->getPost('tour_id');
        $days   = $this->request->getPost('days');
        $files  = $this->request->getFiles()['days'] ?? [];
    
        if (!$tourId || empty($days)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing data.']);
        }
    
        $submittedIds = [];
    
        foreach ($days as $dayNumber => $info) {
            $existingId   = $info['existing_id'] ?? null;
            $title        = trim($info['title'] ?? '');
            $description  = trim($info['description'] ?? '');
            $accommodation = trim($info['accommodation'] ?? '');
            $meals        = isset($info['meals']) ? implode(',', $info['meals']) : '';
    
            // Skip completely blank new entries
            if (empty($existingId) && !$title && !$description && !$accommodation && !$meals) {
                continue;
            }
    
            $data = [
                'tour_id'       => $tourId,
                'day_number'    => $dayNumber,
                'title'         => $title,
                'description'   => $description,
                'accommodation' => $accommodation,
                'meals'         => $meals,
                'updated'       => date('Y-m-d H:i:s'),
            ];
    
            if ($existingId) {
                // Update
                $this->CommonModel->update_data('tour_itineraries', $data, ['id' => $existingId]);
                $itineraryId = $existingId;
            } else {
                // Insert
                $data['created'] = date('Y-m-d H:i:s');
                $itineraryId = $this->CommonModel->insert_data('tour_itineraries', $data);
            }
    
            $submittedIds[] = $itineraryId;
    
            // Handle uploaded images
            if (isset($files[$dayNumber]['images'])) {
                foreach ($files[$dayNumber]['images'] as $img) {
                    if ($img->isValid() && !$img->hasMoved()) {
                        $newName = $img->getRandomName();
                        $img->move('uploads/tour_itineraries/', $newName);
                        $this->CommonModel->insert_data('tour_itinerary_images', [
                            'itinerary_id' => $itineraryId,
                            'image_url'    => 'uploads/tour_itineraries/' . $newName,
                        ]);
                    }
                }
            }
        }
    
        return $this->response->setJSON(['status' => 'success', 'message' => 'Multi-day itinerary saved successfully.']);
    }
    



    public function edit($id)
    {
        $tour = $this->CommonModel->get_single('tours', ['id' => $id]);
        if (!$tour) {
            return redirect()->to('tours')->with('error', 'Tour not found');
        }


        $destinationRecords = $this->CommonModel->get_by_condition('tour_destinations', ['tour_id' => $id], 'id', 'ASC');
        $activityRecords    = $this->CommonModel->get_by_condition('tour_activities', ['tour_id' => $id], 'id', 'ASC');
    
        $data['selectedDestinationIds'] = array_map(fn($row) => $row->destination_id, $destinationRecords);
        $data['selectedActivityIds']    = array_map(fn($row) => $row->activity_id, $activityRecords);

        // Load existing itineraries for single-day
        $data['itineraries'] = $this->CommonModel->get_by_condition('tour_itineraries', ['tour_id' => $id]);

        foreach ($data['itineraries'] as $iti) {
            $iti->images = $this->CommonModel->get_by_condition('tour_itinerary_images', ['itinerary_id' => $iti->id]);
        }
    

        $data['tour'] = $tour;
        // Fetch destinations, activities etc. if needed
        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/edit-tour', $data); // Create this view
        echo view('includes/footer', $data);
    }


    public function edit_itinerary($id)
    {
        // Validate Tour
        $tour = $this->CommonModel->get_single('tours', ['id' => $id]);
        if (!$tour) {
            return redirect()->to('tours')->with('error', 'Tour not found');
        }

        $data['tour'] = $tour;

        // Load itineraries
        $itineraries = $this->CommonModel->get_by_condition('tour_itineraries', ['tour_id' => $id, 'is_deleted' => 0], 'id', 'ASC');

        foreach ($itineraries as &$item) {
            $images = $this->CommonModel->get_by_condition('tour_itinerary_images', ['itinerary_id' => $item->id], 'id', 'ASC');
            $item->images = $images;
        }

         // Separate variable for clarity in view
        if ($tour->tour_type === 'multi') {
            $data['multi_day_itineraries'] = $itineraries;
        } else {
            $data['itineraries'] = $itineraries;
        }


        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/edit-itinerary', $data); 
        echo view('includes/footer', $data);
    }

    
    public function edit_includes($id)
    {
        // Validate Tour
        $tour = $this->CommonModel->get_single('tours', ['id' => $id]);
        if (!$tour) {
            return redirect()->to('tours')->with('error', 'Tour not found');
        }
    
        $data['tour'] = $tour;
    
        // Fetch includes
        $data['includes'] = $this->CommonModel->get_by_condition('tour_includes', [
            'tour_id' => $id,
            'type'    => 'include'
        ], 'id', 'ASC');
    
        // Fetch excludes
        $data['excludes'] = $this->CommonModel->get_by_condition('tour_includes', [
            'tour_id' => $id,
            'type'    => 'exclude'
        ], 'id', 'ASC');
    
        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/edit-includes', $data);
        echo view('includes/footer', $data);
    }
    

    public function update_general()
    {
        $tour_id = $this->request->getPost('tour_id');
        if (!$tour_id) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid tour ID'
            ]);
        }

        $data = [
            'tour_name' => $this->request->getPost('tour_name'),
            'tour_type' => $this->request->getPost('tour_type'),
            'duration_hours' => $this->request->getPost('duration_hours'),
            'duration_minutes' => $this->request->getPost('duration_minutes'),
            'duration_days' => $this->request->getPost('duration_days'),
            'description' => $this->request->getPost('description'),
            'updated' => date('Y-m-d H:i:s'),
        ];

        $destinations = $this->request->getPost('destinations');
        $activities   = $this->request->getPost('activity_ids');

        $common = $this->CommonModel;

        $common->update_data('tours', $data, ['id' => $tour_id]);

        // Refresh related tables
        $common->delete_data('tour_destinations', ['tour_id' => $tour_id]);
        $common->delete_data('tour_activities', ['tour_id' => $tour_id]);

        // Insert destinations
        if (!empty($destinations)) {
            foreach ($destinations as $dest_id) {
                $common->insert_data('tour_destinations', [
                    'tour_id' => $tour_id,
                    'destination_id' => $dest_id
                ]);
            }
        }

        // Insert activities
        if (!empty($activities)) {
            foreach ($activities as $act_id) {
                $common->insert_data('tour_activities', [
                    'tour_id' => $tour_id,
                    'activity_id' => $act_id
                ]);
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Tour updated successfully.',
            'redirect_url' => base_url("tours/edit/" . $tour_id)
        ]);
    }


    public function delete_itinerary_image()
    {
        $id = $this->request->getPost('id');
        if (!$id) return $this->response->setJSON(['status' => 'error', 'message' => 'Missing image ID']);

        $image = $this->CommonModel->get_single('tour_itinerary_images', ['id' => $id]);
        if ($image) {
            if (file_exists($image->image_url)) {
                unlink($image->image_url);
            }
            $this->CommonModel->delete_data('tour_itinerary_images', ['id' => $id]);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Image deleted']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Image not found']);
    }

    public function delete_itinerary($id)
    {
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing ID']);
        }

        $this->CommonModel->update_data('tour_itineraries', ['is_deleted' => 1], ['id' => $id]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Itinerary deleted.']);
    }

    public function save_includes_excludes()
    {
        $tour_id = $this->request->getPost('tour_id');
        $includes = $this->request->getPost('includes');
        $excludes = $this->request->getPost('excludes');

        if (!$tour_id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing tour ID.']);
        }

        // Clean slate: delete existing includes and excludes
        $this->CommonModel->delete_data('tour_includes', ['tour_id' => $tour_id]);

        // Insert includes
        if (!empty($includes)) {
            foreach ($includes as $text) {
                $clean = trim($text);
                if ($clean !== '') {
                    $this->CommonModel->insert_data('tour_includes', [
                        'tour_id' => $tour_id,
                        'type' => 'include',
                        'text' => $clean,
                        'created' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        // Insert excludes
        if (!empty($excludes)) {
            foreach ($excludes as $text) {
                $clean = trim($text);
                if ($clean !== '') {
                    $this->CommonModel->insert_data('tour_includes', [
                        'tour_id' => $tour_id,
                        'type' => 'exclude',
                        'text' => $clean,
                        'created' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Includes and Excludes saved.']);
    }


    public function edit_addons($id)
    {
        // Validate Tour
        $tour = $this->CommonModel->get_single('tours', ['id' => $id, 'is_deleted' => 0]);
        if (!$tour) {
            return redirect()->to('tours')->with('error', 'Tour not found');
        }

        $data['tour'] = $tour;

        // Fetch existing addons
        $addons = $this->CommonModel->get_by_condition('tour_addons', ['tour_id' => $id, 'is_deleted' => 0], 'id', 'ASC');
        $data['addons'] = $addons;

        // Load view
        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/edit-addons', $data);
        echo view('includes/footer', $data);
    }




    public function save_addons()
    {
        helper(['form', 'url']);
        $tour_id = $this->request->getPost('tour_id');
        $addons = $this->request->getPost('addons');
    
        if (!$tour_id || empty($addons)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Missing tour or addon data.'
            ]);
        }
    
        foreach ($addons as $index => $item) {
            $title       = trim($item['title'] ?? '');
            $price       = trim($item['price'] ?? '');
            $description = trim($item['description'] ?? '');
            $existingId  = $item['existing_id'] ?? null;
    
            // Skip empty rows
            if (!$title && !$price && !$description && !$existingId) continue;
    
            $data = [
                'tour_id'     => $tour_id,
                'title'       => $title,
                'price'       => is_numeric($price) ? $price : 0,
                'description' => $description,
                'updated'     => date('Y-m-d H:i:s'),
            ];
    
            // 🖼️ Check if a new image was uploaded
            $imageName  = $_FILES['addons']['name'][$index]['image'] ?? null;
            $imageTmp   = $_FILES['addons']['tmp_name'][$index]['image'] ?? null;
    
            if (!empty($imageName) && is_uploaded_file($imageTmp)) {
                $ext = pathinfo($imageName, PATHINFO_EXTENSION);
                $newName = uniqid('addon_') . '.' . $ext;
                $uploadPath = 'uploads/tour_addons/' . $newName;
    
                if (move_uploaded_file($imageTmp, $uploadPath)) {
                    $data['image'] = $uploadPath;
                }
            }
    
            // 📝 Save (insert/update)
            if ($existingId) {
                $this->CommonModel->update_data('tour_addons', $data, ['id' => $existingId]);
            } else {
                $data['created'] = date('Y-m-d H:i:s');
                $this->CommonModel->insert_data('tour_addons', $data);
            }
        }
    
        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Addons saved successfully.'
        ]);
    }
    
    public function edit_prices($id)
    {
        $tour = $this->CommonModel->get_single('tours', ['id' => $id]);
        if (!$tour) {
            return redirect()->to('tours')->with('error', 'Tour not found');
        }

        // Load existing packages (optional for prefill)
        $packages = $this->CommonModel->get_by_condition('tour_packages', ['tour_id' => $id], 'id', 'ASC');
        foreach ($packages as &$pkg) {
            $pkg->price = $this->CommonModel->get_single('tour_package_prices', ['package_id' => $pkg->id]);
            $pkg->details = $this->CommonModel->get_single('tour_package_details', ['package_id' => $pkg->id]);
        }

        $defaultPackageType = 'single';
        if (!empty($packages)) {
            foreach ($packages as $p) {
                if ($p->package_type === 'multiple') {
                    $defaultPackageType = 'multiple';
                    break;
                }
            }
        }
        $data['default_package_type'] = $defaultPackageType;

        $data['tour'] = $tour;
        $data['packages'] = $packages;

        echo view('includes/header', $data);
        echo view('includes/sidebar', $data);
        echo view('tours/edit-prices', $data);
        echo view('includes/footer', $data);
    }

    public function save_prices()
    {

        // echo '<pre>';
        // print_r($_POST);
        // die;

        $tourId = $this->request->getPost('tour_id');
        $packageType = $this->request->getPost('price_package_type');
        $packages = $this->request->getPost('packages');
        $single = $this->request->getPost('single');

        if (!$tourId || (!$packageType || ($packageType === 'single' && empty($single)) || ($packageType === 'multiple' && empty($packages)))) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Missing data.']);
        }

        if ($packageType === 'single' && !empty($single)) {
            $package = $this->CommonModel->get_single('tour_packages', [
                'tour_id' => $tourId,
                'package_type' => 'single'
            ]);

            $packageId = null;

            if ($package) {
                $packageId = $package->id;
                $this->CommonModel->update_data('tour_packages', [ 'is_default' => 1 ], ['id' => $packageId]);
            } else {
                $packageId = $this->CommonModel->insert_data('tour_packages', [
                    'tour_id' => $tourId,
                    'package_name' => 'Single Day Package',
                    'label' => '',
                    'package_type' => $packageType,
                    'is_default' => 1,
                    'created' => date('Y-m-d H:i:s')
                ]);
            }

            $priceData = [
                'package_id' => $packageId,
                'selling_price' => $single['selling_price'] ?? 0,
                'crossed_price' => $single['crossed_price'] ?? 0,
                'min_pax' => $single['min_pax'] ?? 1,
                'max_pax' => $single['max_pax'] ?? 0,
                'group_discount' => isset($single['group_discount']) ? 1 : 0,
            ];

            $existingPrice = $this->CommonModel->get_single('tour_package_prices', ['package_id' => $packageId]);
            if ($existingPrice) {
                $this->CommonModel->update_data('tour_package_prices', $priceData, ['package_id' => $packageId]);
            } else {
                $this->CommonModel->insert_data('tour_package_prices', $priceData);
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Single package price saved.']);
        }

        if ($packageType === 'multiple' && !empty($packages)) {
            foreach ($packages as $index => $pkg) {
                // Skip blank packages
                if (
                    empty($pkg['package_name']) &&
                    empty($pkg['label']) &&
                    empty($pkg['selling_price']) &&
                    empty($pkg['crossed_price']) &&
                    empty($pkg['min_pax']) &&
                    empty($pkg['max_pax']) &&
                    empty($pkg['description']) &&
                    empty($pkg['existing_id'])
                ) {
                    continue;
                }

                $existingId = $pkg['existing_id'] ?? null;
                $remove = isset($pkg['remove']) && $pkg['remove'] == 1;

                

                // ✅ Handle removal immediately
                if ($remove && $existingId) {
                    // Soft delete (recommended) or hard delete
                    $this->CommonModel->delete_data('tour_packages', ['id' => $existingId]);
                    $this->CommonModel->delete_data('tour_package_prices', ['package_id' => $existingId]);
                    $this->CommonModel->delete_data('tour_package_details', ['package_id' => $existingId]);
                    continue;
                }

                // ✅ Skip if it's a remove-only block (newly added but marked as removed)
                if ($remove && !$existingId) {
                    continue;
                }

                $packageData = [
                    'tour_id' => $tourId,
                    'package_name' => $pkg['package_name'] ?? 'Default',
                    'label' => $pkg['label'] ?? '',
                    'is_default' => isset($pkg['is_default']) ? 1 : 0,
                    'package_type' => 'multiple',
                    'day_number' => null,
                ];

                if ($existingId) {
                    $this->CommonModel->update_data('tour_packages', $packageData, ['id' => $existingId]);
                    $packageId = $existingId;
                } else {
                    $packageData['created'] = date('Y-m-d H:i:s');
                    $packageId = $this->CommonModel->insert_data('tour_packages', $packageData);
                }

                $priceData = [
                    'package_id' => $packageId,
                    'selling_price' => $pkg['selling_price'] ?? 0,
                    'crossed_price' => $pkg['crossed_price'] ?? 0,
                    'min_pax' => $pkg['min_pax'] ?? 1,
                    'max_pax' => $pkg['max_pax'] ?? null,
                    'group_discount' => isset($pkg['group_discount']) ? 1 : 0,
                ];

                $existingPrice = $this->CommonModel->get_single('tour_package_prices', ['package_id' => $packageId]);
                if ($existingPrice) {
                    $this->CommonModel->update_data('tour_package_prices', $priceData, ['package_id' => $packageId]);
                } else {
                    $this->CommonModel->insert_data('tour_package_prices', $priceData);
                }

                $detailsData = [
                    'package_id' => $packageId,
                    'highlights' => $pkg['highlights'] ?? '',
                    'description' => $pkg['description'] ?? ''
                ];

                $galleryFiles = $this->request->getFileMultiple("packages.{$index}.gallery");
                $existingImages = $pkg['existing_images'] ?? [];
                $paths = $existingImages;

                if ($galleryFiles) {
                    foreach ($galleryFiles as $img) {
                        if ($img->isValid() && !$img->hasMoved()) {
                            $name = $img->getRandomName();
                            $img->move('uploads/package_gallery/', $name);
                            $paths[] = 'uploads/package_gallery/' . $name;
                        }
                    }
                }

                $detailsData['image_gallery'] = json_encode($paths);

                $existingDetails = $this->CommonModel->get_single('tour_package_details', ['package_id' => $packageId]);
                if ($existingDetails) {
                    $this->CommonModel->update_data('tour_package_details', $detailsData, ['package_id' => $packageId]);
                } else {
                    $this->CommonModel->insert_data('tour_package_details', $detailsData);
                }
            }

            return $this->response->setJSON(['status' => 'success', 'message' => 'Multiple package prices saved.']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid data or package type.']);
    }


    public function delete()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405); // Method Not Allowed
        }

        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Tour ID.']);
        }

        // Soft delete logic
        $updated = $this->CommonModel->update_data('tours', ['is_deleted' => 1], ['id' => $id]);

        if ($updated) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Tour deleted successfully.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Deletion failed.']);
        }
    }


    


}