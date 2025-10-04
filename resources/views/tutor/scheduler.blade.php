<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PALS Tutor Scheduler</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <style>
      /* Ensure toggle button is hidden on large screens */
      @media (min-width: 992px) {
        .topbar .btn.d-lg-none {
          display: none !important;
        }
      }
    </style>
  </head>
  <body>
    <div class="dashboard-wrapper d-flex">
      @include('tutor.partials.sidebar')
      <!-- Main content -->
      <main class="main flex-grow-1">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
              <i class="bi bi-list"></i>
            </button>
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('tutor.partials.notification-dropdown')
            @include('partials.profileTutor-dropdown')
          </div>
        </div>

        <div class="scheduler-container">
          <div class="page-header">
            <h4>Scheduler</h4>
          </div>
            <div class="row g-3">
              <div class="col-lg-6">
                <div class="card h-100">
                  <div class="card-body">
                    <h6 class="mb-1 d-flex align-items-center gap-2">
                      <i class="bi bi-calendar-week"></i>
                      Availability Calendar
                    </h6>
                    <div class="text-muted small mb-3">Select dates and set your available time slots for peer learning sessions</div>
  
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <button class="btn btn-outline-secondary btn-sm" id="prevMonth" type="button"><i class="bi bi-chevron-left"></i></button>
                      <div class="fw-semibold" id="monthLabel">July 2025</div>
                      <button class="btn btn-outline-secondary btn-sm" id="nextMonth" type="button"><i class="bi bi-chevron-right"></i></button>
                    </div>
  
                    <div class="table-responsive">
                      <table class="table table-borderless align-middle mb-2" style="table-layout: fixed;">
                        <thead class="text-muted small">
                          <tr>
                            <th class="text-center">Su</th>
                            <th class="text-center">Mo</th>
                            <th class="text-center">Tu</th>
                            <th class="text-center">We</th>
                            <th class="text-center">Th</th>
                            <th class="text-center">Fr</th>
                            <th class="text-center">Sa</th>
                          </tr>
                        </thead>
                        <tbody id="calendarBody"></tbody>
                      </table>
                    </div>
  
                    <div class="d-flex align-items-center gap-3 small">
                      <div class="d-flex align-items-center gap-1">
                        <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#198754"></span>
                        <span class="text-muted">Available</span>
                      </div>
                      <div class="d-flex align-items-center gap-1">
                        <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#dee2e6;border:1px solid #ced4da;"></span>
                        <span class="text-muted">Not Available</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
  
              <div class="col-lg-6">
                <div class="card h-100">
                  <div class="card-body">
                    <h6 class="mb-1 d-flex align-items-center gap-2">
                      <i class="bi bi-clock"></i>
                      Time Slots
                    </h6>
                    <div class="text-muted small mb-3" id="timeSlotsCaption">Set your availability for <span id="selectedDateLabel">(no date selected)</span></div>
  
                    <div class="row g-2 mb-3">
                      <div class="col-6">
                        <label for="startTimeSelect" class="form-label mb-1">Start time</label>
                        <select id="startTimeSelect" class="form-select"></select>
                      </div>
                      <div class="col-6">
                        <label for="endTimeSelect" class="form-label mb-1">End time</label>
                        <select id="endTimeSelect" class="form-select"></select>
                      </div>
                    </div>
  
                    <div class="border rounded-3 p-3">
                      <div class="text-muted small mb-1">Selected Time Slot</div>
                      <div id="selectedSlotsList" class="small">(none)</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
  
            <form id="scheduleForm" method="POST" action="{{ route('tutor.submit-schedule') }}" class="row g-3 mt-1">
              @csrf
              <input type="hidden" name="date" id="inputDate" />
              <input type="hidden" name="start_time" id="inputStart" />
              <input type="hidden" name="end_time" id="inputEnd" />
              <input type="hidden" name="subject_id" id="inputSubject" />

              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <h6 class="mb-1 d-flex align-items-center gap-2"><i class="bi bi-journal-bookmark"></i> Topics</h6>
                    <div class="text-muted small mb-3">Select 1 topic you want to teach for <span id="topicDateLabel">(no date selected)</span></div>
  
                    @if(!isset($hasPassedSubjects) || !$hasPassedSubjects)
                      <div class="alert alert-light border small mb-0">
                        No available topics yet. You can teach once you pass a subject in your expertise assessment.
                      </div>
                    @else
                      <select id="topicSelect" class="form-select" aria-label="Select topic">
                        <option value="" {{ empty($selectedSubjectId) ? 'selected' : '' }}>(Select topic)</option>
                        @foreach($subjectsByCategory as $category => $subjects)
                          <optgroup label="{{ $category }}">
                            @foreach($subjects as $subject)
                              <option value="{{ $subject->id }}" {{ isset($selectedSubjectId) && $selectedSubjectId == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                          </optgroup>
                        @endforeach
                      </select>
                    @endif
  
                    <div class="mt-3 small">
                      <span class="text-muted">Selected Topic:</span>
                      <span id="selectedTopicLabel" class="fw-semibold">{{ $selectedSubjectName ?? '(none)' }}</span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <div class="card">
                  <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap gap-4">
                      <div>
                        <div class="text-muted xsmall">Date</div>
                        <div id="summaryDate" class="fw-semibold">(none)</div>
                      </div>
                      <div>
                        <div class="text-muted xsmall">Time</div>
                        <div id="summaryTime" class="fw-semibold">(none)</div>
                      </div>
                      <div>
                        <div class="text-muted xsmall">Topic</div>
                        <div id="summaryTopic" class="fw-semibold">(none)</div>
                      </div>
                    </div>
                    <button id="submitScheduleBtn" type="submit" class="btn btn-dark" disabled>Set Schedule</button>
                  </div>
                </div>
              </div>
            </form>
          </div>

          @include('student.partials.footer')
        </div>
      </main>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
    <script>
      (() => {
        const calendarBody = document.getElementById('calendarBody');
        const monthLabel = document.getElementById('monthLabel');
        const selectedDateLabel = document.getElementById('selectedDateLabel');
        const topicDateLabel = document.getElementById('topicDateLabel');
        const prevBtn = document.getElementById('prevMonth');
        const nextBtn = document.getElementById('nextMonth');
        const startTimeSelect = document.getElementById('startTimeSelect');
        const endTimeSelect = document.getElementById('endTimeSelect');
        const selectedSlotsList = document.getElementById('selectedSlotsList');
        const selectedTopicLabel = document.getElementById('selectedTopicLabel');
        const formEl = document.getElementById('scheduleForm');
        const inputDateEl = document.getElementById('inputDate');
        const inputStartEl = document.getElementById('inputStart');
        const inputEndEl = document.getElementById('inputEnd');
        const inputSubjectEl = document.getElementById('inputSubject');
        const submitBtn = document.getElementById('submitScheduleBtn');

        let current = new Date();
        current.setDate(1);
        let selectedDate = null; // Date object
        const selectedTimeByDate = new Map(); // key: yyyy-mm-dd, value: {start: 'HH:MM', end: 'HH:MM'}
        let selectedTopic = null; // {id, name}
        const today = (() => { const d = new Date(); d.setHours(0,0,0,0); return d; })();

        function fmtDate(d) {
          return d ? d.toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: '2-digit', year: 'numeric' }) : '(no date selected)';
        }

        function keyFromDate(d) {
          const y = d.getFullYear();
          const m = String(d.getMonth() + 1).padStart(2, '0');
          const day = String(d.getDate()).padStart(2, '0');
          return `${y}-${m}-${day}`;
        }

        function renderCalendar() {
          const year = current.getFullYear();
          const month = current.getMonth();
          monthLabel.textContent = current.toLocaleDateString(undefined, { month: 'long', year: 'numeric' });

          const firstDay = new Date(year, month, 1).getDay();
          const daysInMonth = new Date(year, month + 1, 0).getDate();

          calendarBody.innerHTML = '';
          let day = 1;
          for (let row = 0; row < 6; row++) {
            const tr = document.createElement('tr');
            for (let col = 0; col < 7; col++) {
              const td = document.createElement('td');
              td.className = 'text-center p-1';
              if (row === 0 && col < firstDay) {
                td.innerHTML = '&nbsp;';
              } else if (day > daysInMonth) {
                td.innerHTML = '&nbsp;';
              } else {
                const btn = document.createElement('button');
                btn.type = 'button';
                const dateObj = new Date(year, month, day);
                const isPast = dateObj < today;
                btn.className = `btn w-100 ${isPast ? 'btn-outline-secondary opacity-50' : 'btn-light'}`;
                btn.textContent = String(day);
                btn.dataset.date = dateObj.toISOString();

                // Selected state
                if (selectedDate && dateObj.toDateString() === selectedDate.toDateString()) {
                  btn.classList.remove('btn-light');
                  btn.classList.add('btn-dark', 'text-white');
                }

                btn.addEventListener('click', () => {
                  if (isPast) return; // disable past date selection
                  selectedDate = dateObj;
                  selectedDateLabel.textContent = fmtDate(selectedDate);
                  topicDateLabel.textContent = fmtDate(selectedDate);
                  renderCalendar();
                  loadAvailableTimeSlots(selectedDate);
                  updateSelectedLabel();
                });

                td.appendChild(btn);
                day++;
              }
              tr.appendChild(td);
            }
            calendarBody.appendChild(tr);
            if (day > daysInMonth) break;
          }
        }

        function pad(n) { return String(n).padStart(2, '0'); }
        function nowHHMM() {
          const n = new Date();
          return `${pad(n.getHours())}:${pad(n.getMinutes())}`;
        }

        function compareHHMM(a, b) {
          if (!a || !b) return 0;
          const [ah, am] = a.split(':').map(Number);
          const [bh, bm] = b.split(':').map(Number);
          if (ah !== bh) return ah < bh ? -1 : 1;
          if (am !== bm) return am < bm ? -1 : 1;
          return 0;
        }

        function generateTimeOptions() {
          const labels = [];
          // Allowed range: 08:00 to 18:00 inclusive with 30-minute intervals
          for (let h = 8; h <= 18; h++) {
            labels.push(`${pad(h)}:00`);
            // Add 30-minute slot if not the last hour
            if (h < 18) {
              labels.push(`${pad(h)}:30`);
            }
          }
          return labels;
        }

        function generateStartTimeOptions() {
          const labels = [];
          // Start time range: 08:00 to 17:30 inclusive with 30-minute intervals
          for (let h = 8; h <= 17; h++) {
            labels.push(`${pad(h)}:00`);
            // Add 30-minute slot for all hours except the last one
            if (h < 17) {
              labels.push(`${pad(h)}:30`);
            } else {
              // For hour 17, only add 17:30
              labels.push(`${pad(h)}:30`);
            }
          }
          return labels;
        }

        function generateEndTimeOptions() {
          const labels = [];
          // End time range: 08:30 to 18:00 inclusive with 30-minute intervals
          // This creates end times that are 30 minutes offset from start times
          for (let h = 8; h <= 18; h++) {
            if (h === 8) {
              // Only 8:30 for hour 8 (30 minutes after 8:00 start)
              labels.push(`${pad(h)}:30`);
            } else if (h === 18) {
              // Only 18:00 for hour 18 (final end time)
              labels.push(`${pad(h)}:00`);
            } else {
              // For hours 9-17, add both :00 and :30 slots
              labels.push(`${pad(h)}:00`);
              labels.push(`${pad(h)}:30`);
            }
          }
          return labels;
        }

        function fillSelect(selectEl, labels, { disabledBefore, minDuration = 30 } = {}) {
          const currentVal = selectEl.value;
          selectEl.innerHTML = '';
          const placeholder = document.createElement('option');
          placeholder.value = '';
          placeholder.textContent = '(Select time)';
          selectEl.appendChild(placeholder);
          
          labels.forEach(label => {
            const opt = document.createElement('option');
            opt.value = label;
            opt.textContent = label;
            
            // Check if this time slot should be disabled
            let isDisabled = false;
            let disabledReason = '';
            
            if (disabledBefore && compareHHMM(label, disabledBefore) <= 0) {
              isDisabled = true;
              disabledReason = ' (Past)';
            }
            
            // Add visual indicators for different states
            if (isDisabled) {
              opt.disabled = true;
              opt.textContent = label + disabledReason;
              opt.style.color = '#6c757d';
              opt.style.fontStyle = 'italic';
            } else {
              // Add time format indicator for better UX
              const timeObj = new Date(`2000-01-01T${label}:00`);
              const timeStr = timeObj.toLocaleTimeString('en-US', { 
                hour: 'numeric', 
                minute: '2-digit',
                hour12: true 
              });
              opt.textContent = `${label} (${timeStr})`;
            }
            
            selectEl.appendChild(opt);
          });
          
          // Try to keep previous value if still present and not disabled
          if ([...selectEl.options].some(o => o.value === currentVal && !o.disabled)) {
            selectEl.value = currentVal;
          } else {
            selectEl.value = '';
          }
        }

        function renderTimeSelects() {
          const isDateChosen = !!selectedDate;
          const isSameDay = isDateChosen && selectedDate.toDateString() === today.toDateString();

          if (!isDateChosen) {
            startTimeSelect.disabled = true;
            endTimeSelect.disabled = true;
            startTimeSelect.innerHTML = '<option value="">(Select time)</option>';
            endTimeSelect.innerHTML = '<option value="">(Select time)</option>';
            selectedSlotsList.textContent = '(none)';
            return;
          }

          // Load time slots from API or generate fallback
          loadAvailableTimeSlots(selectedDate);

          const key = keyFromDate(selectedDate);
          const saved = selectedTimeByDate.get(key) || null;

          // Restore saved values if they exist
          if (saved?.start) startTimeSelect.value = saved.start;
          if (saved?.end) endTimeSelect.value = saved.end;

          ensureSelectValidityAndSave();
          updateSummary();
        }

        function updateSelectedLabel() {
          const key = selectedDate ? keyFromDate(selectedDate) : null;
          if (!key) { 
            selectedSlotsList.innerHTML = '<span class="text-muted">(none)</span>'; 
            return; 
          }
          
          const startTime = startTimeSelect.value;
          const endTime = endTimeSelect.value;
          
          if (startTime && endTime) {
            const duration = calculateDuration(startTime, endTime);
            const durationText = duration >= 60 ? 
              `${Math.floor(duration / 60)}h ${duration % 60}m` : 
              `${duration}m`;
            
            // Format times with AM/PM
            const formatTime = (time) => {
              const [hour, minute] = time.split(':').map(Number);
              const timeObj = new Date(`2000-01-01T${time}:00`);
              return timeObj.toLocaleTimeString('en-US', { 
                hour: 'numeric', 
                minute: '2-digit',
                hour12: true 
              });
            };
            
            // Check if this time slot is available
            checkTimeSlotAvailability(startTime, endTime, (isAvailable) => {
              const statusIcon = isAvailable ? 
                '<i class="bi bi-check-circle-fill text-success fs-4"></i>' : 
                '<i class="bi bi-x-circle-fill text-danger fs-4"></i>';
              
              const statusText = isAvailable ? 'Available' : 'Unavailable';
              const statusClass = isAvailable ? 'text-success' : 'text-danger';
              
              selectedSlotsList.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <i class="bi bi-clock text-muted"></i>
                      <strong class="fs-6">${formatTime(startTime)} - ${formatTime(endTime)}</strong>
                      ${statusIcon}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <small class="text-muted">Duration: ${durationText}</small>
                      <span class="badge bg-light ${statusClass}">${statusText}</span>
                    </div>
                  </div>
                </div>
              `;
            });
          } else {
            selectedSlotsList.innerHTML = '<span class="text-muted">(none)</span>';
          }
          syncFormState();
        }

        function calculateDuration(start, end) {
          if (!start || !end) return 0;
          const [startHour, startMin] = start.split(':').map(Number);
          const [endHour, endMin] = end.split(':').map(Number);
          const startMinutes = startHour * 60 + startMin;
          const endMinutes = endHour * 60 + endMin;
          return endMinutes - startMinutes;
        }

        // Check if a specific time slot is available
        function checkTimeSlotAvailability(startTime, endTime, callback) {
          if (!selectedDate) {
            callback(false);
            return;
          }

          const dateStr = keyFromDate(selectedDate);
          const subjectId = selectedTopic ? selectedTopic.id : null;
          const isToday = selectedDate.toDateString() === today.toDateString();

          // Check if it's a past time for today
          if (isToday) {
            const now = new Date();
            const currentTime = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
            
            if (compareHHMM(startTime, currentTime) <= 0 || compareHHMM(endTime, currentTime) <= 0) {
              callback(false); // Past time is not available
              return;
            }
          }

          // If no subject is selected, assume it's available (for display purposes)
          if (!subjectId) {
            callback(true);
            return;
          }

          // Try to check conflicts via API, but don't fail if API is unavailable
          fetch('/tutor/scheduler/check-conflicts', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
              date: dateStr,
              start_time: startTime,
              end_time: endTime,
              subject_id: subjectId
            })
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              callback(data.available);
            } else {
              // If API call fails, assume it's available
              callback(true);
            }
          })
          .catch(error => {
            console.error('Error checking availability:', error);
            // If API call fails, assume it's available
            callback(true);
          });
        }

        // Load available time slots for a specific date
        function loadAvailableTimeSlots(date) {
          if (!date) return;

          const dateStr = keyFromDate(date);
          const isToday = date.toDateString() === today.toDateString();
          
          // First, fetch existing availabilities for this date
          fetch(`/tutor/scheduler/existing-availabilities?date=${dateStr}`)
            .then(response => response.json())
            .then(existingData => {
              let existingAvailabilities = [];
              if (existingData.success && existingData.availabilities) {
                existingAvailabilities = existingData.availabilities;
                console.log('Existing availabilities for', dateStr, ':', existingAvailabilities);
              }
              
              // Then try to fetch available time slots from API
              return fetch(`/tutor/scheduler/available-slots?date=${dateStr}`)
                .then(response => response.json())
                .then(data => {
                  if (data.success && data.time_slots) {
                    // Filter out past times if it's today
                    let timeSlots = data.time_slots;
                    if (isToday) {
                      const now = new Date();
                      const currentTime = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
                      
                      timeSlots = timeSlots.map(slot => {
                        const isPast = compareHHMM(slot.value, currentTime) <= 0;
                        return {
                          ...slot,
                          available: slot.available && !isPast,
                          past: isPast
                        };
                      });
                    }
                    
                    // Mark overlapping slots as unavailable
                    timeSlots = markOverlappingSlotsAsUnavailable(timeSlots, existingAvailabilities);
                    
                    updateTimeSlotOptions(timeSlots);
                  } else {
                    // If API doesn't return proper data, generate fallback
                    generateFallbackTimeSlots(date, existingAvailabilities);
                  }
                });
            })
            .catch(error => {
              console.error('Error loading time slots:', error);
              // Fallback: generate time slots manually
              generateFallbackTimeSlots(date, []);
            });
        }

        // Check if a time slot overlaps with existing availabilities
        function isTimeSlotOverlapping(checkStart, checkEnd, existingStart, existingEnd) {
          const toMinutes = (timeStr) => {
            const [h, m] = timeStr.split(':').map(Number);
            return h * 60 + m;
          };

          const cs = toMinutes(checkStart);
          const ce = toMinutes(checkEnd);
          const es = toMinutes(existingStart);
          const ee = toMinutes(existingEnd);

          // Check for overlap: (StartA < EndB) && (EndA > StartB)
          return (cs < ee) && (ce > es);
        }

        // Mark time slots that overlap with existing availabilities as unavailable
        function markOverlappingSlotsAsUnavailable(timeSlots, existingAvailabilities) {
          if (!existingAvailabilities || existingAvailabilities.length === 0) {
            return timeSlots;
          }

          return timeSlots.map(slot => {
            // Check if this time slot overlaps with any existing availability
            let isOverlapping = false;
            for (const existing of existingAvailabilities) {
              // Assume a 30-minute duration for checking overlap
              const slotStart = slot.value;
              const slotMinutes = (parseInt(slotStart.split(':')[0]) * 60) + parseInt(slotStart.split(':')[1]);
              const slotEnd = `${pad(Math.floor((slotMinutes + 30) / 60))}:${pad((slotMinutes + 30) % 60)}`;
              
              if (isTimeSlotOverlapping(slotStart, slotEnd, existing.start_time, existing.end_time)) {
                isOverlapping = true;
                break;
              }
            }
            
            return {
              ...slot,
              available: slot.available && !isOverlapping,
              overlapping: isOverlapping
            };
          });
        }

        // Generate fallback time slots when API fails
        function generateFallbackTimeSlots(date, existingAvailabilities = []) {
          const isToday = date.toDateString() === today.toDateString();
          const now = new Date();
          const currentTime = isToday ? `${pad(now.getHours())}:${pad(now.getMinutes())}` : null;
          
          const startLabels = generateStartTimeOptions();
          const endLabels = generateEndTimeOptions();
          
          // Combine all possible time slots
          const allLabels = [...new Set([...startLabels, ...endLabels])].sort((a, b) => compareHHMM(a, b));
          
          const timeSlots = allLabels.map(label => {
            const isPast = isToday && currentTime && compareHHMM(label, currentTime) <= 0;
            const timeObj = new Date(`2000-01-01T${label}:00`);
            const timeStr = timeObj.toLocaleTimeString('en-US', { 
              hour: 'numeric', 
              minute: '2-digit',
              hour12: true 
            });
            
            return {
              value: label,
              label: `${label} (${timeStr})`,
              available: !isPast, // Available by default unless it's a past time
              past: isPast
            };
          });
          
          // Mark overlapping slots as unavailable
          const filteredTimeSlots = markOverlappingSlotsAsUnavailable(timeSlots, existingAvailabilities);
          
          updateTimeSlotOptions(filteredTimeSlots);
        }

        // Update time slot options based on availability
        function updateTimeSlotOptions(timeSlots) {
          // Clear existing options
          startTimeSelect.innerHTML = '<option value="">Select start time</option>';
          endTimeSelect.innerHTML = '<option value="">Select end time</option>';

          // Add available time slots
          timeSlots.forEach(slot => {
            const startOption = document.createElement('option');
            startOption.value = slot.value;
            
            if (slot.past) {
              startOption.textContent = `${slot.label} (Past)`;
              startOption.disabled = true;
              startOption.style.color = '#6c757d';
              startOption.style.fontStyle = 'italic';
            } else if (slot.overlapping) {
              startOption.textContent = `${slot.label} (Already Scheduled)`;
              startOption.disabled = true;
              startOption.style.color = '#6c757d';
              startOption.style.fontStyle = 'italic';
            } else if (slot.available) {
              startOption.textContent = `${slot.label} ✓`;
            } else {
              startOption.textContent = `${slot.label} (Unavailable)`;
              startOption.disabled = true;
              startOption.style.color = '#dc3545';
            }
            
            startTimeSelect.appendChild(startOption);

            const endOption = document.createElement('option');
            endOption.value = slot.value;
            
            if (slot.past) {
              endOption.textContent = `${slot.label} (Past)`;
              endOption.disabled = true;
              endOption.style.color = '#6c757d';
              endOption.style.fontStyle = 'italic';
            } else if (slot.overlapping) {
              endOption.textContent = `${slot.label} (Already Scheduled)`;
              endOption.disabled = true;
              endOption.style.color = '#6c757d';
              endOption.style.fontStyle = 'italic';
            } else if (slot.available) {
              endOption.textContent = `${slot.label} ✓`;
            } else {
              endOption.textContent = `${slot.label} (Unavailable)`;
              endOption.disabled = true;
              endOption.style.color = '#dc3545';
            }
            
            endTimeSelect.appendChild(endOption);
          });
        }

        function updateEndTimeOptions() {
          const start = startTimeSelect.value;
          if (!start) {
            endTimeSelect.disabled = true;
            endTimeSelect.innerHTML = '<option value="">(Select start time first)</option>';
            return;
          }

          endTimeSelect.disabled = false;
          const endLabels = generateEndTimeOptions();
          const MIN_END_ALLOWED = '08:30';
          const MAX_END_ALLOWED = '18:00';
          const MIN_DURATION = 30; // 30 minutes minimum
          
          // Calculate minimum end time: start time + 30 minutes
          const [startHour, startMin] = start.split(':').map(Number);
          const minEndMinutes = startHour * 60 + startMin + MIN_DURATION;
          const minEndHour = Math.floor(minEndMinutes / 60);
          const minEndMin = minEndMinutes % 60;
          let minEnd = `${pad(minEndHour)}:${pad(minEndMin)}`;
          
          // Ensure minimum end time is at least 8:30
          if (compareHHMM(minEnd, MIN_END_ALLOWED) < 0) minEnd = MIN_END_ALLOWED;
          if (compareHHMM(minEnd, MAX_END_ALLOWED) > 0) minEnd = MAX_END_ALLOWED;
          
          fillSelect(endTimeSelect, endLabels, { disabledBefore: minEnd });
        }

        function ensureSelectValidityAndSave() {
          if (!selectedDate) return;
          const start = startTimeSelect.value;
          const end = endTimeSelect.value;

          // Clear previous validation states
          startTimeSelect.classList.remove('is-valid', 'is-invalid');
          endTimeSelect.classList.remove('is-valid', 'is-invalid');

          // Recompute end options constraint whenever start changes
          const isSameDay = selectedDate && selectedDate.toDateString() === today.toDateString();
          const nowVal = nowHHMM();
          const MIN_START_ALLOWED = '08:00';
          const MAX_START_ALLOWED = '17:30';
          const MIN_END_ALLOWED = '08:30';
          const MAX_END_ALLOWED = '18:00';
          const MIN_DURATION = 30; // Minimum 30 minutes
          const MAX_DURATION = 240; // Maximum 4 hours
          
          // Calculate minimum end time based on current time for today
          let minEnd = start;
          if (isSameDay && start) {
            const now = new Date();
            const currentHour = now.getHours();
            const currentMinute = now.getMinutes();
            const currentTime = `${pad(currentHour)}:${pad(currentMinute)}`;
            
            // Only restrict if current time is past 8:00 AM
            if (compareHHMM(currentTime, MIN_START_ALLOWED) > 0) {
              // If start time is current hour and we're past the start time, end must be next hour
              const startHour = parseInt(start.split(':')[0]);
              const startMinute = parseInt(start.split(':')[1]);
              const startTime = `${pad(startHour)}:${pad(startMinute)}`;
              
              if (compareHHMM(startTime, currentTime) <= 0) {
                const nextHour = currentHour + 1;
                minEnd = `${pad(nextHour)}:00`;
              } else {
                minEnd = start;
              }
            } else {
              minEnd = start;
            }
          }
          
          // Add minimum duration constraint
          if (start) {
            const [startHour, startMin] = start.split(':').map(Number);
            const minEndMinutes = startHour * 60 + startMin + MIN_DURATION;
            const minEndHour = Math.floor(minEndMinutes / 60);
            const minEndMin = minEndMinutes % 60;
            const calculatedMinEnd = `${pad(minEndHour)}:${pad(minEndMin)}`;
            
            if (compareHHMM(calculatedMinEnd, minEnd) > 0) {
              minEnd = calculatedMinEnd;
            }
          }
          
          fillSelect(endTimeSelect, generateEndTimeOptions(), { disabledBefore: minEnd, minDuration: MIN_DURATION });

          if (!start || !end) {
            const key = keyFromDate(selectedDate);
            selectedTimeByDate.delete(key);
            updateSelectedLabel();
            updateSummary();
            return;
          }
          
          // Validate duration
          const duration = calculateDuration(start, end);
          if (duration < MIN_DURATION) {
            showTimeError(`Minimum session duration is ${MIN_DURATION} minutes`);
            endTimeSelect.classList.add('is-invalid');
            endTimeSelect.value = '';
            const key = keyFromDate(selectedDate);
            selectedTimeByDate.delete(key);
            updateSelectedLabel();
            updateSummary();
            return;
          }
          
          if (duration > MAX_DURATION) {
            showTimeError(`Maximum session duration is ${MAX_DURATION} minutes (4 hours)`);
            endTimeSelect.classList.add('is-invalid');
            endTimeSelect.value = '';
            const key = keyFromDate(selectedDate);
            selectedTimeByDate.delete(key);
            updateSelectedLabel();
            updateSummary();
            return;
          }
          
          if (compareHHMM(end, start) <= 0) {
            showTimeError('End time must be after start time');
            endTimeSelect.classList.add('is-invalid');
            endTimeSelect.value = '';
            const key = keyFromDate(selectedDate);
            selectedTimeByDate.delete(key);
            updateSelectedLabel();
            updateSummary();
            return;
          }
          
          // Enforce allowed ranges: start 08:00-17:30, end 09:30-18:00
          if (compareHHMM(start, MIN_START_ALLOWED) < 0 || compareHHMM(start, MAX_START_ALLOWED) > 0 ||
              compareHHMM(end, MIN_END_ALLOWED) < 0 || compareHHMM(end, MAX_END_ALLOWED) > 0) {
            showTimeError('Start time: 8:00 AM - 5:30 PM, End time: 9:30 AM - 6:00 PM');
            startTimeSelect.classList.add('is-invalid');
            endTimeSelect.classList.add('is-invalid');
            startTimeSelect.value = '';
            endTimeSelect.value = '';
            const key = keyFromDate(selectedDate);
            selectedTimeByDate.delete(key);
            updateSelectedLabel();
            updateSummary();
            return;
          }
          
          // For today, ensure start time is not in the past
          if (isSameDay) {
            const now = new Date();
            const currentHour = now.getHours();
            const currentMinute = now.getMinutes();
            const currentTime = `${pad(currentHour)}:${pad(currentMinute)}`;
            const startTime = start;
            
            // Only check if current time is past 8:00 AM
            if (compareHHMM(currentTime, MIN_START_ALLOWED) > 0) {
              // If start time is before or equal to current time, it's invalid
              if (compareHHMM(startTime, currentTime) <= 0) {
                showTimeError('Cannot select a time slot that has already passed');
                startTimeSelect.classList.add('is-invalid');
                startTimeSelect.value = '';
                endTimeSelect.value = '';
                const key = keyFromDate(selectedDate);
                selectedTimeByDate.delete(key);
                updateSelectedLabel();
                updateSummary();
                return;
              }
            }
          }

          // Clear any previous errors
          clearTimeError();
          
          // Mark as valid
          startTimeSelect.classList.add('is-valid');
          endTimeSelect.classList.add('is-valid');
          
          const key = keyFromDate(selectedDate);
          selectedTimeByDate.set(key, { start, end });
          updateSelectedLabel();
          updateSummary();
        }

        function showTimeError(message) {
          // Remove existing error message
          clearTimeError();
          
          // Create error message element
          const errorDiv = document.createElement('div');
          errorDiv.id = 'timeError';
          errorDiv.className = 'alert alert-warning alert-dismissible fade show mt-2';
          errorDiv.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          `;
          
          // Insert after the time slots section
          const timeSlotsCard = document.querySelector('.card:has(.bi-clock)');
          if (timeSlotsCard) {
            timeSlotsCard.appendChild(errorDiv);
          }
        }

        function clearTimeError() {
          const existingError = document.getElementById('timeError');
          if (existingError) {
            existingError.remove();
          }
        }

        startTimeSelect.addEventListener('change', () => { 
          updateEndTimeOptions(); 
          ensureSelectValidityAndSave(); 
          updateSummary();
          updateSelectedLabel();
        });
        endTimeSelect.addEventListener('change', () => { 
          ensureSelectValidityAndSave(); 
          updateSummary(); 
          updateSelectedLabel();
        });

        function syncFormState() {
          // Fill hidden inputs and toggle submit button
          const key = selectedDate ? keyFromDate(selectedDate) : null;
          const saved = key ? (selectedTimeByDate.get(key) || null) : null;
          inputDateEl.value = selectedDate ? key : '';
          inputStartEl.value = saved?.start || '';
          inputEndEl.value = saved?.end || '';
          inputSubjectEl.value = selectedTopic ? selectedTopic.id : '';
          const valid = Boolean(inputDateEl.value && inputStartEl.value && inputEndEl.value && inputSubjectEl.value);
          submitBtn.disabled = !valid;
        }

        prevBtn.addEventListener('click', () => {
          current.setMonth(current.getMonth() - 1);
          renderCalendar();
        });
        nextBtn.addEventListener('click', () => {
          current.setMonth(current.getMonth() + 1);
          renderCalendar();
        });

        function updateSummary() {
          const dateText = selectedDate ? fmtDate(selectedDate) : '(none)';
          const key = selectedDate ? keyFromDate(selectedDate) : null;
          const saved = key ? selectedTimeByDate.get(key) : null;
          const timeText = saved?.start && saved?.end ? `${saved.start} - ${saved.end}` : '(none)';
          const topicText = selectedTopic ? selectedTopic.name : '(none)';
          const dateEl = document.getElementById('summaryDate');
          const timeEl = document.getElementById('summaryTime');
          const topicEl = document.getElementById('summaryTopic');
          if (dateEl) dateEl.textContent = dateText;
          if (timeEl) timeEl.textContent = timeText;
          if (topicEl) topicEl.textContent = topicText;
        }

        // Topic selection via dropdown
        const topicSelect = document.getElementById('topicSelect');
        
        if (topicSelect) {
          const presetId = topicSelect.value ? topicSelect.value : null;
          if (presetId) {
            const opt = topicSelect.options[topicSelect.selectedIndex];
            selectedTopic = { id: presetId, name: opt.text };
            if (selectedTopicLabel) {
              selectedTopicLabel.textContent = selectedTopic.name;
            }
          }
          topicSelect.addEventListener('change', () => {
            const opt = topicSelect.options[topicSelect.selectedIndex];
            selectedTopic = topicSelect.value ? { id: topicSelect.value, name: opt.text } : null;
            if (selectedTopicLabel) {
              selectedTopicLabel.textContent = selectedTopic ? selectedTopic.name : '(none)';
            }
            updateSelectedLabel();
            syncFormState();
            updateSummary();
          });
        }

        // Form submission handler
        formEl.addEventListener('submit', (e) => {
          // Let the form submit normally, but show modal on success
          // The modal will be shown via server-side redirect with success message
        });

        // Check for success message and show modal
        @if(session('success'))
          console.log('Success message detected:', '{{ session('success') }}');
          // Show modal after a short delay to ensure DOM is ready
          setTimeout(() => {
            const modalElement = document.getElementById('successModal');
            console.log('Modal element found:', modalElement);
            console.log('Bootstrap available:', typeof bootstrap !== 'undefined');
            if (modalElement && typeof bootstrap !== 'undefined') {
              const successModal = new bootstrap.Modal(modalElement);
              successModal.show();
            } else {
              console.error('Modal element or Bootstrap not found');
            }
          }, 100);
        @else
          console.log('No success message found');
        @endif

        // Alternative method: Check URL parameters for success
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('success') === '1') {
          console.log('Success detected via URL parameter');
          setTimeout(() => {
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
          }, 100);
        }

        // First render: preselect today so time dropdowns are enabled
        selectedDate = new Date();
        selectedDate.setHours(0,0,0,0);
        selectedDateLabel.textContent = fmtDate(selectedDate);
        topicDateLabel.textContent = fmtDate(selectedDate);
        renderCalendar();
        renderTimeSelects();
        syncFormState();
      })();
    </script>

  <!-- Success Modal -->
  <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center py-4">
          <div class="mb-3">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
          </div>
          <h5 class="modal-title mb-3" id="successModalLabel">Schedule Set Successfully!</h5>
          <p class="text-muted mb-4">Your availability has been saved and is now visible to students.</p>
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Continue</button>
        </div>
      </div>
    </div>
  </div>
  </body>
  </html>
