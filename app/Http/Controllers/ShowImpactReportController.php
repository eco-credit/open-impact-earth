<?php

namespace App\Http\Controllers;

use App\Models\Output;
use App\Models\User;
use Illuminate\Http\Request;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;

class ShowImpactReportController extends Controller
{
    public function __invoke(Request $request, Output $output)
    {
        $impactReport = $output->impactReport;

        $chart = new LaravelChart([
            'chart_type' => 'line',
            'chart_title' => 'Impact Report',
            'report_type' => 'group_by_date',
            'model' => User::class,
            'group_by_field' => 'created_at',
            'group_by_period' => 'month',
        ]);

        return view('impact-reports.show', compact('output', 'impactReport', 'chart'));
    }
}
