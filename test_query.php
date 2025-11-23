<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Simulate the query from AdministrativeOfficerController
$userId = 5; // moiuser1 ID (you can check this)

$requests = App\Models\DocumentRequest::whereHas('workflowSteps', function ($query) use ($userId) {
        $query->where('step_name', 'administrative_officer')
            ->where('assigned_to_position', 'administrative_officer')
            ->where(function ($q) use ($userId) {
                $q->where(function ($subQ) {
                    // Unclaimed requests
                    $subQ->where('status', 'pending')
                         ->whereNull('assigned_to_user_id');
                })->orWhere(function ($subQ) use ($userId) {
                    // Requests claimed by current user
                    $subQ->where('status', 'in_progress')
                         ->where('assigned_to_user_id', $userId);
                });
            });
    })
    ->with(['user', 'template', 'workflowSteps'])
    ->orderBy('created_at', 'desc')
    ->get();

echo "Found " . $requests->count() . " requests\n";

foreach ($requests as $req) {
    echo "  - " . $req->process_code . "\n";
}

// Also test without position filter
$requests2 = App\Models\DocumentRequest::whereHas('workflowSteps', function ($query) use ($userId) {
        $query->where('step_name', 'administrative_officer')
            ->where(function ($q) use ($userId) {
                $q->where(function ($subQ) {
                    $subQ->where('status', 'pending')
                         ->whereNull('assigned_to_user_id');
                })->orWhere(function ($subQ) use ($userId) {
                    $subQ->where('status', 'in_progress')
                         ->where('assigned_to_user_id', $userId);
                });
            });
    })
    ->get();

echo "\nWithout position filter: " . $requests2->count() . " requests\n";

