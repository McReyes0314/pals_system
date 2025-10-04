<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TutorNotification;
use App\Models\Tutor;
use App\Models\Student;
use App\Models\User;

class TutorNotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get a sample tutor (assuming there's at least one tutor in the database)
        $tutor = Tutor::first();
        
        if ($tutor) {
            // Create some sample notifications
            $notifications = [
                [
                    'tutor_id' => $tutor->id,
                    'type' => 'booking',
                    'message' => 'New session booking request from John Smith for Mathematics tomorrow at 2:00 PM.',
                    'is_read' => false,
                ],
                [
                    'tutor_id' => $tutor->id,
                    'type' => 'reminder',
                    'message' => 'You have a tutoring session scheduled for today at 3:00 PM with Sarah Johnson.',
                    'is_read' => false,
                ],
                [
                    'tutor_id' => $tutor->id,
                    'type' => 'success',
                    'message' => 'Your Chemistry assessment has been completed successfully. You can now schedule sessions.',
                    'is_read' => true,
                ],
                [
                    'tutor_id' => $tutor->id,
                    'type' => 'cancellation',
                    'message' => 'Session with Mike Chen for Friday at 10:00 AM has been cancelled.',
                    'is_read' => true,
                ],
                [
                    'tutor_id' => $tutor->id,
                    'type' => 'system',
                    'message' => 'PALS system will be updated tonight at 2:00 AM. Expect brief downtime.',
                    'is_read' => false,
                ],
            ];

            foreach ($notifications as $notification) {
                TutorNotification::create($notification);
            }
        }
    }
}
