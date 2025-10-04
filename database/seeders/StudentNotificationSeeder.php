<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentNotification;
use App\Models\Student;
use App\Models\User;

class StudentNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a sample student (assuming there's at least one student in the database)
        $student = Student::first();
        
        if ($student) {
            // Create some sample notifications
            $notifications = [
                [
                    'student_id' => $student->id,
                    'type' => 'session',
                    'message' => 'A new Mathematics tutoring session is now available for booking with Sarah Johnson.',
                    'is_read' => false,
                ],
                [
                    'student_id' => $student->id,
                    'type' => 'reminder',
                    'message' => 'You have a tutoring session scheduled for tomorrow at 2:00 PM with Mike Chen.',
                    'is_read' => false,
                ],
                [
                    'student_id' => $student->id,
                    'type' => 'success',
                    'message' => 'Your Functions & Graphs tutoring session has been completed successfully.',
                    'is_read' => true,
                ],
                [
                    'student_id' => $student->id,
                    'type' => 'system',
                    'message' => 'PALS system will be updated tonight at 2:00 AM. Expect brief downtime.',
                    'is_read' => false,
                ],
                [
                    'student_id' => $student->id,
                    'type' => 'session',
                    'message' => 'Your Chemistry session with Dr. Smith has been rescheduled to Friday at 3:00 PM.',
                    'is_read' => true,
                ],
            ];

            foreach ($notifications as $notification) {
                StudentNotification::create($notification);
            }
        }
    }
}
