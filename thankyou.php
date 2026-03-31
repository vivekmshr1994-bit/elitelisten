<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thank You - EliteListen</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .thankyou-section {
      text-align: center;
      padding: 60px 20px;
      background: #f9f9f9;
    }
    .thankyou-section h1 {
      color: #006400;
      font-size: 40px;
      font-weight: 700;
    }
    .thankyou-section p {
      font-size: 18px;
      color: #333;
      margin-bottom: 40px;
    }
    .thankyou-cards {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }
    .thankyou-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 30px;
      text-align: center;
      flex: 1;
      min-width: 280px;
      max-width: 400px;
    }
    .thankyou-card img {
      width: 80px;
      height: 80px;
      object-fit: contain;
      margin-bottom: 20px;
    }
    .call-now {
      font-size: 22px;
      font-weight: bold;
      margin-top: 10px;
    }
    .call-now a {
      display: block;
      font-size: 20px;
      color: #006400;
      font-weight: bold;
      text-decoration: none;
      margin-top: 5px;
    }
    .call-now a:hover {
      color: #FF7F2A;
    }
    .download-btn {
      display: inline-block;
      margin-top: 15px;
      background: #FF7F2A;
      color: #fff;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }
    .download-btn:hover {
      background: #006400;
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

  <!-- Header will load here -->
  <div id="header"></div>
  <script>
    fetch("header.html")
      .then(res => res.text())
      .then(data => document.getElementById("header").innerHTML = data);
  </script>

  <style>

/* Thank You Section */

.thankyou-section{
    text-align:center;
    padding:90px 20px;
    background:linear-gradient(135deg,#f7fafc,#eef4ff);
    font-family:'Segoe UI',sans-serif;
}

/* Title */

.thankyou-section h1{
    font-size:44px;
    font-weight:700;
    color:#0f2b46;
    margin-bottom:12px;
}

/* Subtitle */

.thankyou-section p{
    font-size:18px;
    color:#555;
    margin-bottom:45px;
}

/* Card container */

.thankyou-cards{
    display:flex;
    justify-content:center;
}

/* Premium Card */

.thankyou-card{
    background:#fff;
    border-radius:18px;
    padding:40px 35px;
    width:320px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    transition:all .3s ease;
}

.thankyou-card:hover{
    transform:translateY(-8px);
    box-shadow:0 25px 45px rgba(0,0,0,0.15);
}

/* Icon */

.thankyou-card img{
    width:80px;
    margin-bottom:20px;
}

/* Card Title */

.thankyou-card h3{
    font-size:22px;
    font-weight:600;
    margin-bottom:18px;
    color:#1b2b45;
}

/* Call Button */

.call-now a{
    display:inline-block;
    padding:14px 26px;
    border-radius:10px;
    background:#1bbf6b;
    color:#fff;
    text-decoration:none;
    font-size:18px;
    font-weight:600;
    transition:.3s;
}

.call-now a:hover{
    background:#159956;
}

</style>


<!-- Thank You Section -->

<div class="thankyou-section">

<h1>👋 Thank You!</h1>

<p>A representative from <strong>Elite Listen</strong> will contact you shortly.</p>

<div class="thankyou-cards">

<div class="thankyou-card">

<img src="/images/elitelistenmainlogo.png" alt="Call Us">

<h3>Speak With Our Hearing Expert</h3>

<div class="call-now">
<a href="tel:+918800792198">📞 8800792198</a>
</div>

</div>

</div>

</div>
  <!-- Footer -->
  <footer>
    <div class="container section" style="padding-bottom:24px">
      <div class="top">
        <div>
          <div class="logo" style="color:#fff">
            <img src="/images/elitelistenmainlogo.png" width="36" height="36" alt="logo"> EliteListen
          </div>
          <p style="max-width:48ch;color:#bcd1ea;margin-top:10px">
            Premium hearing care with transparent pricing, lifetime support, and clinics across India.
          </p>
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
            <li><a href="bernafone_hearing_aids.php">Bernafone Hearing Aids</a></li>
          </ul>
        </div>
        <div id="contact">
          <h4 style="color:#fff">Contact</h4>
          <ul style="list-style:none;padding:0;margin:0;display:grid;gap:8px">
            <li><a href="tel:+918800792198">+91 8800792198</a></li>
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
<?php include 'lead-form.html'; ?>
 <script src="lead-form.js"></script>
  <script>
    document.getElementById("year").innerText = new Date().getFullYear();
  </script>


<!-- GA4 Global Site Tag -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-M1BQ5FFS42"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-M1BQ5FFS42'); // GA4 ID
</script>

<!-- Google Ads Global Site Tag -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-17581662571"></script>
<script>
  gtag('config', 'AW-17581662571'); // Google Ads ID
</script>

<!-- Fire GA4 Custom Event -->
<script>
  gtag('event', 'book_free_test', {
      event_category: 'lead',
      event_label: 'Free Hearing Test Booking',
      value: 1
  });
</script>


</body>
</html>
