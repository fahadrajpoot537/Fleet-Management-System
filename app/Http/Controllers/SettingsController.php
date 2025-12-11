<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display the settings page with activity logs.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'action' => ['nullable', 'string', 'max:50', 'in:created,updated,deleted'],
            'model_type' => ['nullable', 'string', 'max:100'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'action.in' => 'Invalid action filter.',
            'user_id.exists' => 'Selected user does not exist.',
            'date_to.after_or_equal' => 'End date must be on or after the start date.',
        ]);
        
        $query = ActivityLog::with(['user'])
            ->latest();
        
        // Filter by action if provided
        if (isset($validated['action']) && $validated['action']) {
            $query->where('action', $validated['action']);
        }
        
        // Filter by model type if provided
        if (isset($validated['model_type']) && $validated['model_type']) {
            $query->where('model_type', $validated['model_type']);
        }
        
        // Filter by user if provided
        if (isset($validated['user_id']) && $validated['user_id']) {
            $query->where('user_id', $validated['user_id']);
        }
        
        // Filter by date range if provided
        if (isset($validated['date_from']) && $validated['date_from']) {
            $query->whereDate('created_at', '>=', $validated['date_from']);
        }
        
        if (isset($validated['date_to']) && $validated['date_to']) {
            $query->whereDate('created_at', '<=', $validated['date_to']);
        }
        
        $activityLogs = $query->paginate(50);
        
        // Get filter options
        $actions = ActivityLog::distinct()->pluck('action')->sort();
        $modelTypes = ActivityLog::distinct()->pluck('model_type')->filter()->sort();
        $users = \App\Models\User::select('id', 'name')->orderBy('name')->get();
        
        return view('admin.settings.index', compact('activityLogs', 'actions', 'modelTypes', 'users'));
    }
}
