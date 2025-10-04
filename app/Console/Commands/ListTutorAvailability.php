<?php

namespace App\Console\Commands;

use App\Models\TutorAvailability;
use App\Models\Tutor;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ListTutorAvailability extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tutor:list-availability 
                            {--tutor_id= : Filter by specific tutor ID}
                            {--date= : Filter by specific date (YYYY-MM-DD)}
                            {--subject_id= : Filter by specific subject ID}
                            {--status= : Filter by status (0 or 1)}
                            {--upcoming : Show only upcoming availabilities}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List tutor availability';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $query = TutorAvailability::with(['tutor.student.user', 'subject']);

        // Apply filters
        if ($this->option('tutor_id')) {
            $query->where('tutor_id', $this->option('tutor_id'));
        }

        if ($this->option('date')) {
            $query->where('date', $this->option('date'));
        }

        if ($this->option('subject_id')) {
            $query->where('subject_id', $this->option('subject_id'));
        }

        if ($this->option('status') !== null) {
            $query->where('status', $this->option('status'));
        }

        if ($this->option('upcoming')) {
            $today = Carbon::today()->format('Y-m-d');
            $query->where('date', '>=', $today);
        }

        $availabilities = $query->orderBy('date')->orderBy('start_time')->get();

        if ($availabilities->isEmpty()) {
            $this->info("No tutor availability found matching the criteria.");
            return 0;
        }

        $this->info("Tutor Availability List:");
        $this->line("");

        $headers = ['ID', 'Tutor', 'Subject', 'Date', 'Start Time', 'End Time', 'Status'];
        $rows = [];

        foreach ($availabilities as $availability) {
            $tutorName = $availability->tutor->student->user->first_name . ' ' . $availability->tutor->student->user->last_name;
            $rows[] = [
                $availability->id,
                $tutorName,
                $availability->subject->name,
                $availability->date,
                $availability->start_time,
                $availability->end_time,
                $availability->status ? 'Booked' : 'Available'
            ];
        }

        $this->table($headers, $rows);

        return 0;
    }
}
