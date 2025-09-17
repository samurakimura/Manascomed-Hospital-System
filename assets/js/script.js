document.addEventListener('DOMContentLoaded', function() {
    const doctorSelect = document.getElementById('doctor_id');
    const dateInput = document.getElementById('appointment_date');
    const timeSlotsContainer = document.getElementById('time-slots-container');
    const hiddenTimeInput = document.getElementById('appointment_time');
    const submitBtn = document.getElementById('submitBtn');

    if (!dateInput) return; // Only run on pages with the booking form

    // Set minimum date to today
    dateInput.min = new Date().toISOString().split("T")[0];

    const fetchAndDisplaySlots = () => {
        const doctorId = doctorSelect.value;
        const date = dateInput.value;

        // Reset state
        timeSlotsContainer.innerHTML = '<p>Please select a doctor and date to see available times.</p>';
        hiddenTimeInput.value = '';
        submitBtn.disabled = true;

        if (!doctorId || !date) {
            return;
        }

        const selectedDay = new Date(date).getUTCDay();
        if (selectedDay === 0) { // 0 is Sunday
            timeSlotsContainer.innerHTML = '<p class="alert alert-danger">Appointments are not available on Sundays.</p>';
            return;
        }

        timeSlotsContainer.innerHTML = '<p>Loading available times...</p>';

        // Fetch available slots from the server
        fetch(`get-slots.php?doctor_id=${doctorId}&date=${date}`)
            .then(response => response.json())
            .then(slots => {
                timeSlotsContainer.innerHTML = ''; // Clear loading message
                if (slots.error || slots.length === 0) {
                    timeSlotsContainer.innerHTML = '<p>No available time slots for this day. Please try another date.</p>';
                    return;
                }
                
                slots.forEach(slot => {
                    const slotElement = document.createElement('div');
                    slotElement.classList.add('time-slot');
                    
                    // Format time for display (e.g., 09:00 -> 9:00 AM)
                    const timeParts = slot.split(':');
                    const displayHour = parseInt(timeParts[0]);
                    const ampm = displayHour >= 12 ? 'PM' : 'AM';
                    const formattedHour = displayHour % 12 || 12;
                    slotElement.textContent = `${formattedHour}:${timeParts[1]} ${ampm}`;

                    slotElement.dataset.time = slot; // Store time in 24hr format
                    
                    slotElement.addEventListener('click', () => {
                        // Remove 'selected' from any other slot
                        document.querySelectorAll('.time-slot.selected').forEach(el => el.classList.remove('selected'));
                        
                        // Add 'selected' to the clicked slot
                        slotElement.classList.add('selected');
                        
                        // Update the hidden input's value and enable the submit button
                        hiddenTimeInput.value = slotElement.dataset.time;
                        submitBtn.disabled = false;
                    });
                    timeSlotsContainer.appendChild(slotElement);
                });
            })
            .catch(error => {
                console.error('Error fetching time slots:', error);
                timeSlotsContainer.innerHTML = '<p class="alert alert-danger">Could not load time slots. Please try again.</p>';
            });
    };

    doctorSelect.addEventListener('change', fetchAndDisplaySlots);
    dateInput.addEventListener('change', fetchAndDisplaySlots);
});