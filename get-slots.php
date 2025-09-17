<?php
require 'db.php';
header('Content-Type: application/json');

$date = $_GET['date'] ?? '';
$doctor_id = $_GET['doctor_id'] ?? '';

// Exit if the required parameters are not provided.
if (empty($date) || empty($doctor_id)) {
    echo json_encode(['error' => 'Missing date or doctor ID.']);
    exit;
}

// Prevent fetching slots for past dates or Sundays.
$selected_date = new DateTime($date);
$today = new DateTime();
$today->setTime(0, 0, 0); // Set time to midnight for accurate comparison.
$day_of_week = $selected_date->format('N'); // 1 (for Monday) through 7 (for Sunday)

if ($selected_date < $today || $day_of_week == 7) {
    echo json_encode(['error' => 'Invalid date selected.']);
    exit;
}

try {
    // Get all appointments that are already 'Approved' or 'Pending' for this doctor on this date.
    $stmt = $pdo->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status IN ('Approved', 'Pending')");
    $stmt->execute([$doctor_id, $date]);
    $booked_slots = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $available_slots = [];
    $start_time = strtotime('08:00'); // 8 AM
    $end_time = strtotime('18:00'); // 6 PM

    // Generate all possible 30-minute slots for the day.
    while ($start_time < $end_time) {
        $slot_time = date('H:i:s', $start_time);
        // If the current slot is not in the list of booked slots, add it as 'available'.
        if (!in_array($slot_time, $booked_slots)) {
            $available_slots[] = date('H:i', $start_time);
        }
        $start_time = strtotime('+30 minutes', $start_time);
    }

    echo json_encode($available_slots);

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error.']);
}
?>