<?php

use App\Mcp\McpContext;
use App\Mcp\Server;
use App\Models\Branch;
use App\Models\Doctor;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->doctor = Doctor::factory()->create();
    $this->branch = Branch::factory()->create(['doctor_id' => $this->doctor->id]);
    $this->context = McpContext::forDoctor($this->doctor, $this->branch->id);
    app()->instance(McpContext::class, $this->context);
    $this->server = app(Server::class);
});

it('handles mcp initialize method correctly', function () {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2024-11-05',
        ],
    ]);

    $response = $this->server->handleLine($payload, $this->context);

    expect($response)->toBeArray()
        ->and($response['jsonrpc'])->toBe('2.0')
        ->and($response['id'])->toBe(1)
        ->and($response['result']['protocolVersion'])->toBe(Server::PROTOCOL_VERSION)
        ->and($response['result']['serverInfo']['name'])->toBe(Server::SERVER_NAME);
});

it('handles notifications/initialized without sending response', function () {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'method' => 'notifications/initialized',
    ]);

    $response = $this->server->handleLine($payload, $this->context);

    expect($response)->toBeNull();
});

it('handles ping request', function () {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'id' => 42,
        'method' => 'ping',
    ]);

    $response = $this->server->handleLine($payload, $this->context);

    expect($response)->toBeArray()
        ->and($response['id'])->toBe(42)
        ->and($response['result'])->toEqual((object) []);
});

it('lists all registered tools in tools/list', function () {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'id' => 2,
        'method' => 'tools/list',
    ]);

    $response = $this->server->handleLine($payload, $this->context);

    expect($response)->toBeArray()
        ->and($response['id'])->toBe(2)
        ->and($response['result']['tools'])->toBeArray();

    $toolNames = collect($response['result']['tools'])->pluck('name')->all();

    expect($toolNames)->toContain(
        'list_my_branches',
        'switch_branch',
        'search_patients',
        'get_patient_details',
        'get_patient_ai_summary',
        'get_daily_schedule',
        'get_available_slots',
        'get_financial_summary'
    );
});

it('returns error for invalid json payload', function () {
    $response = $this->server->handleLine('INVALID_NON_JSON', $this->context);

    expect($response)->toBeArray()
        ->and($response['error']['code'])->toBe(-32700);
});

it('returns error for unknown method', function () {
    $payload = json_encode([
        'jsonrpc' => '2.0',
        'id' => 99,
        'method' => 'unknown_method_xyz',
    ]);

    $response = $this->server->handleLine($payload, $this->context);

    expect($response)->toBeArray()
        ->and($response['id'])->toBe(99)
        ->and($response['error']['code'])->toBe(-32603);
});
