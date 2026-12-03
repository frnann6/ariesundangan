<?php

namespace App\Controllers;

class AdminDashboard extends BaseController
{
    public function index()
    {
        $user = auth()->user();

        return view('dashboards/admin', [
            'user' => $user,
        ]);
    }
}
