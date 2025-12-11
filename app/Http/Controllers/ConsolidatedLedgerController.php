<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverInvoice;
use App\Models\DriverLedger;
use App\Models\DriverPayment;
use Illuminate\Http\Request;

class ConsolidatedLedgerController extends Controller
{
    /**
     * Display consolidated ledger for all drivers based on invoices.
     */
    public function index(Request $request)
    {
        // Get filter parameters
        $driverFilter = $request->get('driver_id');
        
        // Get all drivers with their invoices
        $allDrivers = Driver::with(['invoices', 'payments'])->get();
        
        // Filter drivers if driver_id is provided
        $drivers = $driverFilter 
            ? $allDrivers->filter(function($driver) use ($driverFilter) {
                return $driver->id == $driverFilter;
            })
            : $allDrivers;
        
        // Prepare ledger data based on invoices
        $ledgerData = [];
        $totalDebits = 0;
        $totalCredits = 0;
        
        foreach ($drivers as $driver) {
            // Get all invoices for this driver
            $invoices = $driver->invoices()->orderBy('invoice_date', 'desc')->get();
            
            foreach ($invoices as $invoice) {
                // Invoice creates a debit entry
                $debitAmount = $invoice->total_amount;
                $totalDebits += $debitAmount;
                
                // Get payments for this invoice
                $invoicePayments = DriverPayment::where('invoice_id', $invoice->id)
                    ->where('status', 'paid')
                    ->get();
                
                $paidAmount = $invoicePayments->sum('total_amount');
                $totalCredits += $paidAmount;
                
                $ledgerData[] = [
                    'driver' => $driver,
                    'invoice' => $invoice,
                    'date' => $invoice->invoice_date,
                    'type' => 'Invoice',
                    'description' => 'Invoice ' . $invoice->invoice_number,
                    'reference' => $invoice->invoice_number,
                    'debit' => $debitAmount,
                    'credit' => 0,
                    'status' => $invoice->status,
                ];
                
                // Add payment entries as credits
                foreach ($invoicePayments as $payment) {
                    $ledgerData[] = [
                        'driver' => $driver,
                        'invoice' => $invoice,
                        'payment' => $payment,
                        'date' => $payment->payment_date,
                        'type' => 'Payment',
                        'description' => 'Payment ' . $payment->payment_number . ' for Invoice ' . $invoice->invoice_number,
                        'reference' => $payment->payment_number,
                        'debit' => 0,
                        'credit' => $payment->total_amount,
                        'status' => $payment->status,
                    ];
                }
            }
        }
        
        // Sort by date (newest first)
        usort($ledgerData, function($a, $b) {
            return $b['date'] <=> $a['date'];
        });
        
        // Calculate running balance
        $balance = 0;
        foreach ($ledgerData as &$entry) {
            $balance = $balance + $entry['debit'] - $entry['credit'];
            $entry['balance'] = $balance;
        }
        
        $totalBalance = $totalDebits - $totalCredits;
        
        // Summary by driver
        $driverSummary = [];
        foreach ($drivers as $driver) {
            $driverInvoices = $driver->invoices()->get();
            $driverDebits = $driverInvoices->sum('total_amount');
            $driverPayments = DriverPayment::where('driver_id', $driver->id)
                ->where('status', 'paid')
                ->sum('total_amount');
            $driverCredits = $driverPayments;
            $driverBalance = $driverDebits - $driverCredits;
            
            $driverSummary[] = [
                'driver' => $driver,
                'total_debits' => $driverDebits,
                'total_credits' => $driverCredits,
                'balance' => $driverBalance,
                'invoice_count' => $driverInvoices->count(),
                'paid_invoice_count' => $driverInvoices->where('status', 'paid')->count(),
                'pending_invoice_count' => $driverInvoices->whereIn('status', ['sent', 'overdue'])->count(),
            ];
        }
        
        // Sort driver summary by balance (highest first)
        usort($driverSummary, function($a, $b) {
            return $b['balance'] <=> $a['balance'];
        });
        
        return view('admin.ledger.consolidated', compact(
            'ledgerData',
            'driverSummary',
            'totalDebits',
            'totalCredits',
            'totalBalance',
            'allDrivers',
            'driverFilter'
        ));
    }
}
