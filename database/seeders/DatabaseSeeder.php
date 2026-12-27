<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = now();
        $defaultPassword = Hash::make('password');

        // 1. Departments
        $itId = DB::table('departments')->insertGetId([
            'name' => 'IT Support',
            'location' => 'Building A - Floor 3',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $hrId = DB::table('departments')->insertGetId([
            'name' => 'Human Resources',
            'location' => 'Building A - Floor 2',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $financeId = DB::table('departments')->insertGetId([
            'name' => 'Finance',
            'location' => 'Building B - Floor 1',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $salesId = DB::table('departments')->insertGetId([
            'name' => 'Sales',
            'location' => 'Building B - Floor 2',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2. Users (all share password: "password")
        $adminId = DB::table('users')->insertGetId([
            'department_id' => $itId,
            'name' => 'Alex Carter',
            'email' => 'admin@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'admin',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $techId = DB::table('users')->insertGetId([
            'department_id' => $itId,
            'name' => 'Marcus Reed',
            'email' => 'tech@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'technician',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $techTwoId = DB::table('users')->insertGetId([
            'department_id' => $itId,
            'name' => 'Sarah Miller',
            'email' => 'sarah.tech@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'technician',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $johnId = DB::table('users')->insertGetId([
            'department_id' => $financeId,
            'name' => 'John Doe',
            'email' => 'john.doe@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'employee',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $mariaId = DB::table('users')->insertGetId([
            'department_id' => $hrId,
            'name' => 'Maria Garcia',
            'email' => 'maria.garcia@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'employee',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $davidId = DB::table('users')->insertGetId([
            'department_id' => $salesId,
            'name' => 'David Lee',
            'email' => 'david.lee@itdesk.local',
            'email_verified_at' => $now,
            'password' => $defaultPassword,
            'role' => 'employee',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 3. Hardware Assets (memorable serial numbers for testing lookup)
        $assetDellId = DB::table('assets')->insertGetId([
            'serial_number' => 'PC-DELL-001',
            'name' => 'Dell Latitude 5540',
            'category' => 'pc',
            'brand' => 'Dell',
            'model' => 'Latitude 5540',
            'status' => 'assigned',
            'assigned_user_id' => $johnId,
            'department_id' => $financeId,
            'notes' => 'Primary accounting workstation. 16GB RAM, 512GB SSD.',
            'created_at' => $now->copy()->subMonths(6),
            'updated_at' => $now->copy()->subDays(2),
        ]);

        $assetHpId = DB::table('assets')->insertGetId([
            'serial_number' => 'PC-HP-002',
            'name' => 'HP EliteBook 840 G10',
            'category' => 'pc',
            'brand' => 'HP',
            'model' => 'EliteBook 840 G10',
            'status' => 'assigned',
            'assigned_user_id' => $mariaId,
            'department_id' => $hrId,
            'notes' => 'Includes USB-C docking station.',
            'created_at' => $now->copy()->subMonths(4),
            'updated_at' => $now->copy()->subDays(5),
        ]);

        $assetMonitorId = DB::table('assets')->insertGetId([
            'serial_number' => 'MON-LG-003',
            'name' => 'LG UltraWide 29"',
            'category' => 'monitor',
            'brand' => 'LG',
            'model' => '29WP500-B',
            'status' => 'maintenance',
            'assigned_user_id' => $davidId,
            'department_id' => $salesId,
            'notes' => 'Flickering HDMI port reported.',
            'created_at' => $now->copy()->subMonths(8),
            'updated_at' => $now->copy()->subDay(),
        ]);

        $assetMouseId = DB::table('assets')->insertGetId([
            'serial_number' => 'MOU-LOG-004',
            'name' => 'Logitech MX Master 3S',
            'category' => 'mouse',
            'brand' => 'Logitech',
            'model' => 'MX Master 3S',
            'status' => 'assigned',
            'assigned_user_id' => $johnId,
            'department_id' => $financeId,
            'notes' => 'Bluetooth paired with PC-DELL-001.',
            'created_at' => $now->copy()->subMonths(3),
            'updated_at' => $now->copy()->subMonths(3),
        ]);

        $assetPrinterId = DB::table('assets')->insertGetId([
            'serial_number' => 'PRT-CAN-005',
            'name' => 'Canon imageCLASS MF455dw',
            'category' => 'printer',
            'brand' => 'Canon',
            'model' => 'MF455dw',
            'status' => 'assigned',
            'assigned_user_id' => null,
            'department_id' => $hrId,
            'notes' => 'Shared network printer at HR corridor. IP: 10.0.2.45',
            'created_at' => $now->copy()->subYear(),
            'updated_at' => $now->copy()->subDays(3),
        ]);

        DB::table('assets')->insert([
            [
                'serial_number' => 'PC-LEN-006',
                'name' => 'Lenovo ThinkPad T14',
                'category' => 'pc',
                'brand' => 'Lenovo',
                'model' => 'ThinkPad T14 Gen 4',
                'status' => 'available',
                'assigned_user_id' => null,
                'department_id' => $itId,
                'notes' => 'Spare laptop imaged and ready for assignment.',
                'created_at' => $now->copy()->subMonth(),
                'updated_at' => $now->copy()->subMonth(),
            ],
            [
                'serial_number' => 'MON-SAM-007',
                'name' => 'Samsung 24" IPS',
                'category' => 'monitor',
                'brand' => 'Samsung',
                'model' => 'S24R350',
                'status' => 'retired',
                'assigned_user_id' => null,
                'department_id' => $itId,
                'notes' => 'Backlight failed. Pending disposal.',
                'created_at' => $now->copy()->subYears(2),
                'updated_at' => $now->copy()->subDays(10),
            ],
        ]);

        // 4. Tickets (PC-DELL-001 has multiple tickets to showcase serial history!)
        $ticket1Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0001',
            'asset_id' => $assetDellId,
            'reporter_id' => $johnId,
            'assigned_to_id' => $techId,
            'title' => 'Random Wi-Fi disconnects during calls',
            'description' => 'The laptop drops wireless connection every 20 minutes while connected to the 5GHz network.',
            'priority' => 'medium',
            'status' => 'resolved',
            'resolved_at' => $now->copy()->subDays(28),
            'created_at' => $now->copy()->subDays(30),
            'updated_at' => $now->copy()->subDays(28),
        ]);

        $ticket2Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0002',
            'asset_id' => $assetDellId,
            'reporter_id' => $johnId,
            'assigned_to_id' => $techId,
            'title' => 'Laptop overheating and loud fan noise',
            'description' => 'Since yesterday the fan stays at maximum speed even with only Excel and a browser open.',
            'priority' => 'critical',
            'status' => 'in_progress',
            'resolved_at' => null,
            'created_at' => $now->copy()->subDays(2),
            'updated_at' => $now->copy()->subHours(4),
        ]);

        $ticket3Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0003',
            'asset_id' => $assetMonitorId,
            'reporter_id' => $davidId,
            'assigned_to_id' => $techTwoId,
            'title' => 'Monitor screen flickers intermittently',
            'description' => 'The image cuts to black for 2 seconds whenever someone walks near the desk or moves the cable.',
            'priority' => 'medium',
            'status' => 'open',
            'resolved_at' => null,
            'created_at' => $now->copy()->subDay(),
            'updated_at' => $now->copy()->subDay(),
        ]);

        $ticket4Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0004',
            'asset_id' => $assetPrinterId,
            'reporter_id' => $mariaId,
            'assigned_to_id' => null,
            'title' => 'Paper jam in tray 2',
            'description' => 'Every print job larger than 5 pages gets stuck inside tray 2.',
            'priority' => 'low',
            'status' => 'open',
            'resolved_at' => null,
            'created_at' => $now->copy()->subHours(6),
            'updated_at' => $now->copy()->subHours(6),
        ]);

        $ticket5Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0005',
            'asset_id' => $assetHpId,
            'reporter_id' => $mariaId,
            'assigned_to_id' => $techTwoId,
            'title' => 'Docking station not detecting Ethernet',
            'description' => 'When plugged in via USB-C, charging works but wired network shows disconnected.',
            'priority' => 'medium',
            'status' => 'closed',
            'resolved_at' => $now->copy()->subDays(12),
            'created_at' => $now->copy()->subDays(14),
            'updated_at' => $now->copy()->subDays(11),
        ]);

        $ticket6Id = DB::table('tickets')->insertGetId([
            'ticket_code' => 'ITD-0006',
            'asset_id' => $assetMouseId,
            'reporter_id' => $johnId,
            'assigned_to_id' => $techId,
            'title' => 'Scroll wheel skips lines',
            'description' => 'Free-spin mode feels stuck and jumps up when scrolling down PDFs.',
            'priority' => 'low',
            'status' => 'open',
            'resolved_at' => null,
            'created_at' => $now->copy()->subHours(2),
            'updated_at' => $now->copy()->subHours(2),
        ]);

        // 5. Ticket Comments (public vs internal technician notes)
        DB::table('ticket_comments')->insert([
            [
                'ticket_id' => $ticket1Id,
                'user_id' => $techId,
                'body' => 'Updated the Intel AX211 Wi-Fi driver to the latest version and disabled power saving mode. Please monitor for 24 hours.',
                'is_internal' => false,
                'created_at' => $now->copy()->subDays(29),
                'updated_at' => $now->copy()->subDays(29),
            ],
            [
                'ticket_id' => $ticket1Id,
                'user_id' => $johnId,
                'body' => 'No drops at all today during three video calls. Thanks!',
                'is_internal' => false,
                'created_at' => $now->copy()->subDays(28),
                'updated_at' => $now->copy()->subDays(28),
            ],
            [
                'ticket_id' => $ticket2Id,
                'user_id' => $techId,
                'body' => 'We picked up the laptop for thermal inspection. We will provide a spare device if the repair takes longer than today.',
                'is_internal' => false,
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subDay(),
            ],
            [
                'ticket_id' => $ticket2Id,
                'user_id' => $techId,
                'body' => 'INTERNAL: Dust buildup on heatsink and dry thermal paste. Replacing paste now. Warranty expires in 4 months — flag for Dell replacement if temps stay above 85C.',
                'is_internal' => true,
                'created_at' => $now->copy()->subHours(6),
                'updated_at' => $now->copy()->subHours(6),
            ],
            [
                'ticket_id' => $ticket2Id,
                'user_id' => $adminId,
                'body' => 'INTERNAL: Keep PC-LEN-006 ready as a loaner for Finance just in case.',
                'is_internal' => true,
                'created_at' => $now->copy()->subHours(4),
                'updated_at' => $now->copy()->subHours(4),
            ],
            [
                'ticket_id' => $ticket3Id,
                'user_id' => $techTwoId,
                'body' => 'INTERNAL: Test with a new HDMI cable before opening an RMA with LG.',
                'is_internal' => true,
                'created_at' => $now->copy()->subHours(12),
                'updated_at' => $now->copy()->subHours(12),
            ],
            [
                'ticket_id' => $ticket5Id,
                'user_id' => $techTwoId,
                'body' => 'Flashed the dock firmware and rebooted the laptop. Wired network is back online.',
                'is_internal' => false,
                'created_at' => $now->copy()->subDays(12),
                'updated_at' => $now->copy()->subDays(12),
            ],
        ]);
    }
}