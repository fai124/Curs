<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Http;

// Delete test users
User::where('email', 'like', '%test_api%')->delete();

echo "=== Testing Registration ===\n\n";

$response = Http::post('http://127.0.0.1:8000/api/registration', [
    'name' => 'Test Manager',
    'email' => 'manager_test_api@test.com',
    'password' => 'password123',
    'phone' => '+79001234567',
    'position' => 'Менеджер',
    'role' => 'worker',
]);

echo 'HTTP: '.$response->status()."\n";
echo 'Response: '.$response->body()."\n\n";

if ($response->successful()) {
    $data = $response->json();
    $token = $data['data']['token'];
    echo "=== Testing Authorization ===\n\n";

    $response = Http::post('http://127.0.0.1:8000/api/authorization', [
        'email' => 'manager_test_api@test.com',
        'password' => 'password123',
    ]);

    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Protected Route (me) without token ===\n\n";

    $response = Http::get('http://127.0.0.1:8000/api/me');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Protected Route (me) with token ===\n\n";

    $response = Http::withToken($token)->get('http://127.0.0.1:8000/api/me');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing ConstructionObjects (without token) ===\n\n";

    $response = Http::get('http://127.0.0.1:8000/api/construction-objects');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing ConstructionObjects (with token) ===\n\n";

    $response = Http::withToken($token)->get('http://127.0.0.1:8000/api/construction-objects');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Create ConstructionObject ===\n\n";

    $response = Http::withToken($token)->post('http://127.0.0.1:8000/api/construction-objects', [
        'name' => 'Жилой комплекс "Солнечный"',
        'code' => 'JS-002',
        'address' => 'г. Москва, ул. Строителей, д. 10',
        'description' => 'Строительство жилого комплекса',
        'customer_name' => 'ООО "Застройщик"',
        'contract_number' => 'Д-2026/001',
        'status' => 'planned',
        'budget' => 150000000.00,
    ]);

    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Invalid Registration (role=admin) ===\n\n";

    $response = Http::post('http://127.0.0.1:8000/api/registration', [
        'name' => 'Hacker',
        'email' => 'hacker_test_api@test.com',
        'password' => 'password123',
        'role' => 'admin',
    ]);

    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Show ConstructionObject ===\n\n";

    $response = Http::withToken($token)->get('http://127.0.0.1:8000/api/construction-objects/1');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Update ConstructionObject ===\n\n";

    $response = Http::withToken($token)->put('http://127.0.0.1:8000/api/construction-objects/1', [
        'name' => 'Жилой комплекс "Солнечный" (обновлён)',
        'status' => 'in_progress',
    ]);

    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Delete ConstructionObject ===\n\n";

    $response = Http::withToken($token)->delete('http://127.0.0.1:8000/api/construction-objects/1');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.($response->successful() ? 'Deleted' : $response->body())."\n\n";

    echo "=== Testing Logout ===\n\n";

    $response = Http::withToken($token)->post('http://127.0.0.1:8000/api/logout');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";

    echo "=== Testing Protected Route after logout ===\n\n";

    $response = Http::withToken($token)->get('http://127.0.0.1:8000/api/me');
    echo 'HTTP: '.$response->status()."\n";
    echo 'Response: '.$response->body()."\n\n";
}
