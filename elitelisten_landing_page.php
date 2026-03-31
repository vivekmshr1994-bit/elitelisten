<?php
/*
  Elitelisten Landing Page (Single-file PHP)
  - Collects only Name + Phone (per your request)
  - Saves leads to leads.csv (in same folder) and sends an email (configure $adminEmail)
  - Adds simple server-side validation + honeypot for bots
  - Adds UTM capture (via JS) so you can attribute Google Ads campaigns
  - Styling uses Bootstrap CDN; primary brand colors: Green #006400 and Orange #FF7F2A
  IMPORTANT: Make sure this file's folder is writable by the webserver (for leads.csv)
*/

$adminEmail = 'you@yourdomain.com'; // <-- change this to your email
$saveToCSV = true; // set false if you don't want CSV
$csvFile = __DIR__ . '/leads.csv';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hp = $_POST['hp'] ?? '';
    // If honeypot filled, silently ignore (bot)
    if (!empty($hp)) {
        // do nothing
    } else {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $utm_source = trim($_POST['utm_source'] ?? '');
        $utm_medium = trim($_POST['utm_medium'] ?? '');
        $utm_campaign = trim($_POST['utm_campaign'] ?? '');

        // sanitize
        $name = filter_var($name, FILTER_SANITIZE_STRING);
        $phone_digits = preg_replace('/[^0-9+]/', '', $phone); // keep digits and plus

        if (strlen($name) < 2) {
            $errors[] = 'Please enter your name.';
        }
        // phone length check (India typical 10 digits) - len >= 7 to be lenient
        $digitsOnly = preg_replace('/\D+/', '', $phone_digits);
        if (strlen($digitsOnly) < 7) {
            $errors[] = 'Please enter a valid phone number.';
        }

        if (empty($errors)) {
            // Save lead to CSV
            if ($saveToCSV) {
                $row = [date('Y-m-d H:i:s'), $name, $phone_digits, $_SERVER['REMOTE_ADDR'], $utm_source, $utm_medium, $utm_campaign];
                $fp = fopen($csvFile, 'a');
                if ($fp) {
                    fputcsv($fp, $row);
                    fclose($fp);
                }
            }

            // Send email notification (optional)
            $subject = 'New Lead - EliteListen';
            $body = "New lead received:\nName: $name\nPhone: $phone_digits\nTime: " . date('Y-m-d H:i:s') . "\nUTM Source: $utm_source\nUTM Medium: $utm_medium\nUTM Campaign: $utm_campaign\n";
            @mail($adminEmail, $subject, $body);

            // redirect to thank-you (preferred for conversion tracking)
            header('Location: ' . $_SERVER['PHP_SELF'] . '?success=1');
            exit;
        }
    }
}

