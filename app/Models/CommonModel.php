<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{
    public function __construct()
    {
        parent::__construct();
        $this->db = db_connect();
    }

    // Get All Data
    public function get_all_data($table)
    {
        $query = $this->db->table($table)->get();
        return $query->getResult();
    }

    // Get All Data as Array
    public function get_all_data_array($table)
    {
        $query = $this->db->table($table)->get();
        return $query->getResultArray();
    }

    // Insert Data
    public function insert_data($table, $data = [])
    {
        $this->db->table($table)->insert($data);
        return $this->db->insertID();
    }

    // Update Data with Filter
    public function update_data($table, $data = [], $filter = [])
    {
        return $this->db->table($table)->update($data, $filter);
    }

    // Delete Data
    public function delete_data($table, $filter)
    {
        return $this->db->table($table)->delete($filter);
    }

    // Multiple Delete by ID Array
    public function multiple_delete_data($table, $ids)
    {
        return $this->db->table($table)->whereIn('id', $ids)->delete();
    }

    // Get Data by Condition
    public function get_by_condition($table, $filter, $orderBy = 'id', $order = 'DESC')
    {
        $query = $this->db->table($table)->where($filter)->orderBy($orderBy, $order)->get();
        return $query->getResult();
    }

    // Get Single Record
    public function get_single($table, $filter)
    {
        $query = $this->db->table($table)->where($filter)->get();
        return $query->getRow();
    }

    // Get Random Single Record
    public function get_random_single_record($table)
    {
        $query = $this->db->table($table)->limit(1)->orderBy('id', 'RANDOM')->get();
        return $query->getRow();
    }

    // Get Single Record with Where Condition
    public function get_single_record($table, $filter)
    {
        $query = $this->db->table($table)->getWhere($filter);
        return $query->getNumRows() > 0 ? $query->getResult() : false;
    }

    // Get Limited Data without Filter
    public function get_by_limit_without_filter($table, $limit)
    {
        $query = $this->db->table($table)->limit($limit)->get();
        return $query->getResult();
    }

    // Get Limited Data with Filter
    public function get_by_limit($table, $filter, $limit)
    {
        $query = $this->db->table($table)->limit($limit)->where($filter)->get();
        return $query->getResult();
    }

    // Get Limited Data without Filter, Ordered
    public function get_by_limit_without_filter_order_by($table, $limit, $order = 'ASC')
    {
        $query = $this->db->table($table)->limit($limit)->orderBy('id', $order)->get();
        return $query->getResult();
    }

    // Get Limited Data with Filter, Ordered
    public function get_by_limit_order_by($table, $filter, $limit, $order)
    {
        $query = $this->db->table($table)->limit($limit)->where($filter)->orderBy('id', $order)->get();
        return $query->getResult();
    }

    // Execute Custom Query
    public function custom_query($query)
    {
        return $this->db->query($query)->getResult();
    }

    // Execute Custom Query for Single Record
    public function custom_query_single_record($query)
    {
        return $this->db->query($query)->getRow();
    }
    
    public function update_data_in_bulk($table, $data, $ids)
    {
        $builder = $this->db->table($table);
        $builder->whereIn('id', $ids); // Use WHERE IN clause for bulk update
        return $builder->update($data); // Update the table with the provided data
    }

    public function get_where_in($table, $column, $values)
    {
        return $this->db->table($table)->whereIn($column, $values)->get()->getResultArray();
    }

    public function count_data($table, $where = [])
    {
        return $this->db->table($table)
            ->where($where)
            ->countAllResults();
    }


}

?>
