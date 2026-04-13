<?php

namespace App\Services;

use App\Repositories\SalesRepository;

class SalesService
{
    private SalesRepository $salesRepository;

    public function __construct(SalesRepository $salesRepository)
    {
        $this->salesRepository = $salesRepository;
    }

    // ── Dashboard ─────────────────────────────────────────────

    public function getDashboardData(): array
    {
        $byYear        = $this->salesRepository->getRevenueByYear();
        $byProductLine = $this->salesRepository->getRevenueByProductLine();

        return [
            'summary'     => $this->salesRepository->getSummary(),
            'areaLabels'  => $this->toJson(array_column($byYear, 'Year')),
            'areaRevenue' => $this->toJson($this->toFloat(array_column($byYear, 'total_revenue'))),
            'areaProfit'  => $this->toJson($this->toFloat(array_column($byYear, 'total_profit'))),
            'barLabels'   => $this->toJson(array_column($byProductLine, 'Product_line')),
            'barRevenue'  => $this->toJson($this->toFloat(array_column($byProductLine, 'total_revenue'))),
        ];
    }

    // ── Charts page ───────────────────────────────────────────

    public function getChartsData(): array
    {
        $byYear        = $this->salesRepository->getRevenueByYear();
        $byOrderMethod = $this->salesRepository->getRevenueByOrderMethod();
        $byProductLine = $this->salesRepository->getRevenueByProductLine();

        return [
            'areaLabels'  => $this->toJson(array_column($byYear, 'Year')),
            'areaRevenue' => $this->toJson($this->toFloat(array_column($byYear, 'total_revenue'))),
            'areaProfit'  => $this->toJson($this->toFloat(array_column($byYear, 'total_profit'))),
            'barLabels'   => $this->toJson(array_column($byOrderMethod, 'Order_method_type')),
            'barRevenue'  => $this->toJson($this->toFloat(array_column($byOrderMethod, 'total_revenue'))),
            'barUnits'    => $this->toJson(array_map('intval', array_column($byOrderMethod, 'total_units'))),
            'pieLabels'   => $this->toJson(array_column($byProductLine, 'Product_line')),
            'pieRevenue'  => $this->toJson($this->toFloat(array_column($byProductLine, 'total_revenue'))),
        ];
    }

    // ── Tables page ───────────────────────────────────────────

    public function getTablesData(): array
    {
        return [
            'fields' => $this->salesRepository->getFields(),
        ];
    }

    // ── Server-side pagination (AJAX endpoint) ────────────────

    /**
     * Satu halaman data + metadata pagination.
     * $search diteruskan ke repository untuk filter LIKE ke semua kolom.
     */
    public function getPaginatedTable(int $page, int $perPage, string $search = ''): array
    {
        $total    = $this->salesRepository->countFiltered($search);
        $lastPage = $total > 0 ? (int) ceil($total / $perPage) : 1;
        $page     = max(1, min($page, $lastPage));
        $data     = $this->salesRepository->getPaginated($page, $perPage, $search);
        $fields   = $this->salesRepository->getFields();

        return [
            'data'         => $data,
            'fields'       => $fields,
            'search'       => $search,
            'current_page' => $page,
            'per_page'     => $perPage,
            'total'        => $total,
            'last_page'    => $lastPage,
            'from'         => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
            'to'           => min($page * $perPage, $total),
        ];
    }

    // ── Private helpers ───────────────────────────────────────

    private function toFloat(array $values): array
    {
        return array_map('floatval', $values);
    }

    private function toJson(array $data): string
    {
        return json_encode($data);
    }
}
