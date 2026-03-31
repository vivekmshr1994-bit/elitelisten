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
    // Get form data
    $name = isset($_POST["name"]) ? htmlspecialchars(trim($_POST["name"])) : '';
    $phone = isset($_POST["phone"]) ? htmlspecialchars(trim($_POST["phone"])) : '';
    $current_time = time();
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    // Validate required fields
    if (empty($name) || empty($phone) || strlen($phone) < 10) {
        header("Location: thankyou.php");
        exit;
    }
    
    // Check for duplicate
    if (isDuplicateSubmission($name, $phone)) {
        // Silent redirect for duplicate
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
    // 1. SEND TO GOOGLE SHEETS
    // ========================================
    $google_sheet_url = "https://script.google.com/macros/s/AKfycbw9CBQPvYARr2tYh59dDCsWWT-5nQMO6EkfccfZBgSvmjOcfiuAqbtFokAQGM16YyXq/exec";
    
    $sheet_data = [
        'name' => $name,
        'phone' => $phone,
        'source' => 'Landing Page Form',
        'ip' => $ip_address,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // Send to Google Sheets
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $google_sheet_url,
        CURLOPT_RETURNTRANSFER => false,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($sheet_data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_TIMEOUT => 2,
        CURLOPT_CONNECTTIMEOUT => 2
    ]);
    
    curl_exec($ch);
    curl_close($ch);
    
    // ========================================
    // 2. SEND EMAIL
    // ========================================
    $to = "contact@elitelisten.com";
    $subject = "✅ New Lead from Landing Page - " . date('d/m/Y H:i');
    $message = "
    ========== NEW LEAD (LANDING PAGE) ==========
    
    📅 Date: " . date('Y-m-d H:i:s') . "
    👤 Name: $name
    📞 Phone: $phone
    🌐 IP: $ip_address
    📍 Source: Landing Page Form
    
    =============================================
    
    This lead has been saved to Google Sheets.
    ";
    
    $headers = "From: EliteListen <no-reply@elitelisten.com>\r\n";
    $headers .= "Reply-To: $to\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Send email
    mail($to, $subject, $message, $headers);
    
    // ========================================
    // 3. REDIRECT USER
    // ========================================
    header("Location: thankyou.php");
    exit;
    
} else {
    // If not POST request, redirect to home
    header("Location: /");
    exit;
}
?>