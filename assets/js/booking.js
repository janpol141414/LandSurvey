// Booking System JavaScript
let currentStep = 1;
let selectedEngineerName = '';
let selectedServiceName = '';
let selectedDate = '';
let selectedTime = '';
let currentMonth = new Date().getMonth() + 1;
let currentYear = new Date().getFullYear();

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    if (typeof PRESELECTED_ENGINEER !== 'undefined' && PRESELECTED_ENGINEER) {
        const card = document.querySelector(`.engineer-select-card input[value="${PRESELECTED_ENGINEER}"]`)?.closest('.engineer-select-card');
        if (card) {
            selectedEngineerName = card.querySelector('strong').textContent;
        }
    }
    if (typeof PRESELECTED_DATE !== 'undefined' && PRESELECTED_DATE) {
        selectedDate = PRESELECTED_DATE;
    }
});

function nextStep(step) {
    // Validation
    if (step === 2 && !document.querySelector('input[name="engineer_id"]:checked')) {
        alert('Please select an engineer');
        return;
    }
    if (step === 3 && !document.querySelector('input[name="service_type"]:checked')) {
        alert('Please select a service');
        return;
    }
    if (step === 3 && !document.querySelector('input[name="location"]').value) {
        alert('Please enter the survey location');
        return;
    }
    if (step === 4 && !document.getElementById('selectedDate').value) {
        alert('Please select a date');
        return;
    }
    if (step === 4 && !document.getElementById('selectedTime').value) {
        alert('Please select a time slot');
        return;
    }

    // Update steps
    document.querySelectorAll('.booking-step-content').forEach(el => el.classList.remove('active'));
    document.getElementById('step-' + step).classList.add('active');
    
    document.querySelectorAll('.step').forEach((el, i) => {
        if (i < step) el.classList.add('active');
        else el.classList.remove('active');
    });

    currentStep = step;

    // Load calendar on step 3
    if (step === 3) {
        loadCalendar();
    }

    // Update summary on step 4
    if (step === 4) {
        updateSummary();
    }

    window.scrollTo(0, 0);
}

function prevStep(step) {
    nextStep(step);
}

function selectEngineer(id, name) {
    document.querySelectorAll('.engineer-select-card').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    event.currentTarget.querySelector('input').checked = true;
    selectedEngineerName = name;
}

function selectService(name) {
    document.querySelectorAll('.service-select-card').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
    event.currentTarget.querySelector('input').checked = true;
    selectedServiceName = name;
}

function loadCalendar() {
    const engineerId = document.querySelector('input[name="engineer_id"]:checked')?.value;
    if (!engineerId) return;

    const title = document.getElementById('calendarTitle');
    const grid = document.getElementById('calendarGrid');
    
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    title.textContent = monthNames[currentMonth - 1] + ' ' + currentYear;

    // Generate calendar
    const firstDay = new Date(currentYear, currentMonth - 1, 1).getDay();
    const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
    
    let html = '<div class="calendar-days-header">';
    ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'].forEach(day => {
        html += `<div>${day}</div>`;
    });
    html += '</div><div class="calendar-days">';

    // Empty cells
    for (let i = 0; i < firstDay; i++) {
        html += '<div class="calendar-day empty"></div>';
    }

    // Days
    const today = new Date();
    for (let day = 1; day <= daysInMonth; day++) {
        const date = `${currentYear}-${String(currentMonth).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const dateObj = new Date(currentYear, currentMonth - 1, day);
        const isPast = dateObj < today.setHours(0,0,0,0);
        const isSelected = date === selectedDate;
        
        html += `<div class="calendar-day ${isPast ? 'disabled' : 'available'} ${isSelected ? 'selected' : ''}" 
                      onclick="${isPast ? '' : `selectDate('${date}')`}">${day}</div>`;
    }

    html += '</div>';
    grid.innerHTML = html;
}

function changeMonth(delta) {
    currentMonth += delta;
    if (currentMonth > 12) {
        currentMonth = 1;
        currentYear++;
    } else if (currentMonth < 1) {
        currentMonth = 12;
        currentYear--;
    }
    loadCalendar();
}

function selectDate(date) {
    selectedDate = date;
    document.getElementById('selectedDate').value = date;
    
    document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('selected'));
    event.currentTarget.classList.add('selected');

    loadTimeSlots(date);
}

function loadTimeSlots(date) {
    const engineerId = document.querySelector('input[name="engineer_id"]:checked')?.value;
    const container = document.getElementById('timeSlots');
    
    container.innerHTML = '<div class="time-loading"><i class="fas fa-spinner fa-spin"></i> Loading slots...</div>';

    // Fetch available slots
    fetch(`${BASE_URL}/api/appointments.php?action=get_time_slots&engineer_id=${engineerId}&date=${date}`)
        .then(r => r.json())
        .then(data => {
            if (data.success && data.slots.length > 0) {
                let html = '';
                data.slots.forEach(slot => {
                    const startTime = slot.start_time.substring(0, 5);
                    const endTime = slot.end_time.substring(0, 5);
                    html += `<div class="time-slot-card" onclick="selectTime('${startTime}')">
                        <i class="fas fa-clock"></i>
                        <span>${formatTime(startTime)} - ${formatTime(endTime)}</span>
                    </div>`;
                });
                container.innerHTML = html;

                // Show AI suggestion
                const aiBox = document.getElementById('aiTimeSuggestion');
                const aiText = document.getElementById('aiSuggestionText');
                aiBox.style.display = 'flex';
                aiText.textContent = `Morning slots (8AM-12PM) are recommended for ${selectedServiceName || 'your service'} for better accuracy.`;
            } else {
                container.innerHTML = '<div class="time-placeholder"><i class="fas fa-calendar-times"></i><p>No available slots for this date</p></div>';
            }
        })
        .catch(() => {
            container.innerHTML = '<div class="time-placeholder"><i class="fas fa-exclamation-circle"></i><p>Error loading slots</p></div>';
        });
}

function selectTime(time) {
    selectedTime = time;
    document.getElementById('selectedTime').value = time;
    document.querySelectorAll('.time-slot-card').forEach(c => c.classList.remove('selected'));
    event.currentTarget.classList.add('selected');
}

function formatTime(time) {
    const [h, m] = time.split(':');
    const hour = parseInt(h);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;
    return `${hour12}:${m} ${ampm}`;
}

function updateSummary() {
    document.getElementById('summary-engineer').textContent = selectedEngineerName;
    document.getElementById('summary-service').textContent = selectedServiceName;
    document.getElementById('summary-date').textContent = new Date(selectedDate).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'});
    document.getElementById('summary-time').textContent = formatTime(selectedTime);
    document.getElementById('summary-location').textContent = document.querySelector('input[name="location"]').value;
    
    const prices = {
        'Boundary Survey': 5000,
        'Topographic Survey': 8000,
        'Construction Layout': 6000,
        'Subdivision Survey': 15000,
        'Route Survey': 12000,
        'Hydrographic Survey': 20000,
        'Geodetic Survey': 25000,
        'As-Built Survey': 7000
    };
    const price = prices[selectedServiceName] || 5000;
    document.getElementById('summary-total').textContent = '₱' + price.toLocaleString();
}

// Form submission
document.getElementById('bookingForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('confirmBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    btn.disabled = true;
});
