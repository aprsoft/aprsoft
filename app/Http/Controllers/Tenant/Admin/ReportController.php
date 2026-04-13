<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function cash()
    {            
        return view('tenant.admin.reports.cash');
    } 

    public function amountMts3PerYear()
    {         
        return view('tenant.admin.reports.amount-mts3-per-year');
    } 

    
}
