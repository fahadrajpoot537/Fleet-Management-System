<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarExpense;
use Illuminate\Http\Request;

class CarExpenseController extends Controller
{
    /**
     * Display a listing of expenses for a car.
     */
    public function index(string $carId)
    {
        $car = Car::findOrFail($carId);
        $expenses = CarExpense::where('car_id', $carId)
            ->orderBy('expense_date', 'desc')
            ->paginate(15);
        
        return view('admin.cars.expenses.index', compact('car', 'expenses'));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create(string $carId)
    {
        $car = Car::findOrFail($carId);
        return view('admin.cars.expenses.create', compact('car'));
    }

    /**
     * Store a newly created expense.
     */
    public function store(Request $request, string $carId)
    {
        $car = Car::findOrFail($carId);
        
        // For repair expense, description is required
        $descriptionRule = $request->input('expense_type') === 'repair' 
            ? ['required', 'string', 'max:500']
            : ['nullable', 'string', 'max:255'];
        
        $validated = $request->validate([
            'expense_type' => ['required', 'string', 'in:repair,tax'],
            'amount' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'expense_date' => ['required', 'date'],
            'description' => $descriptionRule,
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.regex' => 'Amount can have maximum 2 decimal places.',
            'amount.max' => 'Amount cannot exceed 999,999.99.',
            'description.required' => 'Please provide a reason for repair (description is required for repair expenses).',
        ]);

        // Generate month_year for reporting
        $monthYear = \Carbon\Carbon::parse($validated['expense_date'])->format('Y-m');

        $expense = CarExpense::create([
            'car_id' => $carId,
            'expense_type' => $validated['expense_type'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'month_year' => $monthYear,
        ]);

        // Handle repair status and car status update
        if ($validated['expense_type'] === 'repair') {
            // Update car status to repair if it's not already
            if ($car->status !== 'repair') {
                $car->update(['status' => 'repair']);
            }
            
            // Sync consolidated ledger entry if it's a repair expense
            $ledgerService = new \App\Services\LedgerService();
            if ($car->activeBooking) {
                $ledgerService->syncBookingLedger($car->activeBooking);
            }
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Added {$validated['expense_type']} expense of Rs. {$validated['amount']} for car: {$car->make_model}", $expense);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.cars.expenses.index' : ($user->isManager() ? 'manager.cars.expenses.index' : 'employee.cars.expenses.index');
        
        return redirect()->route($redirectRoute, $carId)
            ->with('success', 'Expense added successfully!');
    }

    /**
     * Display the specified expense.
     */
    public function show(string $carId, string $id)
    {
        $car = Car::findOrFail($carId);
        $expense = CarExpense::where('car_id', $carId)->findOrFail($id);
        
        return view('admin.cars.expenses.show', compact('car', 'expense'));
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(string $carId, string $id)
    {
        $car = Car::findOrFail($carId);
        $expense = CarExpense::where('car_id', $carId)->findOrFail($id);
        
        return view('admin.cars.expenses.edit', compact('car', 'expense'));
    }

    /**
     * Update the specified expense.
     */
    public function update(Request $request, string $carId, string $id)
    {
        $car = Car::findOrFail($carId);
        $expense = CarExpense::where('car_id', $carId)->findOrFail($id);
        
        $validated = $request->validate([
            'expense_type' => ['required', 'string', 'in:repair,tax'],
            'amount' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.regex' => 'Amount can have maximum 2 decimal places.',
            'amount.max' => 'Amount cannot exceed 999,999.99.',
        ]);

        // Generate month_year for reporting
        $monthYear = \Carbon\Carbon::parse($validated['expense_date'])->format('Y-m');

        $oldExpenseType = $expense->expense_type;
        $oldAmount = $expense->amount;

        $expense->update([
            'expense_type' => $validated['expense_type'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'month_year' => $monthYear,
        ]);

        // Sync consolidated ledger entry for repair expenses
        $ledgerService = new \App\Services\LedgerService();
        if ($car->activeBooking && ($oldExpenseType === 'repair' || $validated['expense_type'] === 'repair')) {
            $ledgerService->syncBookingLedger($car->activeBooking);
        }

        // Log activity
        \App\Models\ActivityLog::log('updated', "Updated {$validated['expense_type']} expense for car: {$car->make_model}", $expense);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.cars.expenses.index' : ($user->isManager() ? 'manager.cars.expenses.index' : 'employee.cars.expenses.index');
        
        return redirect()->route($redirectRoute, $carId)
            ->with('success', 'Expense updated successfully!');
    }

    /**
     * Remove the specified expense.
     */
    public function destroy(string $carId, string $id)
    {
        $car = Car::findOrFail($carId);
        $expense = CarExpense::where('car_id', $carId)->findOrFail($id);
        $expenseData = $expense->toArray();
        
        // Sync consolidated ledger entry after repair expense deletion
        $ledgerService = new \App\Services\LedgerService();
        $expenseType = $expense->expense_type;
        $booking = $car->activeBooking;
        
        $expense->delete();
        
        if ($expenseType === 'repair' && $booking) {
            $ledgerService->syncBookingLedger($booking);
        }
        
        $expense->delete();

        // Log activity
        \App\Models\ActivityLog::log('deleted', "Deleted expense for car: {$car->make_model}", null, $expenseData);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.cars.expenses.index' : ($user->isManager() ? 'manager.cars.expenses.index' : 'employee.cars.expenses.index');
        
        return redirect()->route($redirectRoute, $carId)
            ->with('success', 'Expense deleted successfully!');
    }

}
