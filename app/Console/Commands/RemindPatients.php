<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Interfaces\PatientRepositoryInterface;

class RemindPatients extends Command
{
    protected $signature = 'remind:patients';
    protected $description = 'Send reminder to patients without discharge date';

    protected $patientRepo;

    public function __construct(PatientRepositoryInterface $patientRepo)
    {
        parent::__construct();
        $this->patientRepo = $patientRepo;
    }

    public function handle()
    {
        $patients = $this->patientRepo->getPatientsWithoutDischarge();

        foreach ($patients as $patient) {
            Log::info("⏰ Reminder sent to: {$patient->name}");
        }

        $this->info("✅ Reminders sent to " . $patients->count() . " patient(s).\n");
    }
}
