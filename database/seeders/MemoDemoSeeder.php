<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Memo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MemoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password'); 

        $superAdmin = User::updateOrCreate(
            ['email' => 'viewer@example.com'],
            [
                'name' => 'Global View (Super Admin))',
                'department' => 'HQ',
                'password' => $password,
                'role' => 'super_admin',
                'is_approved' => true,
            ]
        );

        $itsAdmin = User::updateOrCreate(
            ['email' => 'adminITD@example.com'],
            [
                'name' => 'ITD Admin',
                'department' => 'ITD',
                'password' => $password,
                'role' => 'admin',
                'is_approved' => true,
            ]
        );

        $itdUser = User::updateOrCreate(
            ['email' => 'ahmad@example.com'],
            [
                'name' => 'Ahmad',
                'department' => 'ITD',
                'password' => $password,
                'role' => 'user',
                'is_approved' => true,
            ]
        );

        $hqUser = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'HQ User',
                'department' => 'HQ',
                'password' => $password,
                'role' => 'user',  
                'is_approved' => true,
            ]
        );

        User::factory(10)->create();

        $now = now();
        $year = (int) $now->year;
        $month = (int) $now->month;  
        $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);
        $nextRunning = ((int) Memo::where('year', $year)->max('running_number')) + 1;

        $samples = [
            [
                'user_id'          => $itdUser->id,
                'department'       => 'ITD',
                'target'           => 'All ITD Staff',
                'requester'        => $itdUser->name,
                'title'            => 'Schedule Server & Network Maintenance',
                'body'             => '<p>Please be informed that we will be conducting server and network maintenance on Friday from <strong> 9:00pm to 11:00pm</strong>.</p>',
                'status'           => 'approved',
                'approved_by'      => $itsAdmin->id,
                'approved_at'      => now()->subHours(2),
                'rejection_reason' => null,
            ],
            [
                'user_id'          => $hqUser->id,
                'department'       => 'ITD',
                'target'           => 'Application Service Unit',
                'requester'        => $itdUser->name,
                'title'            => 'Request for Additional UAT Staging Credentials',
                'body'             => '<p>Requesting additional UAT staging credentials for the new internal memo generator module.</p>',
                'status'           => 'pending',
                'approved_by'      => null,
                'approved_at'      => null,
                'rejection_reason' => null,
            ],
            [
                'user_id'         => $hqUser->id,
                'department'       => 'HQ',
                'target'           => 'All Regional Offices',
                'requester'        => $hqUser->name,
                'title'            => 'Year-End Asset Audit Submission',
                'body'             => '<p>Kindly submit your updated hardware inventory checklist before month-end.</p>',
                'status'           => 'rejected',
                'approved_by'      => $itsAdmin->id,
                'approved_at'      => now()->subDay(),
                'rejection_reason' => 'Please attach the updated Finance asset form template before resubmitting.',
            ]
        ];

        foreach ($samples as $item) {
         $padded = str_pad($nextRunning, 3, '0', STR_PAD_LEFT); 
         $memoNumber = "Bernas/{$item['department']}/A/{$monthFormatted}/{$year}/{$padded}"; 
         
         Memo::create([
            'user_id'          => $item['user_id'],
            'memo_number'      => $memoNumber,
            'running_number'   => $nextRunning,
            'month'            => $month,
            'year'             => $year,
            'department'       => $item['department'],
            'target'           => $item['target'],
            'requester'        => $item['requester'],
            'title'            => $item['title'],
            'body'             => $item['body'],
            'status'           => $item['status'],
            'approved_by'      => $item['approved_by'],
            'approved_at'      => $item['approved_at'],
            'rejection_reason' => $item['rejection_reason'],
         ]);

            $nextRunning++;
        }
    }
}
