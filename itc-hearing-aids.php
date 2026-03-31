<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITC Hearing Aids | EliteListen</title>
  <link rel="icon" type="image/x-icon" href="/images/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="style.css">
  <style>
    
    body {font-family: Arial, sans-serif;}
    .section-title {font-weight: 700; margin-bottom: 20px;}
    .icon-pill {
      width:70px; height:70px; border-radius:50%; background:#006400;
      display:flex; align-items:center; justify-content:center;
      color:#fff; font-size:28px;
    }
    .btn-orange {background:#FF7F2A; color:#fff;}
    .btn-orange:hover {background:#e96b12; color:#fff;}
    .hero {
      background:linear-gradient(rgba(0,100,0,0.85),rgba(0,100,0,0.85)),
      url('https://via.placeholder.com/1920x600?text=BTE+Hearing+Aids+Hero') center/cover no-repeat;
      padding:120px 0;
    }
    .hero h1 {font-size:2.8rem; font-weight:bold;}
    .hero p {font-size:1.2rem;}
    footer {background:#006400; color:#fff;}


/* Card side */
  .card-side{
    position: relative;
    background: #fff;
    border-radius: var(--card-radius);
    padding: 22px 30px;
    box-shadow: 0 8px 28px rgba(14,30,37,0.06);
    overflow: visible;
    transition: transform .22s ease, box-shadow .22s ease;
  }
  .card-side:hover{
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(14,30,37,0.12);
  }
  .card-side h5{ color: var(--brand-green); font-weight:700; }
  .card-side p{ margin-bottom:0; color:#465155; line-height:1.45; }

  /* side icon overlapping toward center */
  .side-icon{
    width:56px;
    height:56px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    background: var(--brand-green);
    color:#fff;
    box-shadow: 0 8px 20px rgba(0,100,0,0.16);
    font-size:18px;
    position:absolute;
    top:20px;
  }
  /* icons placed on inner edge of card */
  .side-icon-right{ right: -28px; }  /* left column icons — sit at right edge pointing to center */
  .side-icon-left{ left: -28px; }    /* right column icons — sit at left edge pointing to center */

  /* center circle */
  .center-circle{
    width: 320px;
    height: 320px;
    border-radius: 50%;
    background: linear-gradient(180deg, rgba(0,100,0,0.06), rgba(0,100,0,0.03));
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .center-image{
    width: 58%;
    height: auto;
    filter: drop-shadow(0 10px 30px rgba(0,0,0,0.12));
  }

  /* CTA buttons */
  .btn-custom-cta{
    background: var(--brand-green);
    color:#fff;
    border: 2px solid rgba(0,0,0,0.03);
    padding: 12px 24px;
    border-radius: 10px;
    font-weight:700;
  }
  .btn-custom-cta:hover{ background:#004d00; }

  .btn-outline-custom{
    background: transparent;
    color: var(--brand-orange);
    border: 2px solid var(--brand-orange);
    padding: 12px 24px;
    border-radius: 10px;
    font-weight:700;
  }
  .btn-outline-custom:hover{
    background: var(--brand-orange);
    color:#fff;
  }

  /* Responsive: stack on small screens */
  @media (max-width: 991.98px){
    .side-icon-right, .side-icon-left{ right: 18px; left: auto; position: relative; top:0; margin-bottom:12px; transform:none; }
    .card-side{ padding-left:20px; padding-right:20px; margin-top:12px; }
    .center-circle{ width: 240px; height:240px; margin: 22px auto; }
    .center-image{ width: 60%; }
    .row.align-items-center{gap:18px;}
    .col-md-4{display:flex;flex-direction:column;}
    .card-side.text-end{ text-align: left; } /* keep text readable */
  }

  /* small tweak for very small screens */
  @media (max-width: 575.98px){
    .center-circle{ width: 200px; height:200px; }
    .center-image{ width:65%; }
    .side-icon{ width:48px; height:48px; font-size:16px; right:12px; }
  }


  .btn-custom-cta {
    background-color: #FF7F2A;   /* Orange theme color */
    color: #fff;
    border-radius: 30px;
    padding: 12px 28px;
    font-weight: 600;
    transition: all 0.3s ease-in-out;
  }

  .btn-custom-cta:hover {
    background-color: #e76d1f;  /* Darker orange hover */
    color: #fff;
    transform: translateY(-2px);
  }

  .btn-outline-custom {
    border: 2px solid #003366;  /* Blue border */
    color: #003366;
    border-radius: 30px;
    padding: 12px 28px;
    font-weight: 600;
    transition: all 0.3s ease-in-out;
  }

  .btn-outline-custom:hover {
    background-color: #003366;  /* Fill blue on hover */
    color: #fff;
    transform: translateY(-2px);
  }

#models .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.15);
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

<!-- HERO -->
<section class="hero text-center text-white" style="background:#006400;">
  <div class="container">

    <h1>
      ITC Hearing Aids in India – Small, Discreet & Powerful
    </h1>

    <p class="mt-3">
      Discover <strong>ITC (In-the-Canal) hearing aids</strong> designed for 
      <strong>clear sound, comfortable fit, and low visibility</strong>. 
      Ideal for mild to moderate hearing loss with advanced features.
    </p>

    <div class="mt-4">

      <!-- Primary CTA -->
      <a href="https://wa.me/918800792198?text=Hi%20I%20want%20ITC%20hearing%20aid%20price"
         target="_blank"
         class="btn btn-lg me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Check Prices

      </a>

      <!-- Secondary CTA -->
      <a href="https://wa.me/918800792198?text=Hi%20I%20want%20to%20book%20a%20free%20ITC%20hearing%20test"
         target="_blank"
         class="btn btn-lg"
         style="background:#ffffff; color:#006400;">
         
        Book Free Trial

      </a>

    </div>

  </div>
</section>

<!-- About -->
<section class="container py-5">
  <div class="row align-items-center">

    <!-- TEXT -->
    <div class="col-lg-6">

      <h2 class="section-title" style="color:#FF7F2A;">
        What is an ITC Hearing Aid?
      </h2>

      <p>
        <strong>ITC (In-the-Canal) hearing aids</strong> are custom-made devices that fit 
        <strong>partly inside the ear canal</strong>, making them discreet yet easy to handle. 
        They are slightly larger than <strong>CIC and IIC models</strong>, allowing more features and better usability.
      </p>

      <p>
        These hearing aids are ideal for people with 
        <strong>mild to moderately severe hearing loss</strong>. 
        They offer <strong>clear sound quality, background noise reduction, and feedback control</strong> 
        for better everyday conversations.
      </p>

      <p>
        Due to their slightly larger size, ITC hearing aids can include 
        <strong>Bluetooth connectivity, directional microphones, and longer battery life</strong>, 
        making them a great balance between <strong>discreet design and advanced features</strong>.
      </p>

      <!-- CTA -->
      <a href="https://wa.me/918800792198?text=Hi%20I%20want%20to%20know%20about%20ITC%20hearing%20aids"
         target="_blank"
         class="btn mt-3"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Talk to Expert

      </a>

    </div>

    <!-- IMAGE -->
    <div class="col-lg-6">
      <img src="/images/itc-hearing-aid-500x500.webp"
           class="img-fluid rounded shadow"
           alt="ITC hearing aid in canal custom fit"
           loading="lazy"
           width="500"
           height="500">
    </div>

  </div>
</section>


<!-- Why Choose -->
<section class="py-5 bg-light">
  <div class="container">

    <!-- Heading -->
    <h2 class="section-title text-center" style="color:#FF7F2A;">
      Why Choose ITC Hearing Aids?
    </h2>

    <p class="text-center text-muted mt-2">
      <strong>ITC (In-the-Canal) hearing aids</strong> offer the perfect balance of 
      <strong>discreet design, advanced features, and powerful sound</strong>.
    </p>

    <div class="row text-center mt-4">

      <!-- 1 -->
      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-ear"></i></div>
        <h5 class="mt-3">Discreet & Natural Look</h5>
        <p>
          Fits partly inside the ear canal, making it less visible while maintaining a natural appearance.
        </p>
      </div>

      <!-- 2 -->
      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-gear"></i></div>
        <h5 class="mt-3">Advanced Smart Features</h5>
        <p>
          Enjoy <strong>Bluetooth connectivity, directional microphones, and app control</strong> for a smarter hearing experience.
        </p>
      </div>

      <!-- 3 -->
      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-soundwave"></i></div>
        <h5 class="mt-3">Clear & Natural Sound</h5>
        <p>
          Provides excellent speech clarity with <strong>noise reduction</strong> for better conversations in noisy environments.
        </p>
      </div>

      <!-- 4 -->
      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-battery-charging"></i></div>
        <h5 class="mt-3">Longer Battery Life</h5>
        <p>
          Larger size allows <strong>longer battery backup</strong> and availability of rechargeable options.
        </p>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-4">

      <a href="https://wa.me/918800792198?text=Hi%20I%20want%20ITC%20hearing%20aid%20details"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Get Expert Advice

      </a>

      <a href="https://wa.me/918800792198?text=ITC%20hearing%20aid%20price"
         target="_blank"
         class="btn"
         style="background:#ffffff; color:#006400; border:1px solid #006400;">
         
        Check Price

      </a>

    </div>

  </div>
</section>

<!-- ITC Brands -->
<section id="brand-cards" class="py-5 bg-light">
  <div class="container">

    <h2 class="text-center mb-4" style="color:#FF7F2A;">
      Top ITC Hearing Aid Brands in India
    </h2>

    <div class="row align-items-center gx-4">

      <!-- LEFT -->
      <div class="col-md-4">

        <div class="card-side mb-4">
          <h5>Phonak ITC</h5>
          <p class="text-muted small">
            Known for excellent speech clarity and strong performance in noisy environments.
          </p>
        </div>

        <div class="card-side mb-4">
          <h5>Oticon ITC</h5>
          <p class="text-muted small">
            Uses BrainHearing™ technology for more natural listening.
          </p>
        </div>

        <div class="card-side mb-4">
          <h5>Widex ITC</h5>
          <p class="text-muted small">
            Offers premium sound quality and great music experience.
          </p>
        </div>

      </div>

      <!-- IMAGE -->
      <div class="col-md-4 text-center">
        <img src="/images/ITC-Hearing-Aid.webp"
             alt="Best ITC hearing aids in India"
             class="img-fluid rounded shadow"
             loading="lazy">
      </div>

      <!-- RIGHT -->
      <div class="col-md-4 text-end">

        <div class="card-side mb-4">
          <h5>ReSound ITC</h5>
          <p class="text-muted small">
            Comfortable fit with strong Bluetooth streaming support.
          </p>
        </div>

        <div class="card-side mb-4">
          <h5>Starkey ITC</h5>
          <p class="text-muted small">
            Advanced sound processing with modern smart features.
          </p>
        </div>

        <div class="card-side mb-4">
          <h5>Signia ITC</h5>
          <p class="text-muted small">
            Focused on speech clarity with discreet design.
          </p>
        </div>

      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-4">

      <a href="https://wa.me/918800792198?text=ITC%20hearing%20aid%20price"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Check ITC Prices

      </a>

      <a href="https://wa.me/918800792198?text=Book%20ITC%20hearing%20test"
         target="_blank"
         class="btn"
         style="background:#ffffff; color:#006400; border:1px solid #006400;">
         
        Book Free Test

      </a>

    </div>

  </div>
</section>


<!-- Compare -->
<section class="py-5 bg-light">
  <div class="container">

    <!-- Heading -->
    <h2 class="text-center mb-2" style="color:#FF7F2A;">
      Compare ITC Hearing Aids (Top Models in India)
    </h2>

    <p class="text-center text-muted mb-4">
      Compare features, battery type, and connectivity of the best 
      <strong>ITC hearing aids in India</strong> to choose the right one for your needs.
    </p>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center align-middle">

        <thead style="background:#006400; color:#fff;">
          <tr>
            <th>Model</th>
            <th>Battery</th>
            <th>Connectivity</th>
            <th>Best For</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>

          <tr>
            <td><strong>Phonak Virto ITC</strong></td>
            <td>Disposable</td>
            <td>Compact (No Bluetooth)</td>
            <td>Discreet use with clear speech</td>
            <td>
              <a href="https://wa.me/918800792198?text=Phonak%20Virto%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Oticon Own ITC</strong></td>
            <td>Disposable</td>
            <td>BrainHearing™ tech</td>
            <td>Natural sound experience</td>
            <td>
              <a href="https://wa.me/918800792198?text=Oticon%20Own%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Widex Moment ITC</strong></td>
            <td>Disposable</td>
            <td>PureSound™ clarity</td>
            <td>Music & natural listening</td>
            <td>
              <a href="https://wa.me/918800792198?text=Widex%20Moment%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Starkey Evolv ITC</strong></td>
            <td>Disposable</td>
            <td>App control</td>
            <td>Speech clarity in noise</td>
            <td>
              <a href="https://wa.me/918800792198?text=Starkey%20Evolv%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Signia Insio ITC</strong></td>
            <td>Disposable</td>
            <td>App support (select models)</td>
            <td>Discreet everyday use</td>
            <td>
              <a href="https://wa.me/918800792198?text=Signia%20Insio%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>ReSound ITC</strong></td>
            <td>Disposable</td>
            <td>Remote control support</td>
            <td>Comfortable daily listening</td>
            <td>
              <a href="https://wa.me/918800792198?text=ReSound%20ITC%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

    <!-- CTA -->
    <div class="text-center mt-4">

      <a href="https://wa.me/918800792198?text=Help%20me%20choose%20ITC%20hearing%20aid"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Get Expert Advice

      </a>

      <a href="https://wa.me/918800792198?text=ITC%20hearing%20aid%20price%20range"
         target="_blank"
         class="btn"
         style="background:#ffffff; color:#006400; border:1px solid #006400;">
         
        Check Price Range

      </a>

    </div>

  </div>
</section>

<!-- FAQ -->
<section class="py-5">
  <div class="container">

    <h2 class="section-title text-center" style="color:#FF7F2A;">
      ITC Hearing Aids FAQs (Price, Features & Usage)
    </h2>

    <p class="text-center text-muted mt-2">
      Get answers about <strong>ITC (In-the-Canal) hearing aids</strong>, including price, comfort, battery life, and features.
    </p>

    <div class="accordion mt-4" id="faqAccordion">

      <!-- FAQ 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
            Are ITC hearing aids discreet?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, ITC hearing aids fit <strong>partly inside the ear canal</strong>, making them less visible than larger models like BTE.
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
            Who should use ITC hearing aids?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            ITC hearing aids are best for people with <strong>mild to moderately severe hearing loss</strong> 
            who want a balance between discreet design and useful features.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
            Do ITC hearing aids have Bluetooth?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Due to their compact size, most ITC hearing aids do not support full Bluetooth streaming, 
            but some models offer <strong>app-based controls and limited wireless features</strong>.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
            How long does the battery last in ITC hearing aids?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            ITC hearing aids typically use <strong>size 10 or size 312 batteries</strong>, lasting about 
            <strong>3–7 days</strong> depending on usage.
          </div>
        </div>
      </div>

      <!-- FAQ 5 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
            Are ITC hearing aids comfortable?
          </button>
        </h2>
        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, ITC devices are <strong>custom-made to fit your ear canal</strong>, providing a secure and comfortable fit 
            for daily use.
          </div>
        </div>
      </div>

      <!-- FAQ 6 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq6">
            Do ITC hearing aids need maintenance?
          </button>
        </h2>
        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, since they sit inside the ear, regular cleaning is required to prevent 
            <strong>wax and moisture buildup</strong>. Routine servicing improves performance and lifespan.
          </div>
        </div>
      </div>

      <!-- FAQ 7 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq7">
            What is the price of ITC hearing aids in India?
          </button>
        </h2>
        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            The <strong>ITC hearing aid price in India</strong> typically ranges from 
            <strong>₹25,000 to ₹2,50,000</strong>, depending on brand, features, and technology level.
          </div>
        </div>
      </div>

    </div>

    <!-- FAQ CTA -->
    <div class="text-center mt-4">
      <a href="https://wa.me/918800792198?text=Hi%20I%20have%20questions%20about%20ITC%20hearing%20aids"
         target="_blank"
         class="btn"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Ask Your Question on WhatsApp

      </a>
    </div>

  </div>
</section>


<!-- FINAL CTA -->
<section class="py-5 text-center text-white" style="background:#006400;">
  <div class="container">

    <h2>Book Your Free ITC Hearing Test Today</h2>

    <p>
      Try the latest <strong>ITC hearing aids</strong> with expert guidance and personalized fitting.
    </p>

    <a href="https://wa.me/918800792198?text=Book%20ITC%20hearing%20test"
       target="_blank"
       class="btn btn-lg"
       style="background:#FF7F2A; color:#fff;">
       
      <i class="fa-brands fa-whatsapp me-2"></i>
      Book Free Hearing Test

    </a>

  </div>
</section>

<!-- Footer -->
 <?php include 'lead-form.html'; ?>
<footer class="py-3 text-center">
  <p class="mb-0">© 2025 EliteListen | All Rights Reserved</p>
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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="lead-form.js"></script>

<style>
    /* Fixed Container */
    .elite-bottom-bar-fixed {
        position: fixed !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 60px !important;
        display: flex !important;
        z-index: 9999999 !important; /* Extremely high to stay on top */
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: 0 -3px 10px rgba(0,0,0,0.2);
        font-family: Arial, sans-serif;
    }

    /* Common Button Style */
    .elite-cta-item {
        flex: 1 !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
        color: #ffffff !important;
        font-weight: bold;
        font-size: 16px;
        text-transform: uppercase;
    }

    /* Left Side: WhatsApp (Green) */
    .bar-wa {
        background-color: #25D366 !important;
    }

    /* Right Side: Call (Blue) */
    .bar-ph {
        background-color: #007bff !important;
    }

    /* Icon spacing */
    .elite-cta-item span {
        margin-right: 8px;
        font-size: 22px;
    }

    /* Prevents the very bottom of your website from being hidden */
    body {
        padding-bottom: 60px !important;
    }
</style>

<div class="elite-bottom-bar-fixed">
    <a href="https://wa.me/918800792198" class="elite-cta-item bar-wa" target="_blank">
        <span>💬</span> WhatsApp
    </a>
    
    <a href="tel:+919911917723" class="elite-cta-item bar-ph">
        <span>📞</span> Call Now
    </a>
</div>


</body>
</html>
