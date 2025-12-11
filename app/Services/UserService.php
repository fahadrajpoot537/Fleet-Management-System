<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserService
{
    /**
     * Get allowed roles based on current user's permissions.
     */
    public function getAllowedRoles(): array
    {
        $user = auth()->user();
        return $user->isAdmin() 
            ? ['admin', 'manager', 'employee']
            : ['manager', 'employee'];
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data, ?UploadedFile $image = null): User
    {
        // Handle image upload
        if ($image) {
            $data['image'] = $image->store('users', 'public');
        }

        // Hash password
        $data['password'] = Hash::make($data['password']);

        // Create user
        $newUser = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'image' => $data['image'] ?? null,
        ]);

        // Assign role
        $newUser->assignRole($data['role']);

        // Log activity
        \App\Models\ActivityLog::log('created', "Created user: {$newUser->name} ({$newUser->email})", $newUser);

        // Send welcome notification
        $this->notifyUserCreated($newUser);

        return $newUser;
    }

    /**
     * Update an existing user.
     */
    public function updateUser(User $user, array $data, ?UploadedFile $image = null): User
    {
        // Handle image upload
        if ($image) {
            // Delete old image if exists
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $data['image'] = $image->store('users', 'public');
        } else {
            unset($data['image']);
        }

        // Update user
        $user->update($data);

        // Update role if changed
        $currentRole = $user->getPrimaryRole();
        if (!$currentRole || $currentRole->slug !== $data['role']) {
            // Remove all roles
            $user->roles()->detach();
            // Assign new role
            $user->assignRole($data['role']);
        }

        return $user->fresh();
    }

    /**
     * Delete a user.
     */
    public function deleteUser(User $user): void
    {
        // Delete user image if exists
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();
    }

    /**
     * Notify user about account creation.
     */
    private function notifyUserCreated(User $user): void
    {
        try {
            \App\Models\Notification::notifyUser(
                $user->id,
                'user_added',
                'Welcome to Arrow Car Hire',
                "Welcome {$user->name}! Your account has been created successfully. You can now access the system.",
                route('dashboard'),
                ['user_id' => $user->id]
            );
        } catch (\Exception $e) {
            Log::error('Failed to send user notification: ' . $e->getMessage());
        }
    }

    /**
     * Get redirect route based on user role.
     */
    public function getRedirectRoute(): string
    {
        $user = auth()->user();
        return $user->isAdmin() ? 'admin.users.index' : 'manager.users.index';
    }
}

