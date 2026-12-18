<?php

namespace App\\Console\\Commands;

use App\\Models\\Doctor;
use Illuminate\\Console\\Command;
use Illuminate\\Support\\Str;

class GenerateReceptionistToken extends Command
{
    protected $signature = 'receptionist:token {doctor_id : Doctor user ID} {--name=n8n receptionist} {--days=365 : Token validity in days; use 0 for no expiry}';

    protected $description = 'Generate a tenant-scoped API token for the n8n AI receptionist integration.';

    public function handle(): int
    {
        $doctor = Doctor::query()->find($this->argument('doctor_id'));

        if (! $doctor) {
            $this->error('Doctor not found.');

            return self::FAILURE;
        }

        $plainToken = Str::random(80);
        $days = (int) $this->option('days');

        $doctor->integrationTokens()->create([
            'name' => (string) $this->option('name'),
            'token_hash' => hash('sha256', $plainToken),
            'abilities' => ['*'],
            'expires_at' => $days > 0 ? now()->addDays($days) : null,
        ]);

        $this->newLine();
        $this->info('Copy this token now. It will not be displayed again:');
        $this->line($plainToken);
        $this->warn('Store it as a credential in n8n. Never commit it or paste it into workflow prompts.');

        return self::SUCCESS;
    }
}
