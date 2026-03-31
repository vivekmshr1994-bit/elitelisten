<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signia Hearing Aids - EliteListen | Best Hearing Aids in Gurgaon</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== EliteListen Color Scheme ===== */
        :root {
            --primary-blue: #1a5fb4;
            --secondary-blue: #2d7bd4;
            --dark-blue: #1a2b4a;
            --accent-yellow: #ffd43b;
            --accent-red: #ff6b6b;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --text-dark: #333333;
            --text-light: #666666;
            --white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--light-gray);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* ===== HEADER (Will be replaced with your header) ===== */
        .header-placeholder {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 20px 0;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        /* ===== MAIN CONTAINER ===== */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(rgba(26, 95, 180, 0.9), rgba(45, 123, 212, 0.95)), url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            margin: 20px auto 40px;
            padding: 60px 40px;
            color: var(--white);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        @media (max-width: 992px) {
            .hero-content {
                grid-template-columns: 1fr;
            }
        }

        .hero-text h1 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .badge i {
            color: var(--accent-yellow);
        }

        .hero-stats {
            display: flex;
            gap: 30px;
            margin-top: 30px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--accent-yellow);
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        /* ===== LEAD FORM ===== */
        .lead-form {
            background: var(--white);
            border-radius: 10px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-title {
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 25px;
            font-size: 24px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            border: 1px solid var(--medium-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(26, 95, 180, 0.1);
        }

        .submit-btn {
            background: linear-gradient(to right, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
            border: none;
            padding: 18px;
            width: 100%;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .submit-btn:hover {
            background: linear-gradient(to right, #1554a1, var(--primary-blue));
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(26, 95, 180, 0.3);
        }

        /* ===== BUTTONS STYLES ===== */
        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 30px 0;
            justify-content: center;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(to right, var(--primary-blue), var(--secondary-blue));
            color: var(--white);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #1554a1, var(--primary-blue));
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(26, 95, 180, 0.3);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-secondary:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(26, 95, 180, 0.2);
        }

        .btn-accent {
            background: linear-gradient(to right, #ff6b6b, #ff8e8e);
            color: var(--white);
        }

        .btn-accent:hover {
            background: linear-gradient(to right, #e05555, #ff6b6b);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(255, 107, 107, 0.3);
        }

        .btn-whatsapp {
            background: linear-gradient(to right, #25D366, #128C7E);
            color: var(--white);
        }

        .btn-whatsapp:hover {
            background: linear-gradient(to right, #1da851, #25D366);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(37, 211, 102, 0.3);
        }

        .btn-large {
            padding: 18px 35px;
            font-size: 18px;
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        /* ===== SECTIONS ===== */
        .section {
            background: var(--white);
            border-radius: 15px;
            padding: 50px 40px;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .section-title {
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 40px;
            font-size: 36px;
            font-weight: 700;
        }

        .section-subtitle {
            color: var(--secondary-blue);
            text-align: center;
            margin-bottom: 40px;
            font-size: 20px;
            font-weight: 600;
        }

        /* ===== PRODUCTS SECTION ===== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .product-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--medium-gray);
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-10px);
        }

        .product-header {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            color: var(--white);
            padding: 25px;
            text-align: center;
        }

        .product-header h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .product-price {
            font-size: 28px;
            font-weight: 700;
            color: var(--accent-yellow);
            margin-bottom: 5px;
        }

        .product-old-price {
            text-decoration: line-through;
            opacity: 0.7;
            font-size: 18px;
        }

        .product-body {
            padding: 25px;
        }

        .product-features {
            list-style: none;
            margin: 20px 0;
        }

        .product-features li {
            padding: 10px 0;
            border-bottom: 1px dashed #eee;
            display: flex;
            align-items: center;
        }

        .product-features li i {
            color: var(--primary-blue);
            margin-right: 10px;
            font-size: 14px;
        }

        .product-offer {
            background: var(--accent-red);
            color: var(--white);
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 700;
            display: inline-block;
            margin-top: 15px;
            font-size: 14px;
        }

        /* ===== FEATURES SECTION ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .feature-item {
            text-align: center;
            padding: 30px 20px;
            background: var(--light-gray);
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            background: var(--white);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            background: var(--white);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: var(--primary-blue);
            font-size: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .feature-item h4 {
            color: var(--primary-blue);
            margin-bottom: 15px;
            font-size: 20px;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            color: var(--white);
            border-radius: 15px;
            padding: 60px 40px;
            text-align: center;
            margin-bottom: 40px;
        }

        .cta-title {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-subtitle {
            font-size: 20px;
            opacity: 0.9;
            margin-bottom: 40px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== BRANDS SECTION ===== */
        .brands-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .brand-item {
            background: var(--white);
            padding: 25px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 18px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--medium-gray);
        }

        /* ===== FOOTER (Will be replaced with your footer) ===== */
        .footer-placeholder {
            background: var(--dark-blue);
            color: var(--white);
            padding: 30px 0;
            text-align: center;
            margin-top: 50px;
            font-size: 16px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 20px;
            }
            
            .hero-text h1 {
                font-size: 32px;
            }
            
            .section {
                padding: 40px 20px;
            }
            
            .section-title {
                font-size: 28px;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Your Header will be here -->
    <div class="header-placeholder">
        [YOUR WEBSITE HEADER WILL BE LINKED HERE]
    </div>

    <div class="main-container">
        <!-- HERO SECTION -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Signia Hearing Aids For Clear Hearing</h1>
                    <p>Book a Free Hearing Aid Trial with EliteListen - Gurgaon's Most Trusted Hearing Clinic</p>
                    
                    <div class="hero-badges">
                        <div class="badge">
                            <i class="fas fa-home"></i>
                            <span>Free Home Visit</span>
                        </div>
                        <div class="badge">
                            <i class="fas fa-rupee-sign"></i>
                            <span>0% EMI Options</span>
                        </div>
                        <div class="badge">
                            <i class="fas fa-hearing"></i>
                            <span>Free Hearing Aid Trial</span>
                        </div>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-value">4.9/5</div>
                            <div class="stat-label">875 reviews</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">9+</div>
                            <div class="stat-label">Years of experience</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">75+</div>
                            <div class="stat-label">Audiologists</div>
                        </div>
                    </div>
                    
                    <!-- BUTTONS SECTION -->
                    <div class="button-group">
                        <a href="#" class="btn btn-primary btn-large">
                            <i class="fas fa-download"></i> Download Price List
                        </a>
                        <a href="#" class="btn btn-secondary btn-large">
                            <i class="fas fa-calendar-check"></i> Book Free Test
                        </a>
                        <a href="https://wa.me/918800792198" target="_blank" class="btn btn-whatsapp btn-large">
                            <i class="fab fa-whatsapp"></i> WhatsApp Now
                        </a>
                    </div>
                </div>
                
                <div class="lead-form">
                    <h2 class="form-title">Get Free Consultation</h2>
                    
                    <form id="signiaLeadForm" method="POST" action="process-signia-lead.php">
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
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" class="form-control" placeholder="Enter your city" required>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-headset"></i> Get Free Consultation
                        </button>
                        
                        <p style="text-align: center; margin-top: 20px; color: var(--text-light); font-size: 14px;">
                            <i class="fas fa-shield-alt"></i> Your information is 100% secure & confidential
                        </p>
                    </form>
                </div>
            </div>
        </section>

        <!-- GRAB OFFERS SECTION -->
        <section class="section">
            <h2 class="section-title">GRAB OFFERS ON SIGNIA HEARING AIDS</h2>
            <p class="section-subtitle">Invisible | Rechargeable | Bluetooth Connectivity | Modern Technology</p>
            
            <div class="button-group">
                <a href="#" class="btn btn-accent btn-large">
                    <i class="fas fa-gift"></i> Save upto ₹31,000
                </a>
                <a href="#" class="btn btn-primary btn-large">
                    <i class="fas fa-phone-alt"></i> Call Now: 8800792198
                </a>
                <a href="https://wa.me/918800792198" target="_blank" class="btn btn-whatsapp btn-large">
                    <i class="fab fa-whatsapp"></i> WhatsApp Offer
                </a>
            </div>
            
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-bluetooth-b"></i>
                    </div>
                    <h4>Bluetooth Connectivity</h4>
                    <p>Connect with Android/iOS devices seamlessly</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h4>Automatic Detection</h4>
                    <p>Smart situation detection for optimal hearing</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-eye-slash"></i>
                    </div>
                    <h4>Nearly Invisible</h4>
                    <p>Ready-to-wear hearing experience</p>
                </div>
            </div>
        </section>

        <!-- PRODUCTS SECTION -->
        <section class="section">
            <h2 class="section-title">Popular Signia Hearing Aids</h2>
            
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-header">
                        <h3>Signia Pure Charge & Go IX</h3>
                        <div class="product-price">From ₹67,990</div>
                        <div class="product-old-price">₹98,990</div>
                    </div>
                    <div class="product-body">
                        <ul class="product-features">
                            <li><i class="fas fa-check"></i> Deep neural network</li>
                            <li><i class="fas fa-check"></i> 360° awareness</li>
                            <li><i class="fas fa-check"></i> Tinnitus relief</li>
                            <li><i class="fas fa-check"></i> AI Enabled</li>
                            <li><i class="fas fa-check"></i> Rechargeable</li>
                        </ul>
                        <div class="button-group" style="margin: 20px 0 0;">
                            <a href="#" class="btn btn-primary btn-block">
                                <i class="fas fa-shopping-cart"></i> Get Offer
                            </a>
                        </div>
                        <div class="product-offer">Save ₹31,000</div>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-header">
                        <h3>Signia Styletto X Series</h3>
                        <div class="product-price">From ₹89,990</div>
                        <div class="product-old-price">₹1,20,990</div>
                    </div>
                    <div class="product-body">
                        <ul class="product-features">
                            <li><i class="fas fa-check"></i> Pure in design</li>
                            <li><i class="fas fa-check"></i> On-the-go charging</li>
                            <li><i class="fas fa-check"></i> Qi wireless technology</li>
                            <li><i class="fas fa-check"></i> Sophisticated form</li>
                            <li><i class="fas fa-check"></i> Bluetooth 5.0</li>
                        </ul>
                        <div class="button-group" style="margin: 20px 0 0;">
                            <a href="#" class="btn btn-primary btn-block">
                                <i class="fas fa-shopping-cart"></i> Get Offer
                            </a>
                        </div>
                        <div class="product-offer">Limited Time Offer</div>
                    </div>
                </div>
                
                <div class="product-card">
                    <div class="product-header">
                        <h3>Signia Motion X</h3>
                        <div class="product-price">From ₹54,990</div>
                        <div class="product-old-price">₹75,990</div>
                    </div>
                    <div class="product-body">
                        <ul class="product-features">
                            <li><i class="fas fa-check"></i> Automatic situation detection</li>
                            <li><i class="fas fa-check"></i> High definition sound</li>
                            <li><i class="fas fa-check"></i> Ready-to-wear experience</li>
                            <li><i class="fas fa-check"></i> Rechargeable</li>
                            <li><i class="fas fa-check"></i> Noise cancellation</li>
                        </ul>
                        <div class="button-group" style="margin: 20px 0 0;">
                            <a href="#" class="btn btn-primary btn-block">
                                <i class="fas fa-shopping-cart"></i> Get Offer
                            </a>
                        </div>
                        <div class="product-offer">Save ₹21,000</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="cta-section">
            <h2 class="cta-title">Get FREE Signia Hearing Aid Trial</h2>
            <p class="cta-subtitle">Experience the difference with India's most advanced hearing aids. Try before you buy with our risk-free trial.</p>
            
            <div class="button-group">
                <a href="#" class="btn btn-accent btn-large">
                    <i class="fas fa-headphones"></i> Book Free Trial
                </a>
                <a href="tel:+918800792198" class="btn btn-secondary btn-large">
                    <i class="fas fa-phone"></i> Call: 8800792198
                </a>
            </div>
        </section>

        <!-- BRANDS SECTION -->
        <section class="brands-section">
            <h2 class="section-title">We Partner with Leading Brands</h2>
            <div class="brands-grid">
                <div class="brand-item">SIGNIA</div>
                <div class="brand-item">PHONAK</div>
                <div class="brand-item">OTICON</div>
                <div class="brand-item">WIDEX</div>
                <div class="brand-item">RESOUND</div>
                <div class="brand-item">STARKEY</div>
            </div>
        </section>

        <!-- APPOINTMENT SECTION -->
        <section class="section">
            <h2 class="section-title">Book an Appointment</h2>
            <p class="section-subtitle" style="margin-bottom: 30px;">Available in all major cities: Delhi, Noida, Gurgaon, Ghaziabad, Kolkata, Mumbai, Bangalore, Hyderabad, Chennai, Pune, and more</p>
            
            <div class="button-group">
                <a href="#" class="btn btn-primary btn-large">
                    <i class="fas fa-clinic-medical"></i> Visit Our Clinic
                </a>
                <a href="#" class="btn btn-secondary btn-large">
                    <i class="fas fa-home"></i> Home Visit Available
                </a>
                <a href="#" class="btn btn-accent btn-large">
                    <i class="fas fa-download"></i> Download Brochure
                </a>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <h3 style="color: var(--primary-blue); margin-bottom: 20px;">WE HAVE SIGNIA HEARING AID MACHINE FOR EVERYONE</h3>
                <div class="button-group">
                    <a href="#" class="btn btn-secondary">
                        <i class="fas fa-ear"></i> For Tinnitus
                    </a>
                    <a href="#" class="btn btn-secondary">
                        <i class="fas fa-briefcase"></i> For Working Professionals
                    </a>
                    <a href="#" class="btn btn-secondary">
                        <i class="fas fa-volume-up"></i> High Power & Sound Clarity
                    </a>
                    <a href="#" class="btn btn-secondary">
                        <i class="fas fa-rupee-sign"></i> Starting at ₹24,999
                    </a>
                </div>
            </div>
        </section>
    </div>

    <!-- Your Footer will be here -->
    <div class="footer-placeholder">
        [YOUR WEBSITE FOOTER WILL BE LINKED HERE]
    </div>

    <script>
        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
        
        // Form validation
        document.getElementById('signiaLeadForm').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const city = document.getElementById('city').value.trim();
            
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
            
            if (city.length < 2) {
                alert('Please enter your city');
                e.preventDefault();
                return;
            }
            
            // Form submission will be handled by your existing process-signia-lead.php
        });
        
        // Track button clicks
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function() {
                const buttonText = this.textContent.trim();
                console.log('Button clicked:', buttonText);
                // You can add tracking code here
            });
        });
    </script>
</body>
</html>