<?php

namespace App\Http\Controllers\Tenant\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meter;
use Illuminate\Http\Request;

class ReadingController extends Controller
{
   
    public function index(Meter $meter)
    {
       
        return view('tenant.admin.readings.meter.index',compact('meter'));
    }


    public function create()
    {
        return view('tenant.admin.readings.create');
    }

  
    public function store(Request $request)
    {
        //
    }

  
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
