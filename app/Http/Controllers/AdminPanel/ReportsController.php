<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Exports\ClientSubscriptionsExport;
use App\Exports\DataExport;
use Dflydev\DotAccessData\Data;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view reports');
    }

    public function index(Request $request)
    {
        $query = Client::with(['courses', 'consultations', 'researches']);

        // Apply subscription type filter
        if ($request->has('subscription_type')) {
            switch ($request->subscription_type) {
                case 'courses':
                    $query->has('courses');
                    break;
                case 'consultations':
                    $query->has('consultations');
                    break;
                case 'researches':
                    $query->has('researches');
                    break;
                default:
                    $query->where(function($q) {
                        $q->has('courses')
                          ->orHas('consultations')
                          ->orHas('researches');
                    });
            }
        } else {
            $query->where(function($q) {
                $q->has('courses')
                  ->orHas('consultations')
                  ->orHas('researches');
            });
        }

        $clients = $query->paginate(10);

        return view('AdminPanel.reports.index', compact('clients'));
    }

    public function export(Request $request)
    {
        return Excel::download(new DataExport($request), 'client_subscriptions.xlsx');
    }
}
