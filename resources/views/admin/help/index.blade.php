@extends('layouts.app')

@section('title', 'Help & Documentation')
@section('page-title', 'Help & Documentation')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page" style="color: var(--body-text);">Help</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header border-bottom" style="background-color: var(--card-bg);">
                    <h5 class="mb-0">
                        <i class="bi bi-question-circle me-2"></i>Help & Documentation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h4 class="mb-3">Welcome to Arrow Car Hire Management System</h4>
                        <p class="text-muted">This comprehensive guide will help you understand how to use the system effectively. Whether you're an Employee, Manager, or Admin, this documentation covers all features and workflows.</p>
                    </div>

                    <!-- Table of Contents -->
                    <div class="mb-4">
                        <h5 class="mb-3">Table of Contents</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#getting-started" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Getting Started</a></li>
                            <li class="mb-2"><a href="#car-management" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Car Management</a></li>
                            <li class="mb-2"><a href="#driver-management" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Driver Management</a></li>
                            <li class="mb-2"><a href="#booking-management" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Booking Management</a></li>
                            <li class="mb-2"><a href="#ledger-invoices" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Ledger & Invoices</a></li>
                            <li class="mb-2"><a href="#reports" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>Reports</a></li>
                            <li class="mb-2"><a href="#user-roles" class="text-decoration-none"><i class="bi bi-arrow-right me-2"></i>User Roles & Permissions</a></li>
                        </ul>
                    </div>

                    <hr class="my-4">

                    <!-- Getting Started -->
                    <section id="getting-started" class="mb-5">
                        <h4 class="mb-3">1. Getting Started</h4>
                        <div class="card border-0 shadow-sm mb-3" style="background-color: var(--sidebar-hover);">
                            <div class="card-body">
                                <h6><i class="bi bi-info-circle me-2"></i>System Overview</h6>
                                <p class="mb-0">Arrow Car Hire is a comprehensive fleet management system designed to manage cars, drivers, bookings, and financial transactions. The system supports three user roles: <strong>Admin</strong>, <strong>Manager</strong>, and <strong>Employee</strong>, each with different access levels.</p>
                            </div>
                        </div>
                        <h6 class="mt-3">Key Features:</h6>
                        <ul>
                            <li>Car inventory management</li>
                            <li>Driver registration and document management</li>
                            <li>Booking and assignment system</li>
                            <li>Weekly mileage tracking</li>
                            <li>Financial ledger and invoice management</li>
                            <li>Role-based access control</li>
                        </ul>
                    </section>

                    <!-- Car Management -->
                    <section id="car-management" class="mb-5">
                        <h4 class="mb-3">2. Car Management</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-car-front me-2"></i>Adding a New Car</h6>
                                <ol>
                                    <li>Navigate to <strong>Cars</strong> from the sidebar</li>
                                    <li>Click on <strong>"New Car"</strong> button</li>
                                    <li>Fill in the required information:
                                        <ul>
                                            <li>Make & Model</li>
                                            <li>Registration Number</li>
                                            <li>Year</li>
                                            <li>Color</li>
                                            <li>Status (Available/Rented/Repair)</li>
                                        </ul>
                                    </li>
                                    <li>Click <strong>"Add Car"</strong> to save</li>
                                </ol>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-pencil me-2"></i>Editing Car Information</h6>
                                <ol>
                                    <li>Go to the Cars list</li>
                                    <li>Click on the car you want to edit</li>
                                    <li>Click the <strong>"Edit"</strong> button</li>
                                    <li>Update the information and save</li>
                                </ol>
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="bi bi-lightbulb me-2"></i><strong>Tip:</strong> Only cars with "Available" status can be assigned to drivers. Make sure to update the status when a car is rented or under maintenance.
                        </div>
                    </section>

                    <!-- Driver Management -->
                    <section id="driver-management" class="mb-5">
                        <h4 class="mb-3">3. Driver Management</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-person-plus me-2"></i>Registering a New Driver</h6>
                                <ol>
                                    <li>Navigate to <strong>Drivers</strong> from the sidebar</li>
                                    <li>Click on <strong>"New Driver"</strong> button</li>
                                    <li>Enter driver information:
                                        <ul>
                                            <li>Full Name</li>
                                            <li>Phone Number</li>
                                            <li>Email Address</li>
                                            <li>Insurance Number</li>
                                        </ul>
                                    </li>
                                    <li>Upload driver documents (ID, License, etc.)</li>
                                    <li>Click <strong>"Add Driver"</strong> to save</li>
                                </ol>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-file-earmark-text me-2"></i>Managing Driver Documents</h6>
                                <p>You can upload multiple documents for each driver. Supported formats include images (JPEG, PNG, GIF, WebP). Documents are displayed in a gallery format on the driver's detail page.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Booking Management -->
                    <section id="booking-management" class="mb-5">
                        <h4 class="mb-3">4. Booking Management</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-calendar-check me-2"></i>Assigning a Car to a Driver</h6>
                                <ol>
                                    <li>Navigate to <strong>Bookings</strong> from the sidebar</li>
                                    <li>Click on <strong>"New Booking"</strong> button</li>
                                    <li>Select a Car (only available cars are shown)</li>
                                    <li>Select a Driver (only drivers without active bookings are shown)</li>
                                    <li>Enter the following details:
                                        <ul>
                                            <li><strong>Mileage at Assignment:</strong> Current mileage of the car</li>
                                            <li><strong>Charge Type:</strong> Weekly or Monthly</li>
                                            <li><strong>Charge Amount:</strong> The amount to charge per period</li>
                                            <li><strong>Security Deposit:</strong> Security deposit amount</li>
                                            <li><strong>Start Date:</strong> When the booking starts</li>
                                        </ul>
                                    </li>
                                    <li>Click <strong>"Assign Car"</strong> to complete</li>
                                </ol>
                                <div class="alert alert-success mt-3">
                                    <i class="bi bi-check-circle me-2"></i><strong>Note:</strong> A unique booking number (e.g., #BK00001) is automatically generated for each booking.
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-pencil-square me-2"></i>Editing a Booking</h6>
                                <p>You can edit active bookings to update charge amounts, mileage, or other details. The driver cannot be changed once a booking is created.</p>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-check-circle me-2"></i>Completing a Booking</h6>
                                <ol>
                                    <li>Go to the booking details page</li>
                                    <li>Click <strong>"Complete Booking"</strong> button</li>
                                    <li>Enter the end date</li>
                                    <li>Add any notes if needed</li>
                                    <li>Click <strong>"Complete Booking"</strong></li>
                                </ol>
                                <p class="mb-0 mt-2">When a booking is completed, the car status automatically changes to "Available".</p>
                            </div>
                        </div>
                    </section>

                    <!-- Ledger & Invoices -->
                    <section id="ledger-invoices" class="mb-5">
                        <h4 class="mb-3">5. Ledger & Invoices</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-journal-text me-2"></i>Driver Ledger</h6>
                                <p>The ledger maintains a complete record of all financial transactions for each driver. You can access it from the driver's detail page.</p>
                                <h6 class="mt-3">Adding Ledger Entries:</h6>
                                <ol>
                                    <li>Go to a driver's detail page</li>
                                    <li>Click <strong>"View Ledger & Invoices"</strong></li>
                                    <li>Click <strong>"Add Ledger Entry"</strong></li>
                                    <li>Select entry type:
                                        <ul>
                                            <li><strong>Charge:</strong> For charging the driver</li>
                                            <li><strong>Payment:</strong> For payments received</li>
                                            <li><strong>Adjustment:</strong> For corrections or adjustments</li>
                                        </ul>
                                    </li>
                                    <li>Enter period type (Weekly/Monthly) and dates</li>
                                    <li>Enter description and amounts (Debit or Credit)</li>
                                    <li>Save the entry</li>
                                </ol>
                                <div class="alert alert-info mt-3">
                                    <i class="bi bi-info-circle me-2"></i>The system automatically calculates the running balance for each entry.
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-receipt me-2"></i>Creating Invoices</h6>
                                <ol>
                                    <li>Navigate to driver's ledger page</li>
                                    <li>Click on <strong>"Invoices"</strong> tab</li>
                                    <li>Click <strong>"Create Invoice"</strong> button</li>
                                    <li>Fill in invoice details:
                                        <ul>
                                            <li>Invoice Date</li>
                                            <li>Period Type and Dates</li>
                                            <li>Subtotal and Tax (if applicable)</li>
                                            <li>Status (Draft/Sent/Paid/Overdue)</li>
                                            <li>Due Date</li>
                                        </ul>
                                    </li>
                                    <li>Click <strong>"Create Invoice"</strong></li>
                                </ol>
                                <div class="alert alert-success mt-3">
                                    <i class="bi bi-check-circle me-2"></i><strong>Automatic Processing:</strong> When an invoice is marked as "Paid", a payment entry is automatically created in the ledger.
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-eye me-2"></i>Viewing Ledger & Invoices</h6>
                                <p>The ledger page has two tabs:</p>
                                <ul>
                                    <li><strong>Ledger Tab:</strong> Shows all financial transactions with running balance</li>
                                    <li><strong>Invoices Tab:</strong> Shows all invoices with their status</li>
                                </ul>
                                <p class="mb-0">You can see the current balance, total debits, and total credits at the top of the ledger tab.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Reports -->
                    <section id="reports" class="mb-5">
                        <h4 class="mb-3">6. Reports</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-file-earmark-text me-2"></i>Weekly Mileage Reports</h6>
                                <ol>
                                    <li>Go to a driver's detail page</li>
                                    <li>Click <strong>"View Weekly Mileage Reports"</strong></li>
                                    <li>Click <strong>"Add Weekly Report"</strong> to record mileage</li>
                                    <li>Enter:
                                        <ul>
                                            <li>Week Start Date and End Date</li>
                                            <li>Weekly Mileage (kilometers driven)</li>
                                            <li>Notes (optional)</li>
                                        </ul>
                                    </li>
                                    <li>Save the report</li>
                                </ol>
                                <p class="mb-0 mt-2">The system tracks total mileage, number of weeks, and average weekly mileage for each driver.</p>
                            </div>
                        </div>
                    </section>

                    <!-- User Roles -->
                    <section id="user-roles" class="mb-5">
                        <h4 class="mb-3">7. User Roles & Permissions</h4>
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body">
                                <h6><i class="bi bi-shield-check me-2"></i>Role Overview</h6>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0" style="background-color: var(--sidebar-hover);">
                                            <div class="card-body">
                                                <h6 class="text-danger">Admin</h6>
                                                <ul class="small mb-0">
                                                    <li>Full system access</li>
                                                    <li>User management</li>
                                                    <li>Roles & Permissions</li>
                                                    <li>All features</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0" style="background-color: var(--sidebar-hover);">
                                            <div class="card-body">
                                                <h6 class="text-warning">Manager</h6>
                                                <ul class="small mb-0">
                                                    <li>Car & Driver management</li>
                                                    <li>Booking management</li>
                                                    <li>Ledger & Invoices</li>
                                                    <li>Reports access</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card border-0" style="background-color: var(--sidebar-hover);">
                                            <div class="card-body">
                                                <h6 class="text-info">Employee</h6>
                                                <ul class="small mb-0">
                                                    <li>View cars & drivers</li>
                                                    <li>Create bookings</li>
                                                    <li>Add mileage reports</li>
                                                    <li>Basic operations</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Best Practices -->
                    <section id="best-practices" class="mb-5">
                        <h4 class="mb-3">8. Best Practices</h4>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <ul>
                                    <li><strong>Always verify car availability</strong> before assigning to a driver</li>
                                    <li><strong>Keep driver documents updated</strong> and ensure they are clear and readable</li>
                                    <li><strong>Record accurate mileage</strong> at the time of assignment</li>
                                    <li><strong>Update booking status</strong> promptly when bookings are completed</li>
                                    <li><strong>Maintain ledger entries regularly</strong> for accurate financial tracking</li>
                                    <li><strong>Generate invoices on time</strong> to ensure timely payments</li>
                                    <li><strong>Review reports periodically</strong> to track driver performance</li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <!-- Support -->
                    <section id="support" class="mb-4">
                        <div class="alert alert-primary">
                            <h6><i class="bi bi-headset me-2"></i>Need Additional Help?</h6>
                            <p class="mb-0">If you encounter any issues or need further assistance, please contact your system administrator or IT support team.</p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

