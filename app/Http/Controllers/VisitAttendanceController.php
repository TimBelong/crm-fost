<?php

declare(strict_types=1);

namespace App\Http\Controllers;

class VisitAttendanceController extends Controller
{
    public function manage(?int $shiftId)
    {
        return view('pages.planning-system.attendance.manage', compact('shiftId'));
    }
}
