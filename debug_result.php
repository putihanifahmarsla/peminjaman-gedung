<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Building;
use App\Services\CspService;
use Carbon\Carbon;

Carbon::setTestNow(Carbon::parse('2026-07-01'));

$service = app(CspService::class);
$gedungN = Building::factory()->create([
    'status' => 'active',
    'building_name' => 'Gedung N',
    'capacity' => 100,
    'room_type' => 'aula',
]);
$other = Building::factory()->create([
    'status' => 'active',
    'building_name' => 'Gedung A',
    'capacity' => 200,
    'room_type' => 'aula',
]);

$request = [
    'borrowing_type' => 'Dosen',
    'event_type' => 'Rapat Organisasi',
    'participant_count' => 30,
    'start_date' => '2026-07-10',
    'end_date' => '2026-07-10',
    'start_time' => '08:00',
    'end_time' => '10:00',
];

$recommendations = $service->getRecommendations($request);
$rows = [];
foreach ($recommendations as $building) {
    if ($building->id == $gedungN->id || $building->id == $other->id) {
        $rows[] = $building->id . '|' . $building->building_name . '|score=' . ($building->priority_score ?? 'null') . '|gap=' . ($building->capacity_gap ?? 'null');
    }
}
file_put_contents('debug_result.txt', implode(PHP_EOL, $rows) . PHP_EOL . 'active=' . Building::where('status', 'active')->count() . PHP_EOL);
