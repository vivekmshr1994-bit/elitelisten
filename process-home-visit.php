<?php
// Start session for duplicate prevention
session_start();

// Function to prevent duplicate submissions
function isDuplicateSubmission($name, $phone) {
    if (!isset($_SESSION['last_submission'])) {
        return false;
    }
    
    $last = $_SESSION['last_submission'];
    $current_time = time();
    $time_diff = $current_time - $last['timestamp'];
    
    // Same data within 10 seconds = duplicate
    if ($time_diff < 10 && 
        strtolower(trim($last['name'])) == strtolower(trim($name)) && 
        $last['phone'] == $phone) {
        return true;
    }
    
    return false;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Honeypot check
    if (!empty($_POST['honeypot'])) {
        header("Location: thankyou.php");
        exit;
    }
    
    // Get form data - ONLY 3 FIELDS
    $name = isset($_POST["name"]) ? htmlspecialchars(trim($_POST["name"])) : '';
    $phone = isset($_POST["phone"]) ? htmlspecialchars(trim($_POST["phone"])) : '';
    $address = isset($_POST["address"]) ? htmlspecialchars(trim($_POST["address"])) : '';
    
    $current_time = time();
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    // Validate required fields
    if (empty($name) || empty($phone) || empty($address) || strlen($phone) < 10) {
        header("Location: thankyou.php");
        exit;
    }
    
    // Check for duplicate
    if (isDuplicateSubmission($name, $phone)) {
        header("Location: thankyou.php");
        exit;
    }
    
    // Store in session to prevent duplicates
    $_SESSION['last_submission'] = [
        'timestamp' => $current_time,
        'name' => $name,
        'phone' => $phone
    ];
    
    // ========================================
    // 1. SEND TO GOOGLE SHEETS (UPDATED FOR ADDRESS)
    // ========================================
    $google_sheet_url = "https://script.google.com/macros/s/AKfycbw9CBQPvYARr2tYh59dDCsWWT-5nQMO6EkfccfZBgSvmjOcfiuAqbtFokAQGM16YyXq/exec";
    
    $sheet_data = [
        'name' => $name,
        'phone' => $phone,
        'address' => $address, // NEW FIELD
        'source' => 'Home Visit Form',
        'ip' => $ip_address,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // Send to Google Sheets
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $google_sheet_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($sheet_data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 5,
        CURLOPT_CONNECTTIMEOUT => 5
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // ========================================
    // 2. SEND EMAIL (IMPROVED - LIKE YOUR ORIGINAL)
    // ========================================
    $to = "contact@elitelisten.com";
    $subject = "🏠 HOME VISIT REQUEST - " . date('d/m/Y H:i');
    
    $message = "Name: $name\n";
    $message .= "Phone: $phone\n";
    $message .= "Address: $address\n";
    $message .= "Date: " . date('Y-m-d H:i:s') . "\n";
    $message .= "IP: $ip_address\n";
    $message .= "Source: Home Visit Form\n\n";
    $message .= "---\n";
    $message .= "This lead has been saved to Google Sheets.";
    
    $headers = "From: EliteListen <no-reply@elitelisten.com>\r\n";
    $headers .= "Reply-To: contact@elitelisten.com\r\n";
    
    // Send email (using your original method)
    $email_sent = mail($to, $subject, $message, $headers);
    
    // ========================================
    // 3. LOCAL LOG FILE (BACKUP)
    // ========================================
    $log_entry = date('Y-m-d H:i:s') . " | $name | $phone | $address | $ip_address" . PHP_EOL;
    file_put_contents('home_visit_log.txt', $log_entry, FILE_APPEND);
    
    // ========================================
    // 4. REDIRECT TO THANK YOU PAGE
    // ========================================
    header("Location: thankyou.php");
    exit;
    
} else {
    // If not POST request, redirect to form
    header("Location: book-home-visit.php");
    exit;
}
?>