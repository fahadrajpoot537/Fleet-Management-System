<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Driver;
use App\Models\Booking;
use App\Models\User;
use App\Models\DriverInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Total counts
        $totalUsers = User::count();
        $totalCars = Car::count();
        $totalDrivers = Driver::count();
        $activeBookings = Booking::where('status', 'active')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        
        // Car statistics
        $availableCars = Car::where('status', 'available')->count();
        $rentedCars = Car::where('status', 'rented')->count();
        $repairCars = Car::where('status', 'repair')->count();
        
        // Cars with expiring documents (within 1 month)
        $oneMonthFromNow = now()->addMonth();
        $today = now();
        
        $motExpiringCars = Car::whereNotNull('mot')
            ->whereBetween('mot', [$today, $oneMonthFromNow])
            ->count();
        
        $phvExpiringCars = Car::whereNotNull('phv')
            ->whereBetween('phv', [$today, $oneMonthFromNow])
            ->count();
        
        $roadTaxExpiringCars = Car::whereNotNull('road_tax')
            ->whereBetween('road_tax', [$today, $oneMonthFromNow])
            ->count();
        
        // Financial statistics
        // IMPORTANT: Only PAID payments count as income (not unpaid invoices)
        $totalPaidIncome = \App\Models\DriverPayment::where('status', 'paid')->sum('total_amount');
        $totalRevenue = $totalPaidIncome; // Alias for backward compatibility
        
        // Unpaid amounts (invoices that are not fully paid)
        $pendingInvoicesAmount = DriverInvoice::whereIn('status', ['sent', 'overdue'])->sum('total_amount');
        $pendingInvoicesCount = DriverInvoice::whereIn('status', ['sent', 'overdue'])->count();
        $paidInvoices = DriverInvoice::where('status', 'paid')->sum('total_amount');
        
        // Calculate actual unpaid amount across all invoices (mathematical unpaid)
        $allInvoices = DriverInvoice::all();
        $totalUnpaidAmount = 0;
        foreach ($allInvoices as $invoice) {
            $paidForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                ->where('status', 'paid')
                ->sum('total_amount');
            $unpaid = max(0, $invoice->total_amount - $paidForInvoice);
            $totalUnpaidAmount += $unpaid;
        }
        
        // Total expenses across all cars
        $totalExpenses = \App\Models\CarExpense::sum('amount');
        
        $totalSecurityDeposits = Booking::sum('security_deposit');
        
        // Ledger statistics (all drivers)
        $allLedgerEntries = \App\Models\DriverLedger::with(['driver', 'booking'])->get();
        $totalDebits = $allLedgerEntries->sum('debit');
        $totalCredits = $allLedgerEntries->sum('credit');
        $totalLedgerBalance = $totalDebits - $totalCredits;
        
        // Calculate NET Profit/Loss
        // Net Profit = Total Paid Income - Total Expenses
        // Note: Unpaid invoices do NOT count in profit
        $netProfitLoss = $totalPaidIncome - $totalExpenses;
        
        // Calculate profit/loss per car
        $cars = Car::with(['expenses', 'bookings.driver'])->get();
        $carProfitLoss = [];
        $totalProfit = 0;
        $totalLoss = 0;
        $carsInProfit = 0;
        $carsInLoss = 0;
        
        foreach ($cars as $car) {
            // Revenue = PAID payments only
            $revenue = $car->getTotalRevenue();
            $expenses = $car->getTotalExpenses();
            $profitLoss = $revenue - $expenses;
            
            // Get unpaid amount for this car's invoices
            $carBookingIds = $car->bookings()->pluck('id');
            $carInvoices = DriverInvoice::whereIn('booking_id', $carBookingIds)->get();
            $carUnpaid = 0;
            foreach ($carInvoices as $inv) {
                $paidForInv = \App\Models\DriverPayment::where('invoice_id', $inv->id)
                    ->where('status', 'paid')
                    ->sum('total_amount');
                $carUnpaid += max(0, $inv->total_amount - $paidForInv);
            }
            
            $carProfitLoss[] = [
                'car' => $car,
                'revenue' => $revenue,
                'expenses' => $expenses,
                'profit_loss' => $profitLoss,
                'unpaid' => $carUnpaid,
            ];
            
            if ($profitLoss >= 0) {
                $totalProfit += $profitLoss;
                $carsInProfit++;
            } else {
                $totalLoss += abs($profitLoss);
                $carsInLoss++;
            }
        }
        
        // Sort by profit/loss
        usort($carProfitLoss, function($a, $b) {
            return $b['profit_loss'] <=> $a['profit_loss'];
        });
        
        // Recent bookings
        $recentBookings = Booking::with(['car', 'driver'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Recent activity logs (limit to 3 for dashboard)
        $recentActivities = \App\Models\ActivityLog::with('user')
            ->latest()
            ->limit(3)
            ->get();
        
        // Cars in repair with descriptions
        $repairCarsWithDescriptions = Car::where('status', 'repair')
            ->with(['images'])
            ->orderBy('updated_at', 'desc')
            ->get();
        
        // Monthly statistics (last 6 months)
        $monthlyBookings = Booking::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Calculate percentage changes (comparing this month with last month)
        $thisMonthBookings = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $lastMonthBookings = Booking::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $bookingChange = $lastMonthBookings > 0 
            ? round((($thisMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100, 1)
            : 0;
        
        $thisMonthCars = Car::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $lastMonthCars = Car::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $carChange = $lastMonthCars > 0 
            ? round((($thisMonthCars - $lastMonthCars) / $lastMonthCars) * 100, 1)
            : 0;
        
        return view('dashboard', compact(
            'totalUsers',
            'totalCars',
            'totalDrivers',
            'activeBookings',
            'completedBookings',
            'availableCars',
            'rentedCars',
            'repairCars',
            'repairCarsWithDescriptions',
            'motExpiringCars',
            'phvExpiringCars',
            'roadTaxExpiringCars',
            'totalRevenue',
            'totalPaidIncome',
            'totalExpenses',
            'totalUnpaidAmount',
            'netProfitLoss',
            'pendingInvoicesAmount',
            'pendingInvoicesCount',
            'paidInvoices',
            'totalSecurityDeposits',
            'recentBookings',
            'recentActivities',
            'monthlyBookings',
            'bookingChange',
            'carChange',
            'carProfitLoss',
            'totalProfit',
            'totalLoss',
            'carsInProfit',
            'carsInLoss',
            'totalDebits',
            'totalCredits',
            'totalLedgerBalance'
        ));
    }
}
