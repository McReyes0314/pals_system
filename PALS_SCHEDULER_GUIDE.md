# PALS Scheduler System

The PALS (Peer-Assisted Learning System) scheduler allows tutors to set their availability for tutoring sessions. This system integrates with the existing web interface and provides console commands for management.

## Features

### Web Interface
- **Tutor Scheduler Page**: `/tutor/scheduler` - Interactive calendar interface for setting availability
- **Form Submission**: Tutors can select dates, time slots, and subjects
- **Real-time Validation**: Prevents conflicts and validates time ranges (8:00 AM - 6:00 PM)

### Console Commands
- **Set Availability**: Create new tutor availability slots
- **List Availability**: View and filter tutor availability
- **Remove Availability**: Delete specific availability slots
- **Test Functionality**: Verify system components are working

## Database Structure

The scheduler uses the existing `tutor_availabilities` table:

```sql
CREATE TABLE tutor_availabilities (
    id BIGINT PRIMARY KEY,
    tutor_id BIGINT (foreign key to tutors table),
    subject_id BIGINT (foreign key to subjects table),
    date DATE,
    start_time TIME,
    end_time TIME,
    status TINYINT DEFAULT 0 (0=available, 1=booked),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## Console Commands

### 1. Set Tutor Availability
```bash
php artisan tutor:set-availability <tutor_id> <subject_id> <date> <start_time> <end_time> [--status=0]
```

**Parameters:**
- `tutor_id`: ID of the tutor (from tutors table)
- `subject_id`: ID of the subject (from subjects table)
- `date`: Date in YYYY-MM-DD format
- `start_time`: Start time in HH:MM format (24-hour)
- `end_time`: End time in HH:MM format (24-hour)
- `--status`: Optional status (0=available, 1=booked, default=0)

**Example:**
```bash
php artisan tutor:set-availability 1 5 2025-09-25 09:00 11:00
```

### 2. List Tutor Availability
```bash
php artisan tutor:list-availability [options]
```

**Options:**
- `--tutor_id=ID`: Filter by specific tutor
- `--date=YYYY-MM-DD`: Filter by specific date
- `--subject_id=ID`: Filter by specific subject
- `--status=0|1`: Filter by status
- `--upcoming`: Show only upcoming availabilities

**Examples:**
```bash
# List all availabilities
php artisan tutor:list-availability

# List availabilities for tutor ID 1
php artisan tutor:list-availability --tutor_id=1

# List upcoming availabilities
php artisan tutor:list-availability --upcoming

# List availabilities for specific date
php artisan tutor:list-availability --date=2025-09-25
```

### 3. Remove Tutor Availability
```bash
php artisan tutor:remove-availability <availability_id>
```

**Example:**
```bash
php artisan tutor:remove-availability 15
```

### 4. Test Scheduler
```bash
php artisan scheduler:test
```

This command tests all scheduler components and shows system status.

## Web Interface Usage

### For Tutors
1. Navigate to `/tutor/scheduler`
2. Select a date from the calendar
3. Choose start and end times
4. Select a subject (only subjects you've passed in assessments)
5. Click "Set Schedule"

### Validation Rules
- Time slots must be between 8:00 AM and 6:00 PM
- End time must be after start time
- No overlapping time slots for the same tutor on the same date
- Only subjects the tutor has passed in assessments are available

## Integration with Existing System

### Tutor Controller Methods
- `scheduler()`: Shows the scheduler page
- `submitSchedule()`: Handles form submission from web interface
- `getTutorAvailabilities()`: Returns JSON data for calendar display

### Routes
```php
Route::get('tutor/scheduler', [TutorController::class, 'scheduler']);
Route::post('tutor/scheduler/submit-schedule', [TutorController::class, 'submitSchedule']);
Route::get('tutor/scheduler/availabilities', [TutorController::class, 'getTutorAvailabilities']);
```

## Troubleshooting

### Common Issues

1. **"Tutor not found" error**
   - Verify the tutor_id exists in the tutors table
   - Check that the user has a corresponding student record

2. **"Subject not found" error**
   - Verify the subject_id exists in the subjects table
   - Ensure the tutor has passed the subject assessment

3. **Time conflict errors**
   - Check for overlapping time slots
   - Verify the time range doesn't conflict with existing availability

4. **Permission errors**
   - Ensure the user is authenticated as a tutor
   - Verify the tutor has passed the required subject assessments

### Testing the System
```bash
# Run the test command
php artisan scheduler:test

# Check if commands are registered
php artisan list | grep tutor

# Verify database connectivity
php artisan tinker
>>> App\Models\TutorAvailability::count()
```

## Future Enhancements

Potential improvements for the scheduler system:
1. **Automated Reminders**: Email notifications before sessions
2. **Bulk Operations**: Set availability for multiple days
3. **Recurring Availability**: Weekly/monthly patterns
4. **Session Management**: Link availability to actual tutoring sessions
5. **Analytics**: Track usage and popular time slots

## Files Created/Modified

### New Files
- `app/Console/Commands/SetTutorAvailability.php`
- `app/Console/Commands/ListTutorAvailability.php`
- `app/Console/Commands/RemoveTutorAvailability.php`
- `app/Console/Commands/TestScheduler.php`
- `app/Console/Kernel.php`

### Existing Files (Already Working)
- `app/Http/Controllers/TutorController.php` (submitSchedule method)
- `resources/views/tutor/scheduler.blade.php` (web interface)
- `database/migrations/2025_09_09_151818_create_tutor_availabilities.php`
- `routes/web.php` (scheduler routes)

The scheduler system is now fully functional and integrated with your existing PALS system!
