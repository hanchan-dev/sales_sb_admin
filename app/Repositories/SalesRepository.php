<?php

namespace App\Repositories;

use Config\Database;

/**
 * SalesRepository
 *
 * Satu-satunya tempat yang boleh menyentuh database untuk data sales.
 * Tidak ada business logic di sini — hanya query murni.
 */
class SalesRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getFields(): array
    {
        return $this->db->getFieldNames('sales_data');
    }

    public function getAll(): array
    {
        return $this->db->table('sales_data')
                        ->orderBy('Year', 'ASC')
                        ->orderBy('Quarter', 'ASC')
                        ->limit(1000)
                        ->get()
                        ->getResult();
    }

    public function getSummary(): object
    {
        return $this->db->table('sales_data')
                        ->select('
                            SUM(Total_Revenue)  AS total_revenue,
                            SUM(Total_Profit)   AS total_profit,
                            SUM(Units_Sold)     AS total_units,
                            COUNT(*)            AS total_records
                        ')
                        ->get()
                        ->getRow();
    }

    public function getRevenueByYear(): array
    {
        return $this->db->table('sales_data')
                        ->select('Year,
                                  SUM(Total_Revenue) AS total_revenue,
                                  SUM(Total_Profit)  AS total_profit')
                        ->groupBy('Year')
                        ->orderBy('Year', 'ASC')
                        ->get()
                        ->getResult();
    }

    public function getRevenueByProductLine(): array
    {
        return $this->db->table('sales_data')
                        ->select('Product_line,
                                  SUM(Total_Revenue) AS total_revenue')
                        ->groupBy('Product_line')
                        ->orderBy('total_revenue', 'DESC')
                        ->get()
                        ->getResult();
    }

    public function getRevenueByOrderMethod(): array
    {
        return $this->db->table('sales_data')
                        ->select('Order_method_type,
                                  SUM(Total_Revenue) AS total_revenue,
                                  SUM(Units_Sold)    AS total_units')
                        ->groupBy('Order_method_type')
                        ->orderBy('total_revenue', 'DESC')
                        ->get()
                        ->getResult();
    }
}
