<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MaintenanceController extends Controller
{
    /**
     * Put the application into maintenance mode.
     */
    public function down(Request $request)
    {
        try {
            // Check if already in maintenance mode
            $maintenanceFile = storage_path('framework/down');
            if (File::exists($maintenanceFile)) {
                return redirect()->back()->with('info', 'Application is already in maintenance mode.');
            }

            // Get optional parameters
            $secret = $request->input('secret', null);
            $retry = $request->input('retry', 60);
            $refresh = $request->input('refresh', 15);

            // Build artisan command parameters
            $parameters = [];

            if ($secret) {
                $parameters['--secret'] = $secret;
            }

            if ($retry) {
                $parameters['--retry'] = $retry;
            }

            if ($refresh) {
                $parameters['--refresh'] = $refresh;
            }

            // Execute artisan down command
            Artisan::call('down', $parameters);

            // Log activity
            \App\Models\ActivityLog::log('updated', 'Application put into maintenance mode by ' . auth()->user()->name, null);

            return redirect()->back()->with('success', 'Application has been put into maintenance mode successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to put application into maintenance mode: ' . $e->getMessage());
        }
    }

    /**
     * Bring the application back up from maintenance mode.
     */
    public function up()
    {
        try {
            // Check if already up
            $maintenanceFile = storage_path('framework/down');
            if (!File::exists($maintenanceFile)) {
                return redirect()->back()->with('info', 'Application is already online.');
            }

            // Execute artisan up command
            Artisan::call('up');

            // Log activity
            \App\Models\ActivityLog::log('updated', 'Application brought back online by ' . auth()->user()->name, null);

            return redirect()->back()->with('success', 'Application has been brought back online successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to bring application online: ' . $e->getMessage());
        }
    }

    /**
     * Check maintenance mode status.
     */
    public function status()
    {
        $maintenanceFile = storage_path('framework/down');
        $isDown = File::exists($maintenanceFile);

        return response()->json([
            'status' => $isDown ? 'down' : 'up',
            'is_maintenance_mode' => $isDown,
        ]);
    }
}
