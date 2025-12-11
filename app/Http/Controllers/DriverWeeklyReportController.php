<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverWeeklyReportController extends Controller
{
    /**
     * Display a listing of all drivers with their weekly reports.
     */
    public function index()
    {
        // Get all drivers with active bookings and their weekly reports
        $drivers = Driver::with(['activeBooking.car', 'activeBooking.mileageReports'])
            ->whereHas('activeBooking')
            ->get()
            ->map(function ($driver) {
                $activeBooking = $driver->activeBooking;
                $reports = $activeBooking ? $activeBooking->mileageReports : collect();
                
                $driver->total_weeks = $reports->count();
                $driver->total_mileage = $reports->sum('weekly_mileage');
                $driver->average_weekly_mileage = $driver->total_weeks > 0 
                    ? round($driver->total_mileage / $driver->total_weeks, 2) 
                    : 0;
                
                return $driver;
            });
        
        return view('admin.driver-weekly-reports.index', compact('drivers'));
    }
}
