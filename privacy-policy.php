<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Ear Solutions</title>
  <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      /*background: #f4f8f5;*/
    }

    .contact-header {
      text-align: center;
      padding: 60px 20px 30px;
      background: #fff;
    }
    .contact-header h2 {
      font-size: 32px;
      font-weight: bold;
      color: #006400;
      margin-bottom: 15px;
    }
    .contact-header p {
      max-width: 750px;
      margin: 0 auto;
      font-size: 15px;
      line-height: 1.6;
      color: #444;
    }

    .contact-container {
      display: flex;
      justify-content: space-between;
      gap: 25px;
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
    }

    /* Map */
    .map-container {
      flex: 1;
    }
    .map-container iframe {
      width: 100%;
      height: 480px;
      border: none;
      border-radius: 12px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }

    /* Form */
    .form-container {
      flex: 1;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.1);
    }
    .form-container h3 {
      margin-bottom: 20px;
      color: #006400;
      font-size: 22px;
      border-left: 4px solid #FF7F2A;
      padding-left: 10px;
    }
    .form-container input,
    .form-container textarea {
      width: 100%;
      padding: 14px;
      margin-bottom: 18px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
      transition: 0.3s;
    }
    .form-container input:focus,
    .form-container textarea:focus {
      border-color: #FF7F2A;
      box-shadow: 0px 0px 5px rgba(255,127,42,0.5);
    }
    .form-container button {
      background: #FF7F2A;
      color: #fff;
      padding: 14px 22px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      width: 100%;
    }
    .form-container button:hover {
      background: #e66b15;
    }

    /* Info Boxes */
    .info-boxes {
      display: flex;
      justify-content: space-between;
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
      gap: 25px;
    }
    .info-box {
      flex: 1;
      background: #fff;
      padding: 30px 20px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .info-box:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 25px rgba(0,0,0,0.15);
    }
    .info-box i {
      font-size: 40px;
      color: #FF7F2A;
      margin-bottom: 15px;
    }
    .info-box h4 {
      color: #006400;
      margin-bottom: 10px;
      font-size: 18px;
    }
    .info-box p {
      font-size: 14px;
      color: #555;
      margin: 0;
      line-height: 1.5;
    }

    @media(max-width: 900px) {
      .contact-container {
        flex-direction: column;
      }
      .info-boxes {
        flex-direction: column;
      }
    }
    
    
    
    
        /* Footer */
        footer {
            background: #0a2540;
            color: #fff;
            margin-top: 64px
        }

        footer .top {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 20px
        }

        footer a {
            color: #d9e6f5;
            text-decoration: none
        }

        footer .bottom {
            border-top: 1px solid rgba(255, 255, 255, .15);
            margin-top: 18px;
            padding: 18px 0;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px
        }

        /* Floating WhatsApp */
        .wa {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 60
        }

        .wa a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #25D366;
            color: #fff;
            border-radius: 999px;
            padding: 12px 16px;
            font-weight: 800;
            box-shadow: 0 8px 28px rgba(37, 211, 102, .4)
        }

        /* Appointment Drawer */
        .drawer {
            position: fixed;
            inset: 0;
            background: rgba(3, 10, 22, .45);
            display: none;
            align-items: flex-end;
            justify-content: center;
            z-index: 70
        }

        .drawer.open {
            display: flex
        }

        .drawer .panel {
            background: #fff;
            width: 100%;
            max-width: 560px;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            padding: 22px 18px 18px
        }

        .form {
            display: grid;
            gap: 12px
        }

        .form input,
        .form select,
        .form textarea {
            padding: 12px 14px;
            border: 1px solid #e3edf8;
            border-radius: 12px;
            font: inherit
        }

        /* Responsiveness */
        @media (max-width: 1000px) {
            .hero-wrap {
                grid-template-columns: 1fr
            }

            /* .features {
                grid-template-columns: repeat(2, 1fr)
            } */

            .services {
                grid-template-columns: repeat(2, 1fr)
            }

            .products {
                grid-template-columns: repeat(2, 1fr)
            }

            .smart {
                grid-template-columns: 1fr
            }

            .locations {
                grid-template-columns: 1fr
            }

            .testi-grid {
                grid-template-columns: repeat(2, 1fr)
            }

            footer .top {
                grid-template-columns: 1fr 1fr
            }
        }

        @media (max-width: 720px) {
            .menu-btn {
                display: inline-flex;
                border: 1px solid #e3edf8;
                border-radius: 12px;
                padding: 10px
            }

    
    
    
  </style>
</head>
<body>
    
      <div id="header"></div>

 <script>
    fetch("header.html")
      .then(res => res.text())
      .then(data => document.getElementById("header").innerHTML = data);
  </script>

  <!-- Header -->
<!-- Header -->
<!-- Page Title Section -->
<!--<section class="page-title" style="background-image: url('assets/images/banner.jpg'); background-size: cover; background-position: center; padding: 100px 0; text-align: center; color: #fff;">-->
<!--  <div class="container">-->
<!--    <h1>Privacy Policy</h1>-->
<!--    <p>Last updated: <?php echo date("F j, Y"); ?></p>-->
<!--  </div>-->
<!--</section>-->

<!-- Privacy Policy Content -->
<section class="privacy-policy-section" style="padding:60px 0; background:#fff;">
  <div class="container">
    <h2>Introduction</h2>
    <p>Welcome to Elite Listen Hearing Aid Center. Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information when you visit our website, contact us, or use our services.</p>

    <h2>Information We Collect</h2>
    <p>We may collect personal information such as your name, phone number, email address, and any other details you provide through our contact forms or while booking appointments. We also collect non-personal data such as browser type, IP address, and pages visited for analytics purposes.</p>

    <h2>How We Use Your Information</h2>
    <ul>
      <li>To contact you in response to your inquiries or service requests.</li>
      <li>To schedule appointments and provide our hearing aid products and services.</li>
      <li>To improve our website, customer service, and user experience.</li>
      <li>To send updates or promotional materials (only if you opt-in).</li>
    </ul>

    <h2>Data Protection & Security</h2>
    <p>We take appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. Your data is securely stored and accessed only by authorized personnel.</p>

    <h2>Cookies Policy</h2>
    <p>Our website may use cookies to enhance your browsing experience. Cookies are small files stored on your device to help us understand user behavior and improve our site. You can choose to disable cookies through your browser settings.</p>

    <h2>Sharing of Information</h2>
    <p>We do not sell, trade, or rent users' personal information. We may share limited data only with trusted service providers who assist us in operating our website or servicing you, under strict confidentiality agreements.</p>

    <h2>Third-Party Links</h2>
    <p>Our website may contain links to external sites. Please note that we are not responsible for the privacy practices or content of such external websites.</p>

    <h2>Your Rights</h2>
    <p>You have the right to access, correct, or request deletion of your personal information at any time. For any privacy-related requests, please contact us using the details below.</p>

    <h2>Contact Us</h2>
    <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
    <ul style="list-style:none; padding-left:0;">
      <li><strong>Company:</strong> Elite Listen Hearing Aid Center</li>
      <li><strong>Phone:</strong> +91 8708186610</li>
      <li><strong>Email:</strong> info@elitelisten.in</li>
      <li><strong>Address:</strong> Shop No. 5, Sector 43, Gurugram, Haryana - 122002</li>
      <li><strong>Website:</strong> https://elitelisten.in</li>
    </ul>

    <h2>Updates to This Policy</h2>
    <p>Elite Listen Hearing Aid Center reserves the right to update or modify this Privacy Policy at any time. The revised version will be posted on this page with the updated date.</p>
  </div>
</section
  
  
    <footer>
        <div class="container section" style="padding-bottom:24px">
            <div class="top">
                <div>
                    <div class="logo" style="color:#fff"><img
                            src="/images/elitelistenmainlogo.png" width="36" height="36"
                            alt="logo"> EliteListen</div>
                    <p style="max-width:48ch;color:#bcd1ea;margin-top:10px">Premium hearing care with transparent
                        pricing, lifetime support, and clinics across India.</p>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
                        
                        <span class="tag tag-green">Govt. Registered</span>
                    </div>
                </div>
                <div>
                    <h4 style="color:#fff">Quick Links</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
                        <li><a href="How_it_Works.php">How It Works</a></li>
                        <li><a href="Free-PTA-Test.php">Free PTA Test</a></li>
                        <li><a href="contact_us.php">Contact Us</a></li>
                       
                    </ul>
                </div>
                <div>
                    <h4 style="color:#fff">Brands</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
                        <li><a href="signia_hearing_aids.php">Signia Hearing Aids</a></li>
                        <li><a href="phonak_hearing_aids.php">Phonak Hearing Aids</a></li>
                        <li><a href="resound_hearing_aids.php">Resound Hearing Aids</a></li>
                        <li><a href="starkey_hearing_aids.php">Starkey Hearing Aids</a></li>
                        <li><a href="oticon_hearing_aids.php">Oticon Hearing Aids</a></li>
                        <li><a href="bernafone_hearing_aids.php">Bernafon Hearing Aids</a></li>
                        
                    </ul>
                </div>
                <div id="contact">
                    <h4 style="color:#fff">Contact</h4>
                    <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
                        <li><a href="tel:+911234567890">+91 8800792198</a></li>
                        <li><a href="tel:+919911917723">+91 9911917723</a></li>
                        <li><a href="mailto:contact@elitelisten.com">contact@elitelisten.com</a></li>
                        
                    </ul>
                </div>
            </div>
            <div class="bottom">
                <small>© <span id="year"></span> EliteListen Hearing Care Pvt. Ltd. All rights reserved.</small>
                <small>Made with ❤ for better hearing.</small>
            </div>
        </div>
    </footer>

</body>
</html>
