<?php

namespace App\Controllers;

use App\Services\SalesService;
use Config\Services;

class Dashboard extends BaseController
{
    private SalesService $salesService;

    public function __construct()
    {
        $this->salesService = Services::salesService();
    }

    // ── Halaman HTML ──────────────────────────────────────────

    public function index(): string
    {
        return view('dashboard/index', array_merge(
            ['title' => 'Dashboard'],
            $this->salesService->getDashboardData()
        ));
    }

    public function charts(): string
    {
        return view('dashboard/charts', array_merge(
            ['title' => 'Charts'],
            $this->salesService->getChartsData()
        ));
    }

    public function tables(): string
    {
        return view('dashboard/tables', array_merge(
            ['title' => 'Tables'],
            $this->salesService->getTablesData()
        ));
    }

    // ── AJAX / JSON endpoint ──────────────────────────────────

    /**
     * GET /api/table-data?page=1&per_page=10&search=usa
     * Dipanggil fetch() di browser — return JSON.
     */
    public function tableData(): \CodeIgniter\HTTP\ResponseInterface
    {
        $page    = (int)    ($this->request->getGet('page')     ?? 1);
        $perPage = (int)    ($this->request->getGet('per_page') ?? 10);
        $search  = (string) ($this->request->getGet('search')   ?? '');
        $search  = trim($search);

        // Whitelist per_page agar tidak sembarangan
        if (!in_array($perPage, [10, 25, 50, 100])) {
            $perPage = 10;
        }

        $result = $this->salesService->getPaginatedTable($page, $perPage, $search);

        return $this->response
                    ->setContentType('application/json')
                    ->setJSON($result);
    }
}
