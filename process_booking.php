<?php
// process_booking.php
require_once 'db_config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'booking') {
        $full_name = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $event_date = $_POST['event_date'] ?? '';
        $suit_type = $_POST['suit_type'] ?? '';
        $budget = $_POST['budget'] ?? '';
        $message = trim($_POST['message'] ?? '');
        $appointment_date = $_POST['appointment_date'] ?? '';
        $appointment_time = $_POST['appointment_time'] ?? '';
        
        if (empty($full_name) || empty($email) || empty($phone) || empty($event_date) || 
            empty($suit_type) || empty($budget) || empty($appointment_date) || empty($appointment_time)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO consultations 
                (full_name, email, phone, event_date, suit_type, budget, message, appointment_date, appointment_time) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([$full_name, $email, $phone, $event_date, $suit_type, $budget, $message, $appointment_date, $appointment_time]);
            
            echo json_encode(['success' => true, 'message' => 'Your consultation has been booked successfully! We will contact you within 24 hours.']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Booking failed. Please try again.']);
        }
    }
    
    if ($action === 'newsletter') {
        $email = trim($_POST['email'] ?? '');
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("INSERT INTO newsletter (email) VALUES (?)");
            $stmt->execute([$email]);
            echo json_encode(['success' => true, 'message' => 'Thank you for subscribing to Rayyan_Couture!']);
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                echo json_encode(['success' => false, 'message' => 'This email is already subscribed.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Subscription failed. Please try again.']);
            }
        }
    }
}
?>