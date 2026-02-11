<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LogActivityController extends Controller
{
    /**
     * Display the activity log page.
     */
    public function index(): View
    {
        // Sample activity data - nanti bisa diganti dengan real data dari database
        $activities = [
            [
                'user' => 'admin',
                'activity' => 'Login ke sistem',
                'type' => 'Login',
                'type_badge' => 'blue',
                'time' => 'Hari ini @ 10:30',
            ],
            [
                'user' => 'admin',
                'activity' => 'Mengakses dashboard user',
                'type' => 'Akses',
                'type_badge' => 'green',
                'time' => 'Hari ini @ 10:35',
            ],
            [
                'user' => 'test',
                'activity' => 'Mendaftar akun baru',
                'type' => 'Registrasi',
                'type_badge' => 'purple',
                'time' => '10 Feb 2026 @ 08:15',
            ],
            [
                'user' => 'admin',
                'activity' => 'Logout dari sistem',
                'type' => 'Logout',
                'type_badge' => 'red',
                'time' => 'Kemarin @ 17:45',
            ],
        ];

        return view('admin.log-activities', [
            'activities' => $activities,
        ]);
    }
}
