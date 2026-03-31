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
   <!-- Google tag (GA4) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-M1BQ5FFS42"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-M1BQ5FFS42');
</script>
  
  <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "un8c60fdut");
</script>
  
  
</head>
<body>
    
      <div id="header"></div>

 <script>
    fetch("header.html")
      .then(res => res.text())
      .then(data => document.getElementById("header").innerHTML = data);
  </script>

 <!-- Header -->
<div class="contact-header text-center">
  <h2>Get In Touch</h2>
  <p>
    Get in touch with experts at <strong>EliteListen</strong> and find your ideal hearing machine. 
    Our audiologist will assist you in finding the perfect hearing solution to deal with your hearing issues. 
    Contact us for personalized assistance, pricing details, or to book a consultation.
  </p>
</div>

<!-- Contact Section -->
<div class="contact-container">

  <!-- LEFT: MAP -->
  <div class="map-container">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.6494758482954!2d77.09326349999999!3d28.459981100000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d1900633edba5%3A0x3dd247a60f195ff3!2sElite%20Listen!5e0!3m2!1sen!2sin!4v1755694727555!5m2!1sen!2sin"
      allowfullscreen
      loading="lazy">
    </iframe>
  </div>

  <!-- RIGHT: FORM -->
  <div class="form-container">
    <form id="contactForm">
      <input type="text" name="name" placeholder="Enter Your Name*" required>
      <input type="tel" name="phone" placeholder="Enter 10 digits mobile number*" pattern="[0-9]{10}" maxlength="10" required>
      <input type="email" name="email" placeholder="Enter Your Email*" required>
      <textarea name="message" rows="5" placeholder="Your Message"></textarea>
      
      <button type="submit">Send Message</button>
    </form>

    <!-- Thank You -->
    <p id="thankMsg">
      ✅ Thanks for contacting us! Our representative will call you soon.
    </p>
  </div>

</div>

<!-- Info Boxes -->
<div class="info-boxes">
  <div class="info-box">
    <i class="fa-solid fa-building"></i>
    <h4>Corporate Office</h4>
    <p>Ground Floor, 84P, opp. Huda Water Works,<br> Sector 43, Gurugram, Haryana 122002</p>
  </div>

  <div class="info-box">
    <i class="fa-solid fa-envelope"></i>
    <h4>Email Address</h4>
    <p>contact@elitelisten.com</p>
  </div>

  <div class="info-box">
    <i class="fa-solid fa-phone"></i>
    <h4>Get in Touch</h4>
    <p>+91 8800792198</p>
    <p>+91 9911917723</p>
  </div>
</div> 
  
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
                <small>© <span id="year"></span> EliteListen Hearing Care. All rights reserved.</small>
                <small>Made with ❤ for better hearing.</small>
            </div>
        </div>
    </footer>
    
    
    <!-- WhatsApp Chat Popup -->
<div id="wa-popup" style="position: fixed; bottom: 80px; right: 20px !important; left: auto !important; width: 300px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2); display: none; z-index: 9999; font-family: Arial, sans-serif;">
  <!-- Header -->
  <div style="background: #25D366; color: #fff; padding: 12px; border-radius: 10px 10px 0 0; display:flex; justify-content:space-between; align-items:center;">
    <strong>Elitelisten</strong>
    <span onclick="document.getElementById('wa-popup').style.display='none'" style="cursor:pointer;font-weight:bold;">✕</span>
  </div>

  <!-- Body -->
  <div style="padding: 15px; font-size: 14px; color: #333;">
    👋 Hi there! <br> May I know what are you looking for?
    <div style="margin-top: 12px; display:flex; flex-direction:column; gap:8px;">
      <a href="https://wa.me/918800792198?text=I%20am%20looking%20for%20Hearing%20Aid%20Price" target="_blank" style="background:#f1f1f1; padding:10px; border-radius:6px; text-decoration:none; color:#333;">💰 Hearing Aid Price</a>
      <a href="https://wa.me/918800792198?text=I%20want%20to%20Book%20an%20Appointment" target="_blank" style="background:#f1f1f1; padding:10px; border-radius:6px; text-decoration:none; color:#333;">📅 Book an Appointment</a>
      <a href="https://wa.me/918800792198?text=Connect%20me%20to%20an%20Agent" target="_blank" style="background:#f1f1f1; padding:10px; border-radius:6px; text-decoration:none; color:#333;">👨‍💼 Connect to an Agent</a>
    </div>
  </div>
</div>

<!-- Floating WhatsApp Icon (Right Side) -->
<div class="wa-fab" style="position:fixed; bottom:20px; right:20px !important; left:auto !important; z-index:9999;">
  <a href="javascript:void(0);" onclick="document.getElementById('wa-popup').style.display='block'">
    <img src="https://cdn-icons-png.flaticon.com/512/124/124034.png" alt="WhatsApp" style="width:50px;height:50px;">
  </a>
</div>



<!-- Script to auto open popup on page load -->
<script>
  window.addEventListener("load", function(){
    setTimeout(() => {
      document.getElementById("wa-popup").style.display = "block";
    }, 2000); // 2 sec delay after page load
  });
  
  
  
  /* smooth scroll for CTA anchors */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click', (e)=>{
    const target = document.querySelector(a.getAttribute('href'));
    if(target){ e.preventDefault(); target.scrollIntoView({behavior:'smooth', block:'center'}); }
  });
});
  
</script>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  // Get form values
  let name = this.name.value;
  let phone = this.phone.value;
  let email = this.email.value;
  let message = this.message.value;

  // Create WhatsApp message
  let whatsappMessage = `New Lead from Website:%0A
Name: ${name}%0A
Phone: ${phone}%0A
Email: ${email}%0A
Message: ${message}`;

  // Your WhatsApp number
  let whatsappNumber = "918800792198";

  // Show thank you message
  document.getElementById("thankMsg").style.display = "block";

  // Reset form
  this.reset();

  // Redirect to WhatsApp after 1 sec
  setTimeout(function() {
    window.open(`https://wa.me/${whatsappNumber}?text=${whatsappMessage}`, "_blank");
  }, 1000);
});
</script>

</body>
</html>
