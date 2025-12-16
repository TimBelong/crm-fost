<?php

namespace App\Http\Controllers;

use App\DataTables\VisitsScheduleDataTable;
use Illuminate\Support\Facades\Auth;

class DiskController extends Controller
{
    public function index()
    {
        $diskPath = "/";

        $freeSpaceBytes = disk_free_space($diskPath);
        $totalSpaceBytes = disk_total_space($diskPath);

        $freeSpace = round($freeSpaceBytes / (1024 ** 2));
        $totalSpace = round($totalSpaceBytes / (1024 ** 2));
        $usedSpace = round($totalSpace - $freeSpace);

        return view('pages.disk-details.list', compact('freeSpace', 'totalSpace', 'usedSpace'));

    }
}