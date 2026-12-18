<?php

namespace App\Console\Commands;

use App\Mcp\McpContext;
use App\Mcp\Server;
use App\Models\Doctor;
use Illuminate\Console\Command;

class McpServeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mcp:serve
                            {--doctor= : Doctor ID (LOCAL DEVELOPMENT ONLY - NOT FOR PRODUCTION)}
                            {--branch= : Preferred Branch ID (optional)}
                            {--token= : Doctor MCP API Token}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start the AIClinicAssistant MCP STDIO server for Claude Desktop';

    /**
     * Execute the console command.
     */
    public function handle(Server $server): int
    {
        // Suppress display_errors to stdout to prevent JSON-RPC stream corruption
        ini_set('display_errors', '0');
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

        $doctorId = $this->option('doctor');
        $branchId = $this->option('branch') ? (int) $this->option('branch') : null;
        $token = $this->option('token');

        $doctor = null;

        if ($token) {
            // Production/Secure Token Strategy
            $doctor = Doctor::where('api_token', $token)->first();
            if (! $doctor) {
                $this->logError('Invalid MCP authentication token provided.');

                return self::FAILURE;
            }
        } elseif ($doctorId) {
            $this->logError('================================================================');
            $this->logError('[SECURITY NOTICE] --doctor parameter is active.');
            $this->logError('This is strictly for LOCAL DEVELOPMENT & TESTING with Claude Desktop.');
            $this->logError('Do NOT expose this command flag in production multi-user environments.');
            $this->logError('================================================================');

            $doctor = Doctor::find((int) $doctorId);
            if (! $doctor) {
                $this->logError("[DEV NOTICE] Doctor ID [{$doctorId}] was not found in DB. Falling back to first available doctor.");
                $doctor = Doctor::first();
            }
        } else {
            // Local fallback: try first available doctor in database for zero-config local dev
            $doctor = Doctor::first();
            if ($doctor) {
                $this->logError("[DEV NOTICE] No --doctor or --token provided. Using first available doctor [ID: {$doctor->id}] for local development.");
            }
        }

        if (! $doctor) {
            $this->logError('Error: No valid Doctor found to establish MCP Context.');

            return self::FAILURE;
        }

        try {
            $context = McpContext::forDoctor($doctor, $branchId);
        } catch (\Throwable $e) {
            $this->logError('Failed to initialize MCP Context: '.$e->getMessage());

            return self::FAILURE;
        }

        // Register McpContext in Laravel container
        app()->instance(McpContext::class, $context);

        // Run STDIO Server loop
        $server->listen($context);

        return self::SUCCESS;
    }

    /**
     * Output message exclusively to STDERR so JSON-RPC on STDOUT is not corrupted.
     */
    protected function logError(string $message): void
    {
        file_put_contents('php://stderr', "[MCP Server] {$message}\n");
    }
}
