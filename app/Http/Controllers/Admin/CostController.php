<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\CostStats;
use App\Services\Admin\Pricing;
use Inertia\Inertia;
use Inertia\Response;

class CostController extends Controller
{
    public function index(CostStats $stats, Pricing $pricing): Response
    {
        return Inertia::render('admin/Costs', [
            'days' => $stats->perDay(),
            'users' => $stats->perUser(),
            'actions' => $stats->perAction(),
            'credit' => $stats->credit(),
            'hasDemoData' => $stats->hasDemoData(),
            'pricing' => $pricing->perTier(),
        ]);
    }
}
