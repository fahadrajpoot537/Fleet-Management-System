<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'Full system access with all permissions',
            ]
        );

        $managerRole = Role::firstOrCreate(
            ['slug' => 'manager'],
            [
                'name' => 'Manager',
                'description' => 'Can manage bookings, cars, and employees',
            ]
        );

        $employeeRole = Role::firstOrCreate(
            ['slug' => 'employee'],
            [
                'name' => 'Employee',
                'description' => 'Can view and manage assigned bookings',
            ]
        );

        // Create Permissions
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'description' => 'Can view dashboard'],
            
            // User Management
            ['name' => 'View Users', 'slug' => 'view-users', 'description' => 'Can view users list'],
            ['name' => 'Create Users', 'slug' => 'create-users', 'description' => 'Can create new users'],
            ['name' => 'Edit Users', 'slug' => 'edit-users', 'description' => 'Can edit users'],
            ['name' => 'Delete Users', 'slug' => 'delete-users', 'description' => 'Can delete users'],
            
            // Car Management
            ['name' => 'View Cars', 'slug' => 'view-cars', 'description' => 'Can view cars list'],
            ['name' => 'Create Cars', 'slug' => 'create-cars', 'description' => 'Can create new cars'],
            ['name' => 'Edit Cars', 'slug' => 'edit-cars', 'description' => 'Can edit cars'],
            ['name' => 'Delete Cars', 'slug' => 'delete-cars', 'description' => 'Can delete cars'],
            
            // Driver Management
            ['name' => 'View Drivers', 'slug' => 'view-drivers', 'description' => 'Can view drivers list'],
            ['name' => 'Create Drivers', 'slug' => 'create-drivers', 'description' => 'Can create new drivers'],
            ['name' => 'Edit Drivers', 'slug' => 'edit-drivers', 'description' => 'Can edit drivers'],
            ['name' => 'Delete Drivers', 'slug' => 'delete-drivers', 'description' => 'Can delete drivers'],
            
            // Booking Management
            ['name' => 'View Bookings', 'slug' => 'view-bookings', 'description' => 'Can view bookings'],
            ['name' => 'Create Bookings', 'slug' => 'create-bookings', 'description' => 'Can create bookings'],
            ['name' => 'Edit Bookings', 'slug' => 'edit-bookings', 'description' => 'Can edit bookings'],
            ['name' => 'Delete Bookings', 'slug' => 'delete-bookings', 'description' => 'Can delete bookings'],
            ['name' => 'Complete Bookings', 'slug' => 'complete-bookings', 'description' => 'Can complete bookings'],
            ['name' => 'Cancel Bookings', 'slug' => 'cancel-bookings', 'description' => 'Can cancel bookings'],
            
            // Driver Mileage Reports
            ['name' => 'View Mileage Reports', 'slug' => 'view-mileage-reports', 'description' => 'Can view mileage reports'],
            ['name' => 'Create Mileage Reports', 'slug' => 'create-mileage-reports', 'description' => 'Can create mileage reports'],
            ['name' => 'Edit Mileage Reports', 'slug' => 'edit-mileage-reports', 'description' => 'Can edit mileage reports'],
            ['name' => 'Delete Mileage Reports', 'slug' => 'delete-mileage-reports', 'description' => 'Can delete mileage reports'],
            
            // Driver Ledger
            ['name' => 'View Driver Ledger', 'slug' => 'view-driver-ledger', 'description' => 'Can view driver ledger'],
            ['name' => 'Create Driver Ledger', 'slug' => 'create-driver-ledger', 'description' => 'Can create driver ledger entries'],
            ['name' => 'Edit Driver Ledger', 'slug' => 'edit-driver-ledger', 'description' => 'Can edit driver ledger entries'],
            ['name' => 'Delete Driver Ledger', 'slug' => 'delete-driver-ledger', 'description' => 'Can delete driver ledger entries'],
            
            // Driver Invoices
            ['name' => 'View Driver Invoices', 'slug' => 'view-driver-invoices', 'description' => 'Can view driver invoices'],
            ['name' => 'Create Driver Invoices', 'slug' => 'create-driver-invoices', 'description' => 'Can create driver invoices'],
            ['name' => 'Edit Driver Invoices', 'slug' => 'edit-driver-invoices', 'description' => 'Can edit driver invoices'],
            ['name' => 'Delete Driver Invoices', 'slug' => 'delete-driver-invoices', 'description' => 'Can delete driver invoices'],
            ['name' => 'Auto Generate Invoices', 'slug' => 'auto-generate-invoices', 'description' => 'Can auto-generate invoices'],
            
            // Driver Payments
            ['name' => 'View Driver Payments', 'slug' => 'view-driver-payments', 'description' => 'Can view driver payments'],
            ['name' => 'Create Driver Payments', 'slug' => 'create-driver-payments', 'description' => 'Can create driver payments'],
            ['name' => 'Edit Driver Payments', 'slug' => 'edit-driver-payments', 'description' => 'Can edit driver payments'],
            ['name' => 'Delete Driver Payments', 'slug' => 'delete-driver-payments', 'description' => 'Can delete driver payments'],
            
            // Reports
            ['name' => 'View Reports', 'slug' => 'view-reports', 'description' => 'Can view reports'],
            ['name' => 'Generate Reports', 'slug' => 'generate-reports', 'description' => 'Can generate reports'],
            
            // Profile
            ['name' => 'View Profile', 'slug' => 'view-profile', 'description' => 'Can view own profile'],
            ['name' => 'Edit Profile', 'slug' => 'edit-profile', 'description' => 'Can edit own profile'],
            
            // Settings
            ['name' => 'View Settings', 'slug' => 'view-settings', 'description' => 'Can view settings'],
            ['name' => 'Edit Settings', 'slug' => 'edit-settings', 'description' => 'Can edit settings'],
            
            // Help
            ['name' => 'View Help', 'slug' => 'view-help', 'description' => 'Can view help documentation'],
            
            // Notifications
            ['name' => 'View Notifications', 'slug' => 'view-notifications', 'description' => 'Can view notifications'],
            ['name' => 'Manage Notifications', 'slug' => 'manage-notifications', 'description' => 'Can manage notifications'],
            
            // Role & Permission Management
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'description' => 'Can manage roles and permissions'],
            ['name' => 'Manage Permissions', 'slug' => 'manage-permissions', 'description' => 'Can manage permissions'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // Assign Permissions to Admin Role (All permissions)
        $adminRole->permissions()->syncWithoutDetaching(Permission::pluck('id'));

        // Assign Permissions to Manager Role
        $managerPermissions = [
            'view-dashboard',
            'view-users', 'create-users', 'edit-users',
            'view-cars', 'create-cars', 'edit-cars', 'delete-cars',
            'view-drivers', 'create-drivers', 'edit-drivers', 'delete-drivers',
            'view-bookings', 'create-bookings', 'edit-bookings', 'delete-bookings', 'complete-bookings', 'cancel-bookings',
            'view-mileage-reports', 'create-mileage-reports', 'edit-mileage-reports', 'delete-mileage-reports',
            'view-driver-ledger', 'create-driver-ledger', 'edit-driver-ledger', 'delete-driver-ledger',
            'view-driver-invoices', 'create-driver-invoices', 'edit-driver-invoices', 'delete-driver-invoices', 'auto-generate-invoices',
            'view-driver-payments', 'create-driver-payments', 'edit-driver-payments', 'delete-driver-payments',
            'view-reports', 'generate-reports',
            'view-profile', 'edit-profile',
            'view-settings',
            'view-help',
            'view-notifications', 'manage-notifications',
        ];
        
        foreach ($managerPermissions as $permSlug) {
            $permission = Permission::where('slug', $permSlug)->first();
            if ($permission) {
                $managerRole->permissions()->syncWithoutDetaching([$permission->id]);
            }
        }

        // Assign Permissions to Employee Role
        $employeePermissions = [
            'view-dashboard',
            'view-cars',
            'view-drivers',
            'view-bookings', 'create-bookings', 'edit-bookings', 'complete-bookings', 'cancel-bookings',
            'view-mileage-reports', 'create-mileage-reports', 'edit-mileage-reports',
            'view-driver-ledger',
            'view-driver-invoices',
            'view-driver-payments', 'create-driver-payments',
            'view-profile', 'edit-profile',
            'view-help',
            'view-notifications', 'manage-notifications',
        ];
        
        foreach ($employeePermissions as $permSlug) {
            $permission = Permission::where('slug', $permSlug)->first();
            if ($permission) {
                $employeeRole->permissions()->syncWithoutDetaching([$permission->id]);
            }
        }

        // Create Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@arrowcarhire.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        if (!$adminUser->hasRole('admin')) {
            $adminUser->assignRole('admin');
        }

        // Create Manager User
        $managerUser = User::firstOrCreate(
            ['email' => 'manager@arrowcarhire.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
            ]
        );

        if (!$managerUser->hasRole('manager')) {
            $managerUser->assignRole('manager');
        }

        // Create Employee User
        $employeeUser = User::firstOrCreate(
            ['email' => 'employee@arrowcarhire.com'],
            [
                'name' => 'Employee User',
                'password' => Hash::make('password'),
            ]
        );

        if (!$employeeUser->hasRole('employee')) {
            $employeeUser->assignRole('employee');
        }

        $this->command->info('Roles and Permissions seeded successfully!');
        $this->command->info('');
        $this->command->info('Default Users Created:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('Admin:    admin@arrowcarhire.com / password');
        $this->command->info('Manager:  manager@arrowcarhire.com / password');
        $this->command->info('Employee: employee@arrowcarhire.com / password');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
    }
}
