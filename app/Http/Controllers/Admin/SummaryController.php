<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;

class SummaryController extends Controller
{
    public function index()
    {
        $summary = [
            'total_pendaftar' => Registration::count(),
            'total_kegiatan' => Event::count(),
            'rata_kuota' => round((float) Event::avg('quota'), 1),
            'kuota_terkecil' => Event::min('quota'),
            'kuota_terbesar' => Event::max('quota'),
        ];

        $perStatus = Registration::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.summary', compact('summary', 'perStatus'));
    }
}