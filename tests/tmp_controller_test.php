<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\Meeting;
use App\Http\Controllers\MeetingActionController;
use App\Http\Controllers\MeetingMinuteController;
use App\Http\Controllers\MeetingController;

echo "Iniciando testes de controllers...\n";

// Garantir organization
$org = Organization::first();
if (!$org) {
    $org = new Organization();
    $org->name = 'Test Org';
    $org->save();
    echo "Organization criada (id={$org->id})\n";
} else {
    echo "Organization existente (id={$org->id})\n";
}

// Garantir meeting
$m = Meeting::first();
if (!$m) {
    $m = new Meeting();
    $m->id_organization = $org->id;
    $m->title = 'Test Meeting';
    $m->description = 'desc';
    $m->meeting_date = date('Y-m-d');
    $m->location = 'loc';
    $m->status = 'scheduled';
    $m->id_created_by = 1;
    $m->save();
    echo "Meeting criada (id={$m->id})\n";
} else {
    echo "Meeting existente (id={$m->id})\n";
}

$enc = Crypt::encrypt($m->id);

// Testar MeetingActionController::createSubmit
$request = Request::create('/meeting/'.$enc.'/actions/create', 'POST', [
    'title' => 'Ação Teste',
    'description' => 'Descrição teste',
    'due_date' => date('Y-m-d', strtotime('+3 days')),
    'status' => 'pending',
]);
$controller = new MeetingActionController();
try {
    $controller->createSubmit($request, $enc);
    echo "MeetingActionController::createSubmit OK\n";
} catch (\Throwable $e) {
    echo "MeetingActionController erro: " . $e->getMessage() . "\n";
}

// Testar MeetingMinuteController::createSubmit
$request2 = Request::create('/meeting/'.$enc.'/minutes/create', 'POST', [
    'content' => 'Ata Teste',
]);
$controller2 = new MeetingMinuteController();
try {
    $controller2->createSubmit($request2, $enc);
    echo "MeetingMinuteController::createSubmit OK\n";
} catch (\Throwable $e) {
    echo "MeetingMinuteController erro: " . $e->getMessage() . "\n";
}

// Testar MeetingController::createSubmit
$request3 = Request::create('/meeting/create', 'POST', [
    'id_organization' => $org->id,
    'title' => 'Meeting via Controller',
    'description' => 'd',
    'meeting_date' => date('Y-m-d', strtotime('+7 days')),
    'location' => 'Local',
    'status' => 'scheduled',
]);
$controller3 = new MeetingController();
try {
    $controller3->createSubmit($request3);
    echo "MeetingController::createSubmit OK\n";
} catch (\Throwable $e) {
    echo "MeetingController erro: " . $e->getMessage() . "\n";
}

echo "Testes finalizados.\n";
