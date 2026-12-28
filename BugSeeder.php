<?php

namespace Database\Seeders;

use App\Models\Bug;
use App\Models\User;
use Illuminate\Database\Seeder;

class BugSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $demoUser = User::where('email', 'user@bugtracker.local')->first();
        $demoUserId = $demoUser?->id;

        $bugs = [
            [
                'user_id' => $demoUserId,
                'title' => 'Checkout payment gateway timeout on UPI transactions',
                'description' => 'When customers select UPI payment on checkout and authorize on external app, the callback request times out after 30 seconds without updating order status to paid.',
                'project_name' => 'Mobile Banking App',
                'reported_by' => 'Neha Gupta',
                'assigned_to' => 'Rahul Sharma',
                'category' => 'Payment Gateway',
                'priority' => 'High',
                'status' => 'Open',
                'screenshot' => null,
                'reported_date' => now()->subDays(5)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(3)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'SQL syntax error on semester grade calculation query',
                'description' => 'Generating final semester report card crashes with PDOException when students have grade improvements in backlog subjects.',
                'project_name' => 'Student Management System',
                'reported_by' => 'Karan Malhotra',
                'assigned_to' => 'Priya Patel',
                'category' => 'Database',
                'priority' => 'Critical',
                'status' => 'In Progress',
                'screenshot' => null,
                'reported_date' => now()->subDays(7)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Patient admission date picker fails on Safari browsers',
                'description' => 'The HTML5 datepicker input on the Emergency Admission desk form fails to trigger native date picker modal on Apple WebKit/Safari desktop versions.',
                'project_name' => 'Hospital ERP',
                'reported_by' => 'Sneha Desai',
                'assigned_to' => 'Amit Verma',
                'category' => 'UI/UX',
                'priority' => 'Medium',
                'status' => 'Resolved',
                'screenshot' => null,
                'reported_date' => now()->subDays(12)->format('Y-m-d'),
                'expected_resolution_date' => now()->subDays(2)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Product filter by price range returns empty result set',
                'description' => 'When dragging the double slider below $50, the Ajax product grid returns 0 items even when matching discounted items exist in category.',
                'project_name' => 'E-Commerce Portal',
                'reported_by' => 'Rohan Mehta',
                'assigned_to' => 'Vikram Singh',
                'category' => 'Backend',
                'priority' => 'Low',
                'status' => 'Closed',
                'screenshot' => null,
                'reported_date' => now()->subDays(15)->format('Y-m-d'),
                'expected_resolution_date' => now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'user_id' => $demoUserId,
                'title' => 'Password reset link token expiration occurs prematurely',
                'description' => 'Security token sent in email reset link expires in 5 minutes instead of the configured 60 minutes window.',
                'project_name' => 'Student Management System',
                'reported_by' => 'Neha Gupta',
                'assigned_to' => 'Priya Patel',
                'category' => 'Security',
                'priority' => 'High',
                'status' => 'Open',
                'screenshot' => null,
                'reported_date' => now()->subDays(3)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(4)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Memory leak during batch invoice PDF export generation',
                'description' => 'Exporting more than 500 monthly vendor invoices causes PHP fatal error: Allowed memory size of 134217728 bytes exhausted in Dompdf.',
                'project_name' => 'E-Commerce Portal',
                'reported_by' => 'Karan Malhotra',
                'assigned_to' => 'Rahul Sharma',
                'category' => 'Performance',
                'priority' => 'Critical',
                'status' => 'In Progress',
                'screenshot' => null,
                'reported_date' => now()->subDays(4)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(5)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Doctor appointment conflict detection not triggering for overlapping slots',
                'description' => 'When booking OPD appointments for Dr. Sharma, system allows two patients to be scheduled at 10:30 AM simultaneously.',
                'project_name' => 'Hospital ERP',
                'reported_by' => 'Ankit Shah',
                'assigned_to' => 'Amit Verma',
                'category' => 'Backend',
                'priority' => 'High',
                'status' => 'Open',
                'screenshot' => null,
                'reported_date' => now()->subDays(2)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(6)->format('Y-m-d'),
            ],
            [
                'user_id' => $demoUserId,
                'title' => 'Session timeout modal fails to redirect to login screen',
                'description' => 'After 15 minutes of inactivity, warning modal appears but clicking Log In button triggers JavaScript uncaught TypeError.',
                'project_name' => 'Mobile Banking App',
                'reported_by' => 'Neha Gupta',
                'assigned_to' => 'Vikram Singh',
                'category' => 'UI/UX',
                'priority' => 'Medium',
                'status' => 'Resolved',
                'screenshot' => null,
                'reported_date' => now()->subDays(10)->format('Y-m-d'),
                'expected_resolution_date' => now()->subDays(1)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Broken image thumbnails when uploading PNG avatar on profile',
                'description' => 'Interlaced PNG uploads result in transparent grey boxes on navbar profile icon.',
                'project_name' => 'Student Management System',
                'reported_by' => 'Rohan Mehta',
                'assigned_to' => 'Rahul Sharma',
                'category' => 'UI/UX',
                'priority' => 'Low',
                'status' => 'Closed',
                'screenshot' => null,
                'reported_date' => now()->subDays(20)->format('Y-m-d'),
                'expected_resolution_date' => now()->subDays(16)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Cart total calculation ignores active discount coupon codes',
                'description' => 'Applying coupon FESTIVE20 decreases subtotal visually in breakdown but the final charge sent to payment gateway remains gross subtotal.',
                'project_name' => 'E-Commerce Portal',
                'reported_by' => 'Sneha Desai',
                'assigned_to' => 'Priya Patel',
                'category' => 'Backend',
                'priority' => 'Critical',
                'status' => 'In Progress',
                'screenshot' => null,
                'reported_date' => now()->subDays(1)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(1)->format('Y-m-d'),
            ],
            [
                'user_id' => null,
                'title' => 'Lab test report download button throws 500 internal server error',
                'description' => 'Clicking Download PDF on Pathology Blood Biochemistry report triggers HTTP 500 error when doctor signature image is missing from storage.',
                'project_name' => 'Hospital ERP',
                'reported_by' => 'Ankit Shah',
                'assigned_to' => 'Amit Verma',
                'category' => 'Backend',
                'priority' => 'High',
                'status' => 'Open',
                'screenshot' => null,
                'reported_date' => now()->subDays(2)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(3)->format('Y-m-d'),
            ],
            [
                'user_id' => $demoUserId,
                'title' => 'Biometric fingerprint authentication fallback to PIN fails',
                'description' => 'When 3 unsuccessful fingerprint attempts are recorded, keypad fails to load and application crashes.',
                'project_name' => 'Mobile Banking App',
                'reported_by' => 'Neha Gupta',
                'assigned_to' => 'Vikram Singh',
                'category' => 'Security',
                'priority' => 'Critical',
                'status' => 'Open',
                'screenshot' => null,
                'reported_date' => now()->subDays(1)->format('Y-m-d'),
                'expected_resolution_date' => now()->addDays(2)->format('Y-m-d'),
            ],
        ];

        foreach ($bugs as $bug) {
            Bug::create($bug);
        }
    }
}
