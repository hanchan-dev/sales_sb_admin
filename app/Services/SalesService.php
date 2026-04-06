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


    public function getDashboardData(): array
    {
        $byYear        = $this->salesRepository->getRevenueByYear();
        $byProductLine = $this->salesRepository->getRevenueByProductLine();

        return [
            'fields'      => $this->salesRepository->getFields(),
            'salesData'   => $this->salesRepository->getAll(),
            'summary'     => $this->salesRepository->getSummary(),

            'areaLabels'  => $this->toJson(array_column($byYear, 'Year')),
            'areaRevenue' => $this->toJson($this->toFloat(array_column($byYear, 'total_revenue'))),
            'areaProfit'  => $this->toJson($this->toFloat(array_column($byYear, 'total_profit'))),
            'barLabels'   => $this->toJson(array_column($byProductLine, 'Product_line')),
            'barRevenue'  => $this->toJson($this->toFloat(array_column($byProductLine, 'total_revenue'))),
        ];
    }

    // ── Charts page ───────────────────────────────────────────

    /**
     * Data untuk halaman charts (3 chart lengkap).
     */
    public function getChartsData(): array
    {
        $byYear        = $this->salesRepository->getRevenueByYear();
        $byOrderMethod = $this->salesRepository->getRevenueByOrderMethod();
        $byProductLine = $this->salesRepository->getRevenueByProductLine();

        return [
            // Area
            'areaLabels'  => $this->toJson(array_column($byYear, 'Year')),
            'areaRevenue' => $this->toJson($this->toFloat(array_column($byYear, 'total_revenue'))),
            'areaProfit'  => $this->toJson($this->toFloat(array_column($byYear, 'total_profit'))),
            // Bar
            'barLabels'   => $this->toJson(array_column($byOrderMethod, 'Order_method_type')),
            'barRevenue'  => $this->toJson($this->toFloat(array_column($byOrderMethod, 'total_revenue'))),
            'barUnits'    => $this->toJson(array_map('intval', array_column($byOrderMethod, 'total_units'))),
            // Pie
            'pieLabels'   => $this->toJson(array_column($byProductLine, 'Product_line')),
            'pieRevenue'  => $this->toJson($this->toFloat(array_column($byProductLine, 'total_revenue'))),
        ];
    }



    /**
     * Data untuk halaman tables.
     */
    public function getTablesData(): array
    {
        return [
            'fields'    => $this->salesRepository->getFields(),
            'salesData' => $this->salesRepository->getAll(),
        ];
    }



    /**
     * Cast array of strings ke float.
     * Perlu karena hasil DB query bertipe string, Chart.js butuh number.
     */
    private function toFloat(array $values): array
    {
        return array_map('floatval', $values);
    }

    /**
     * Encode array ke JSON.
     */
    private function toJson(array $data): string
    {
        return json_encode($data);
    }
}
