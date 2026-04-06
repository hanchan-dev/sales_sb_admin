<?php

namespace App\Controllers;

use App\Services\SalesService;
use Config\Services;

/**
 * Dashboard Controller
 *
 * Tugasnya hanya:
 * 1. Terima HTTP request
 * 2. Minta data ke Service
 * 3. Kirim data ke View
 *
 * Tidak ada query, tidak ada business logic di sini.
 */
class Dashboard extends BaseController
{
    private SalesService $salesService;

    public function __construct()
    {
        $this->salesService = Services::salesService();
    }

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
}
