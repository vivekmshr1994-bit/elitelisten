<?php
// Start session for duplicate prevention
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Home Visit for Hearing Test | EliteListen</title>
    <meta name="description" content="Book a free home visit for hearing test in Gurugram. Our audiologist will visit your home.">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f8f0;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background: #006400;
            color: white;
            padding: 15px 0;
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .form-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-title {
            color: #006400;
            text-align: center;
            margin-bottom: 25px;
            font-size: 22px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #006400;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .submit-btn {
            background: #006400;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #008000;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
            display: none;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Book Free Home Visit - EliteListen Hearing Clinic</h1>
        <p>Gurugram | +91 8800792198</p>
    </div>
    
    <div class="container">
        <div class="form-card">
            <h2 class="form-title">Fill Details for Free Home Visit</h2>
            
            <form id="homeVisitForm" method="POST" action="process-home-visit.php">
                <!-- Honeypot field -->
                <input type="text" name="honeypot" style="display:none;">
                
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Mobile Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="10-digit mobile number" 
                           pattern="[0-9]{10}" maxlength="10" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Complete Home Address *</label>
                    <textarea id="address" name="address" class="form-control" 
                              placeholder="House No., Street, Area, Landmark, City, Pincode" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">
                    Submit Home Visit Request
                </button>
                
                <!--<p style="text-align: center; margin-top: 15px; color: #666; font-size: 14px;">-->
                <!--    ✅ We'll call you within 30 minutes to confirm-->
                <!--</p>-->
            </form>
            
            <div class="success-message" id="successMessage">
                ✅ Thank you! Your request has been submitted. We'll call you shortly.
            </div>
        </div>
        
        <div class="footer">
            <p>EliteListen Hearing Clinic © 2025 | Sector 43, Gurugram</p>
            <p>For immediate assistance, call: +91 8800792198</p>
        </div>
    </div>

    <script>
        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
        
        // Form validation
        document.getElementById('homeVisitForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const address = document.getElementById('address').value.trim();
            
            // Honeypot check
            const honeypot = document.querySelector('input[name="honeypot"]').value;
            if (honeypot) {
                e.preventDefault();
                return;
            }
            
            // Validation
            if (name.length < 2) {
                alert('Please enter your full name');
                e.preventDefault();
                return;
            }
            
            if (!/^[0-9]{10}$/.test(phone)) {
                alert('Please enter a valid 10-digit mobile number');
                e.preventDefault();
                return;
            }
            
            if (address.length < 10) {
                alert('Please enter your complete home address');
                e.preventDefault();
                return;
            }
            
            // Show success message
            document.getElementById('successMessage').style.display = 'block';
        });
    </script>
</body>
</html>