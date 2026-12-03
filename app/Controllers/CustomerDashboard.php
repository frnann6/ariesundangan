<?php

namespace App\Controllers;

class CustomerDashboard extends BaseController
{
    public function index()
    {
        $user = auth()->user();

        return view('dashboards/customer', [
            'user' => $user,
        ]);
    }
}
