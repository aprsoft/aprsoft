<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::orderBy('created_at', 'desc')->get();

        // Marcar como leídas al ingresar
        Alert::where('read', false)->update(['read' => true]);

        return view('tenant.admin.alerts.index', compact('alerts'));
    }
}
