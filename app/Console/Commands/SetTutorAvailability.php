<?php

namespace App\Console\Commands;

use App\Models\TutorAvailability;
use App\Models\Tutor;
use App\Models\Subject;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SetTutorAvailability extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tutor:set-availability 
                            {tutor_id : The ID of the tutor}
                            {subject_id : The ID of the subject}
                            {date : The date (YYYY-MM-DD)}
                            {start_time : Start time (HH:MM)}
                            {end_time : End time (HH:MM)}
                            {--status=0 : Status (0=available, 1=booked)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set tutor availability for a specific date and time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tutorId = $this->argument('tutor_id');
        $subjectId = $this->argument('subject_id');
        $date = $this->argument('date');
        $startTime = $this->argument('start_time');
        $endTime = $this->argument('end_time');
        $status = $this->option('status');

        // Validate tutor exists
        $tutor = Tutor::find($tutorId);
        if (!$tutor) {
            $this->error("Tutor with ID {$tutorId} not found.");
            return 1;
        }

        // Validate subject exists
        $subject = Subject::find($subjectId);
        if (!$subject) {
            $this->error("Subject with ID {$subjectId} not found.");
            return 1;
        }

        // Validate date format
        try {
            $dateObj = Carbon::createFromFormat('Y-m-d', $date);
        } catch (\Exception $e) {
            $this->error("Invalid date format. Use YYYY-MM-DD format.");
            return 1;
        }

        // Validate time format
        try {
            $startTimeObj = Carbon::createFromFormat('H:i', $startTime);
            $endTimeObj = Carbon::createFromFormat('H:i', $endTime);
        } catch (\Exception $e) {
            $this->error("Invalid time format. Use HH:MM format (24-hour).");
            return 1;
        }

        // Validate end time is after start time
        if ($endTimeObj->lte($startTimeObj)) {
            $this->error("End time must be after start time.");
            return 1;
        }

        // Check for conflicts
        $conflict = TutorAvailability::where('tutor_id', $tutorId)
            ->where('date', $date)
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                      ->orWhereBetween('end_time', [$startTime, $endTime])
                      ->orWhere(function ($q) use ($startTime, $endTime) {
                          $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                      });
            })
            ->first();

        if ($conflict) {
            $this->error("Time conflict detected. Tutor already has availability during this time period.");
            return 1;
        }

        try {
            // Create the availability
            $availability = TutorAvailability::create([
                'tutor_id' => $tutorId,
                'subject_id' => $subjectId,
                'date' => $date,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => $status
            ]);

            $this->info("✅ Tutor availability set successfully!");
            $this->line("Tutor: {$tutor->student->user->first_name} {$tutor->student->user->last_name}");
            $this->line("Subject: {$subject->name}");
            $this->line("Date: {$date}");
            $this->line("Time: {$startTime} - {$endTime}");
            $this->line("Status: " . ($status ? 'Booked' : 'Available'));
            $this->line("Availability ID: {$availability->id}");

            return 0;

        } catch (\Exception $e) {
            $this->error("Failed to set tutor availability: {$e->getMessage()}");
            return 1;
        }
    }
}
