<?php

namespace App\Repositories;

use Config\Database;

class SalesRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // ── Struktur ──────────────────────────────────────────────

    public function getFields(): array
    {
        return $this->db->getFieldNames('sales_data');
    }

    // ── Agregasi untuk chart & summary cards ──────────────────

    public function getSummary(): object
    {
        return $this->db->table('sales_data')
                        ->select('
                            SUM(Total_Revenue) AS total_revenue,
                            SUM(Total_Profit)  AS total_profit,
                            SUM(Units_Sold)    AS total_units,
                            COUNT(*)           AS total_records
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

    // ── Server-side pagination + search ───────────────────────

    /**
     * Total seluruh baris tanpa filter (untuk stat card).
     */
    public function countAll(): int
    {
        return $this->db->table('sales_data')->countAllResults();
    }

    /**
     * Total baris setelah filter search (untuk info pagination).
     * Kalau $search kosong, sama dengan countAll().
     */
    public function countFiltered(string $search = ''): int
    {
        $builder = $this->db->table('sales_data');
        $this->applySearch($builder, $search);
        return $builder->countAllResults();
    }

    /**
     * Ambil satu halaman data — LIMIT + OFFSET di DB, bukan PHP.
     * Support search ke semua kolom.
     */
    public function getPaginated(int $page = 1, int $perPage = 10, string $search = ''): array
    {
        $offset  = ($page - 1) * $perPage;
        $builder = $this->db->table('sales_data');

        $this->applySearch($builder, $search);

        return $builder->orderBy('Year', 'ASC')
                       ->orderBy('Quarter', 'ASC')
                       ->limit($perPage, $offset)
                       ->get()
                       ->getResultArray();
    }

    // ── Private helper ────────────────────────────────────────

    /**
     * Terapkan LIKE search ke semua kolom tabel.
     * Dipakai oleh countFiltered() dan getPaginated() agar query konsisten.
     */
    private function applySearch($builder, string $search): void
    {
        if ($search === '') {
            return;
        }

        $fields = $this->getFields();
        $builder->groupStart();
        foreach ($fields as $i => $field) {
            if ($i === 0) {
                $builder->like($field, $search);
            } else {
                $builder->orLike($field, $search);
            }
        }
        $builder->groupEnd();
    }
}
