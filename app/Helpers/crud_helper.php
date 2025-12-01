<?php

use App\Models\CommonModel;

// Insert Data
if (!function_exists('insert_data')) {
    function insert_data($table, $data)
    {
        $CommonModel = new CommonModel();
        $result = $CommonModel->insert_data($table, $data);
        return $result ? $result : false;
    }
}

// Update Data
if (!function_exists('update_data')) {
    function update_data($table, $data, $conditions)
    {
        $CommonModel = new CommonModel();
        return $CommonModel->update_data($table, $data, $conditions);
    }
}

// Delete Data
if (!function_exists('delete_data')) {
    function delete_data($table, $conditions)
    {
        $CommonModel = new CommonModel();
        return $CommonModel->delete_data($table, $conditions);
    }
}

// Fetch Single Record
if (!function_exists('get_single_record')) {
    function get_single_record($table, $conditions)
    {
        $CommonModel = new CommonModel();
        return $CommonModel->get_single($table, $conditions);
    }
}

// Fetch Multiple Records
if (!function_exists('get_multiple_records')) {
    function get_multiple_records($table, $conditions = [], $orderBy = null, $limit = null, $offset = null)
    {
        $CommonModel = new CommonModel();

        // Build query
        $query = "SELECT * FROM {$table} WHERE 1=1";

        // Add conditions
        foreach ($conditions as $key => $value) {
            $query .= " AND {$key} = '{$value}'";
        }

        // Add orderBy, limit, and offset
        if ($orderBy) {
            $query .= " ORDER BY {$orderBy}";
        }
        if ($limit) {
            $query .= " LIMIT {$limit}";
            if ($offset) {
                $query .= " OFFSET {$offset}";
            }
        }

        return $CommonModel->custom_query($query);
    }
}


if (!function_exists('update_data_in_bulk')) {
    function update_data_in_bulk($table, $data, $ids)
    {
        $CommonModel = new \App\Models\CommonModel();
        return $CommonModel->update_data_in_bulk($table, $data, $ids);
    }
}