$showSuccess = isset($_GET['success']) && $_GET['success'] == '1';
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book Free Hearing Test - EliteListen</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--brand-green:#006400;--brand-orange:#FF7F2A}
    body{font-family: system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;}
    .hero{background: linear-gradient(180deg, rgba(0,100,0,0.04), rgba(255,127,42,0.02)); padding:60px 0}
    .brand-btn{background:var(--brand-orange); border:none; color:#fff}
    .brand-btn:hover{opacity:.95}
    .trust-badge{border-radius:6px; background:#fff; padding:12px; box-shadow:0 6px 18px rgba(2,2,2,0.05)}
    .sticky-cta{position:fixed; right:18px; bottom:18px; z-index:9999}
    .whatsapp-fab{position:fixed; left:18px; bottom:18px; z-index:9999}
    .no-nav{display:flex; align-items:center; justify-content:space-between; padding:16px 0}
    .input-lg{padding:12px 14px; font-size:1rem}
    .small-muted{font-size:.9rem;color:#6c757d}
    .feature-icon{font-size:22px; margin-right:10px}
    footer{padding:30px 0; background:#f8f9fa}
    @media (max-width:767px){ .hero{padding:30px 0} }
  </style>
  
  
  <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "un8c60fdut");
</script>
  
  
</head>
<body>

<div class="container">
  <header class="mt-3 mb-3 no-nav">
    <div style="display:flex; gap:12px; align-items:center">
      <img src="" alt="EliteListen" style="width:38px;height:38px;background:var(--brand-green); border-radius:6px; display:inline-block;"/>
      <strong style="color:var(--brand-green)">EliteListen</strong>
    </div>
    <div>
      <a href="tel:+911234567890" class="btn btn-outline-success btn-sm me-2">Call Now</a>
      <a href="#leadform" class="btn btn-sm brand-btn">Book Free Test</a>
    </div>
  </header>

  <section class="hero rounded-3">
    <div class="row align-items-center">
      <div class="col-md-7">
        <h1 style="color:var(--brand-green); font-weight:700">Book Free Hearing Test in Gurugram</h1>
        <p class="lead">Expert audiologists · Latest hearing aid technology · Free same-day trial</p>

        <ul class="list-unstyled mt-3">
          <li class="mb-2"><span class="feature-icon">✅</span><strong>Free</strong> clinical hearing test</li>
          <li class="mb-2"><span class="feature-icon">🎧</span> Personalized device recommendation</li>
          <li class="mb-2"><span class="feature-icon">🔧</span> On-site fitting & trial</li>
        </ul>

        <div class="mt-4 d-none d-md-block">
          <div class="row g-2">
            <div class="col-auto trust-badge">5k+ Happy Patients<br><small class="small-muted">Trusted Clinic</small></div>
            <div class="col-auto trust-badge">5.0★ Avg Rating<br><small class="small-muted">From real patients</small></div>
            <div class="col-auto trust-badge">24x7 Support<br><small class="small-muted">Call or WhatsApp</small></div>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="card shadow-sm p-3" id="leadform">
          <div class="card-body">
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
            <?php endif; ?>
            <?php if ($showSuccess): ?>
              <div class="alert alert-success"><strong>Thank you!</strong> We have received your request. Our team will call you shortly.</div>
              <p class="small-muted">Tip: add Google Ads conversion script on this page or track event.</p>
            <?php else: ?>
            <h5 class="mb-3">Quick Appointment</h5>
            <form method="post" novalidate id="leadForm">
              <div class="mb-2">
                <label class="form-label small-muted">Full Name</label>
                <input name="name" id="name" required class="form-control input-lg" placeholder="Enter full name">
              </div>
              <div class="mb-2">
                <label class="form-label small-muted">Phone Number</label>
                <input name="phone" id="phone" required class="form-control input-lg" placeholder="Mobile number" inputmode="tel">
              </div>

              <!-- Honeypot (hidden) -->
              <div style="display:none"><label>Leave blank</label><input name="hp" autocomplete="off"></div>

              <!-- UTM fields captured by JS -->
              <input type="hidden" name="utm_source" id="utm_source">
              <input type="hidden" name="utm_medium" id="utm_medium">
              <input type="hidden" name="utm_campaign" id="utm_campaign">

              <div class="d-grid mt-3">
                <button type="submit" class="btn brand-btn btn-lg">Book Free Test</button>
              </div>

              <p class="mt-2 small-muted mb-0">No obligations. We collect only name & phone to schedule your free test.</p>
            </form>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mt-4">
    <div class="row">
      <div class="col-md-4">
        <h5 style="color:var(--brand-green)">How it Works</h5>
        <ol>
          <li>Book free hearing test</li>
          <li>Meet our audiologist & test</li>
          <li>Get device demo & fitting</li>
        </ol>
      </div>
      <div class="col-md-8">
        <h5 style="color:var(--brand-green)">Why Choose EliteListen</h5>
        <div class="row">
          <div class="col-sm-6 mb-2">✅ Expert Audiologists</div>
          <div class="col-sm-6 mb-2">✅ Latest Hearing Aid Brands</div>
          <div class="col-sm-6 mb-2">✅ Transparent Pricing</div>
          <div class="col-sm-6 mb-2">✅ Fast Fitting & Support</div>
        </div>
      </div>
    </div>
  </section>

  <section class="mt-5 mb-4">
    <h5 style="color:var(--brand-green)">What Patients Say</h5>
    <div class="row g-3 mt-2">
      <div class="col-md-4"><div class="card p-3">"Great service, hearing test was quick and accurate."<br><small class="small-muted">- R. Sharma</small></div></div>
      <div class="col-md-4"><div class="card p-3">"Audiologist recommended the best device for my issue."<br><small class="small-muted">- S. Kaur</small></div></div>
      <div class="col-md-4"><div class="card p-3">"Easy fitting and follow-up support."<br><small class="small-muted">- M. Singh</small></div></div>
    </div>
  </section>

  <footer class="mt-5">
    <div class="row">
      <div class="col-md-8">
        <strong>EliteListen</strong><br>
        Address: Gurugram (Add your full address in footer)<br>
        Phone: <a href="tel:+911234567890">+91 12345 67890</a>
      </div>
      <div class="col-md-4 text-md-end small-muted">© <?php echo date('Y'); ?> EliteListen</div>
    </div>
  </footer>
</div>

<!-- Sticky CTA -->
<a href="#leadform" class="btn brand-btn sticky-cta">Book Free Test</a>

<!-- WhatsApp FAB (change number) -->
<a class="whatsapp-fab" href="https://wa.me/911234567890" target="_blank"><img src="https://cdn-icons-png.flaticon.com/512/124/124034.png" style="width:56px;height:56px;border-radius:50%;box-shadow:0 6px 18px rgba(0,0,0,0.12)"></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Capture UTM params and fill hidden fields
(function(){
  try{
    var params = new URLSearchParams(window.location.search);
    ['utm_source','utm_medium','utm_campaign'].forEach(function(k){
      var v = params.get(k) || '';
      var el = document.getElementById(k);
      if(el) el.value = v;
    });
  }catch(e){console.log(e)}
})();

// Simple client-side validation
document.getElementById('leadForm') && document.getElementById('leadForm').addEventListener('submit', function(e){
  var name = document.getElementById('name').value.trim();
  var phone = document.getElementById('phone').value.trim();
  if (name.length < 2) { alert('Please enter your full name'); e.preventDefault(); return false; }
  var digits = phone.replace(/\D/g, '');
  if (digits.length < 7) { alert('Please enter a valid phone number'); e.preventDefault(); return false; }
  // disable button to prevent double submits
  this.querySelector('button[type="submit"]').disabled = true;
});
</script>

<!-- Integration notes (place the Google Ads conversion script on the ?success=1 page or fire gtag event on form success) -->
</body>
</html>
