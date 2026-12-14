<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\CostStats;
use Inertia\Inertia;
use Inertia\Response;

class CostController extends Controller
{
    public function index(CostStats $stats): Response
    {
        return Inertia::render('admin/Costs', [
            'days' => $stats->perDay(),
            'users' => $stats->perUser(),
            'actions' => $stats->perAction(),
            'credit' => $stats->credit(),
            'hasDemoData' => $stats->hasDemoData(),
        ]);
    }
}
