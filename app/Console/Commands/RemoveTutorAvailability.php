<?php

namespace App\Console\Commands;

use App\Models\TutorAvailability;
use Illuminate\Console\Command;

class RemoveTutorAvailability extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tutor:remove-availability {availability_id : The ID of the availability to remove}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove a tutor availability';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $availabilityId = $this->argument('availability_id');

        $availability = TutorAvailability::with(['tutor.student.user', 'subject'])->find($availabilityId);

        if (!$availability) {
            $this->error("Availability with ID {$availabilityId} not found.");
            return 1;
        }

        // Show confirmation
        $this->info("Found availability:");
        $this->line("Tutor: {$availability->tutor->student->user->first_name} {$availability->tutor->student->user->last_name}");
        $this->line("Subject: {$availability->subject->name}");
        $this->line("Date: {$availability->date}");
        $this->line("Time: {$availability->start_time} - {$availability->end_time}");
        $this->line("Status: " . ($availability->status ? 'Booked' : 'Available'));

        if ($this->confirm('Do you want to delete this availability?')) {
            try {
                $availability->delete();
                $this->info("✅ Availability removed successfully!");
                return 0;
            } catch (\Exception $e) {
                $this->error("Failed to remove availability: {$e->getMessage()}");
                return 1;
            }
        } else {
            $this->info("Operation cancelled.");
            return 0;
        }
    }
}
