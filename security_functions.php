// security_functions.php
<?php
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9+\-\s()]{10,}$/', $phone);
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
}

function logOrderActivity($orderId, $activity, $details = '') {
    $log = date('Y-m-d H:i:s') . " | Order: $orderId | Activity: $activity | Details: $details\n";
    file_put_contents(__DIR__ . '/logs/order_activity.log', $log, FILE_APPEND);
}
?>