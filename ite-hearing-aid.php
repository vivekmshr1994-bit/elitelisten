<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITE Hearing Aids | EliteListen</title>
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
      ITE Hearing Aids in India – Custom Fit, Powerful & Discreet
    </h1>

    <p class="mt-3">
      Looking for <strong>ITE (In-the-Ear) hearing aids</strong>? 
      Get a perfect custom-fit device with <strong>clear sound, noise reduction, and wireless connectivity</strong>. 
      Ideal for mild to severe hearing loss.
    </p>

    <div class="mt-4">

      <!-- Primary CTA -->
      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20ITE%20hearing%20aid%20price"
         target="_blank"
         class="btn btn-lg me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Check Prices

      </a>

      <!-- Secondary CTA -->
      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20to%20book%20a%20free%20ITE%20hearing%20test"
         target="_blank"
         class="btn btn-lg"
         style="background:#ffffff; color:#006400;">
         
        Book Free Hearing Test

      </a>

    </div>

  </div>
</section>


<!-- ABOUT -->
<section class="container py-5">
  <div class="row align-items-center">

    <!-- TEXT -->
    <div class="col-lg-6">

      <h2 class="section-title" style="color:#FF7F2A;">
        What is an ITE Hearing Aid?
      </h2>

      <p>
        <strong>ITE (In-the-Ear) hearing aids</strong> are custom-made devices that fit completely inside your outer ear. 
        They are designed specifically for your ear shape, offering a <strong>comfortable, secure, and discreet fit</strong>.
      </p>

      <p>
        These hearing aids provide <strong>clear sound quality, better speech understanding, and easy handling</strong>. 
        Modern ITE devices come with features like <strong>noise reduction, feedback cancellation, directional microphones, and Bluetooth connectivity</strong>.
      </p>

      <p>
        ITE hearing aids are ideal for people with <strong>mild to severe hearing loss</strong> who want a balance of 
        <strong>power, comfort, and visibility</strong>.
      </p>

      <!-- CTA -->
      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20to%20know%20about%20ITE%20hearing%20aids"
         target="_blank"
         class="btn mt-3"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Talk to Expert

      </a>

    </div>

    <!-- IMAGE -->
    <div class="col-lg-6">
      <img src="/images/In-the-Ear (ITE) Hearing Aids.webp"
           class="img-fluid rounded shadow"
           alt="ITE hearing aid custom fit in ear"
           loading="lazy">
    </div>

  </div>
</section>


<!-- Why Choose -->
<section class="py-5 bg-light">
  <div class="container">

    <h2 class="section-title text-center" style="color:#FF7F2A;">
      Why Choose ITE Hearing Aids in India?
    </h2>

    <p class="text-center mt-2 text-muted">
      Discover the benefits of <strong>ITE (In-the-Ear) hearing aids</strong> designed for 
      comfort, performance, and discreet everyday use.
    </p>

    <div class="row text-center mt-4">

      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-ear"></i></div>
        <h5 class="mt-3">Discreet & Invisible Fit</h5>
        <p>
          Fits completely inside the ear, offering a <strong>natural and nearly invisible look</strong>.
        </p>
      </div>

      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-circle-square"></i></div>
        <h5 class="mt-3">Custom-Made Comfort</h5>
        <p>
          Individually molded for your ear shape, ensuring <strong>secure fit and all-day comfort</strong>.
        </p>
      </div>

      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-soundwave"></i></div>
        <h5 class="mt-3">Clear & Natural Sound</h5>
        <p>
          Advanced technology delivers <strong>clear speech, noise reduction, and feedback control</strong>.
        </p>
      </div>

      <div class="col-md-3">
        <div class="icon-pill mx-auto"><i class="bi bi-bluetooth"></i></div>
        <h5 class="mt-3">Bluetooth Connectivity</h5>
        <p>
          Connect easily to smartphones for <strong>calls, music, and app control</strong>.
        </p>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-4">

      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20ITE%20hearing%20aid%20price%20details"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Check Prices

      </a>

      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20to%20book%20a%20free%20ITE%20hearing%20test"
         target="_blank"
         class="btn"
         style="background:#ffffff; color:#006400; border:1px solid #006400;">
         
        Book Free Hearing Test

      </a>

    </div>

  </div>
</section>

<!-- MODELS -->
<section id="models" class="container py-5">

  <h2 class="section-title text-center mb-3" style="color:#FF7F2A; font-size:1.8rem;">
    Best ITE Hearing Aids in India (Top Brands & Models)
  </h2>

  <p class="text-center text-muted mb-4">
    Explore the latest <strong>ITE (In-the-Ear) hearing aids</strong> from top brands with 
    advanced features like <strong>Bluetooth, noise reduction, and custom fit design</strong>.
  </p>

  <div class="row g-4 justify-content-center">

    <!-- Signia -->
    <div class="col-6 col-md-3">
      <a href="signia_hearing_aids.php" class="text-decoration-none text-dark">
        <div class="card shadow-sm border-0 h-100 text-center" style="transition: all 0.3s ease; border-radius:12px;">
          
          <img src="/images/signialogo.png"
               class="card-img-top p-4"
               alt="Signia ITE hearing aids India"
               style="max-height:80px; width:auto; margin:auto;"
               loading="lazy">

          <div class="card-body">
            <h6 class="fw-bold mb-1">Signia ITE</h6>
            <p class="text-muted small">Rechargeable • Bluetooth • AI Sound</p>
          </div>

        </div>
      </a>
    </div>

    <!-- Phonak -->
    <div class="col-6 col-md-3">
      <a href="phonak_hearing_aids.php" class="text-decoration-none text-dark">
        <div class="card shadow-sm border-0 h-100 text-center" style="transition: all 0.3s ease; border-radius:12px;">
          
          <img src="/images/Phonakcomanylogo.jpg"
               class="card-img-top p-4"
               alt="Phonak ITE hearing aids"
               style="max-height:80px; width:auto; margin:auto;"
               loading="lazy">

          <div class="card-body">
            <h6 class="fw-bold mb-1">Phonak ITE</h6>
            <p class="text-muted small">Clear Speech • Noise Reduction</p>
          </div>

        </div>
      </a>
    </div>

    <!-- Oticon -->
    <div class="col-6 col-md-3">
      <a href="oticon_hearing_aids.php" class="text-decoration-none text-dark">
        <div class="card shadow-sm border-0 h-100 text-center" style="transition: all 0.3s ease; border-radius:12px;">
          
          <img src="/images/oticon-logo-png_seeklogo-217595.png"
               class="card-img-top p-4"
               alt="Oticon ITE hearing aids India"
               style="max-height:80px; width:auto; margin:auto;"
               loading="lazy">

          <div class="card-body">
            <h6 class="fw-bold mb-1">Oticon ITE</h6>
            <p class="text-muted small">Powerful • Smart Connectivity</p>
          </div>

        </div>
      </a>
    </div>

    <!-- Bernafon -->
    <div class="col-6 col-md-3">
      <a href="bernafone_hearing_aids.php" class="text-decoration-none text-dark">
        <div class="card shadow-sm border-0 h-100 text-center" style="transition: all 0.3s ease; border-radius:12px;">
          
          <img src="/images/bernafon-hearing-aids-logo.png.webp"
               class="card-img-top p-4"
               alt="Bernafon ITE hearing aids"
               style="max-height:80px; width:auto; margin:auto;"
               loading="lazy">

          <div class="card-body">
            <h6 class="fw-bold mb-1">Bernafon ITE</h6>
            <p class="text-muted small">Long Battery • Comfortable Fit</p>
          </div>

        </div>
      </a>
    </div>

  </div>

  <!-- CTA -->
  <div class="text-center mt-5">

    <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20ITE%20hearing%20aid%20price"
       target="_blank"
       class="btn me-2"
       style="background:#FF7F2A; color:#fff;">
       
      <i class="fa-brands fa-whatsapp me-2"></i>
      Get Price

    </a>

    <a href="https://wa.me/918800792198?text=Hi%2C%20I%20need%20help%20choosing%20ITE%20hearing%20aid"
       target="_blank"
       class="btn"
       style="background:#ffffff; color:#006400; border:1px solid #006400;">
       
      Get Expert Advice

    </a>

  </div>

</section>


<!-- ITE Brands / Cards with center image -->
<section id="brand-cards" class="py-5">
  <div class="container">

    <!-- HEADING -->
    <h2 class="text-center mb-3" style="color:#FF7F2A;">
      Top ITE Hearing Aid Brands in India
    </h2>

    <p class="text-center text-muted mb-5">
      Explore the best <strong>ITE (In-the-Ear) hearing aids</strong> from leading global brands 
      known for <strong>sound quality, comfort, and advanced technology</strong>.
    </p>

    <div class="row align-items-center gx-4">

      <!-- LEFT STACK -->
      <div class="col-md-4 d-flex flex-column justify-content-center">

        <div class="card-side mb-4">
          <div class="side-icon side-icon-right"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">Phonak ITE</h5>
          <p class="mb-0 text-muted">
            Custom-fit ITE hearing aids with excellent speech clarity, even in noisy environments.
          </p>
        </div>

        <div class="card-side mb-4">
          <div class="side-icon side-icon-right"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">Oticon ITE</h5>
          <p class="mb-0 text-muted">
            Powered by BrainHearing™ technology for natural listening and smart connectivity.
          </p>
        </div>

        <div class="card-side mb-4">
          <div class="side-icon side-icon-right"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">Widex ITE</h5>
          <p class="mb-0 text-muted">
            Known for premium sound quality and excellent music experience in a compact design.
          </p>
        </div>

      </div>

      <!-- CENTER IMAGE -->
      <div class="col-md-4 text-center">
        <div class="center-circle mx-auto d-flex align-items-center justify-content-center shadow-sm">

          <img src="/images/ite-hearing-aids.webp"
               alt="ITE hearing aids custom fit in ear canal"
               class="img-fluid center-image"
               loading="lazy">

        </div>
      </div>

      <!-- RIGHT STACK -->
      <div class="col-md-4 d-flex flex-column justify-content-center">

        <div class="card-side mb-4 text-end">
          <div class="side-icon side-icon-left"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">ReSound ITE</h5>
          <p class="mb-0 text-muted">
            Comfortable listening with strong Bluetooth streaming and daily usability.
          </p>
        </div>

        <div class="card-side mb-4 text-end">
          <div class="side-icon side-icon-left"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">Starkey ITE</h5>
          <p class="mb-0 text-muted">
            Advanced hearing with added health tracking and smart features.
          </p>
        </div>

        <div class="card-side mb-4 text-end">
          <div class="side-icon side-icon-left"><i class="fa-solid fa-check"></i></div>
          <h5 class="mb-2">Signia ITE</h5>
          <p class="mb-0 text-muted">
            Augmented Focus™ technology for better speech clarity in noisy environments.
          </p>
        </div>

      </div>

    </div>

    <!-- CTA -->
    <div class="text-center mt-5">

      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20best%20ITE%20hearing%20aid%20recommendation"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Get Best Recommendation

      </a>

      <a href="https://wa.me/918800792198?text=Hi%2C%20I%20want%20ITE%20hearing%20aid%20price"
         target="_blank"
         class="btn"
         style="background:#ffffff; color:#006400; border:1px solid #006400;">
         
        Check Prices

      </a>

    </div>

  </div>
</section>



<section class="py-5 bg-light">
  <div class="container">

    <!-- HEADING -->
    <h2 class="text-center mb-2" style="color:#FF7F2A;">
      Compare ITE Hearing Aids (Top Brands in India)
    </h2>

    <p class="text-center text-muted mb-4">
      Compare features, battery type, and connectivity of the best 
      <strong>ITE hearing aids in India</strong> to find the perfect match.
    </p>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center align-middle">

        <thead style="background:#006400; color:#fff;">
          <tr>
            <th>Brand</th>
            <th>Battery</th>
            <th>Connectivity</th>
            <th>Best For</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>

          <tr>
            <td><strong>Phonak</strong></td>
            <td>Rechargeable & Disposable</td>
            <td>Bluetooth, App Control</td>
            <td>Clear speech in noisy environments</td>
            <td>
              <a href="https://wa.me/918800792198?text=Phonak%20ITE%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Widex</strong></td>
            <td>Rechargeable</td>
            <td>AI Sound, Bluetooth</td>
            <td>Music lovers & natural sound</td>
            <td>
              <a href="https://wa.me/918800792198?text=Widex%20ITE%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Oticon</strong></td>
            <td>Rechargeable & Disposable</td>
            <td>BrainHearing, App Control</td>
            <td>Comfort & balanced hearing</td>
            <td>
              <a href="https://wa.me/918800792198?text=Oticon%20ITE%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Starkey</strong></td>
            <td>Rechargeable</td>
            <td>Bluetooth, Health Tracking</td>
            <td>Active lifestyle users</td>
            <td>
              <a href="https://wa.me/918800792198?text=Starkey%20ITE%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>Signia</strong></td>
            <td>Rechargeable</td>
            <td>Augmented Focus, Bluetooth</td>
            <td>Speech clarity & discreet design</td>
            <td>
              <a href="https://wa.me/918800792198?text=Signia%20ITE%20price"
                 target="_blank"
                 class="btn btn-sm"
                 style="background:#FF7F2A; color:#fff;">
                Get Price
              </a>
            </td>
          </tr>

          <tr>
            <td><strong>ReSound</strong></td>
            <td>Rechargeable</td>
            <td>Hands-Free Calls, Bluetooth</td>
            <td>Streaming & daily use</td>
            <td>
              <a href="https://wa.me/918800792198?text=ReSound%20ITE%20price"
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

      <a href="https://wa.me/918800792198?text=Hi%20I%20need%20help%20choosing%20ITE%20hearing%20aid"
         target="_blank"
         class="btn me-2"
         style="background:#FF7F2A; color:#fff;">
         
        <i class="fa-brands fa-whatsapp me-2"></i>
        Get Expert Advice

      </a>

      <a href="https://wa.me/918800792198?text=ITE%20hearing%20aid%20price%20range"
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
      ITE Hearing Aids FAQs (Price, Features & Usage)
    </h2>

    <p class="text-center text-muted mt-2">
      Get answers about <strong>ITE hearing aids in India</strong>, including price, comfort, battery life, and connectivity.
    </p>

    <div class="accordion mt-4" id="faqAccordion">

      <!-- FAQ 1 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
            Are ITE hearing aids suitable for all types of hearing loss?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            ITE hearing aids are ideal for <strong>mild to severe hearing loss</strong>. 
            For profound hearing loss, more powerful options like BTE may be recommended.
          </div>
        </div>
      </div>

      <!-- FAQ 2 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
            Are ITE hearing aids visible?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            ITE hearing aids fit inside the <strong>outer ear (concha)</strong> and are less visible than BTE devices. 
            Smaller styles like CIC and IIC are even more discreet.
          </div>
        </div>
      </div>

      <!-- FAQ 3 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
            How long does the battery last in ITE hearing aids?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Disposable batteries typically last <strong>3–7 days</strong>, while rechargeable ITE hearing aids 
            can last <strong>18–24 hours per charge</strong>.
          </div>
        </div>
      </div>

      <!-- FAQ 4 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
            Can ITE hearing aids connect to mobile phones and TV?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, most modern ITE hearing aids support <strong>Bluetooth connectivity</strong> for streaming 
            calls, music, and TV audio directly.
          </div>
        </div>
      </div>

      <!-- FAQ 5 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
            Are ITE hearing aids comfortable for daily use?
          </button>
        </h2>
        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, ITE hearing aids are <strong>custom-molded</strong> to your ear, ensuring a secure and comfortable fit 
            for long hours of use.
          </div>
        </div>
      </div>

      <!-- FAQ 6 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq6">
            Do ITE hearing aids require maintenance?
          </button>
        </h2>
        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, since they sit inside the ear, regular cleaning is needed to prevent 
            <strong>wax and moisture buildup</strong>. Periodic servicing ensures long life.
          </div>
        </div>
      </div>

      <!-- FAQ 7 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq7">
            What is the price of ITE hearing aids in India?
          </button>
        </h2>
        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            The <strong>ITE hearing aid price in India</strong> ranges from 
            <strong>₹20,000 to ₹2,50,000</strong> depending on brand, features, and technology level.
          </div>
        </div>
      </div>

    </div>

    <!-- FAQ CTA -->
    <div class="text-center mt-4">
      <a href="https://wa.me/918800792198?text=Hi%20I%20have%20questions%20about%20ITE%20hearing%20aids"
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

    <h2>Book Your Free ITE Hearing Test Today</h2>

    <p>
      Try the latest <strong>ITE hearing aids</strong> with a free consultation and expert guidance.
    </p>

    <a href="https://wa.me/918800792198?text=Hi%20I%20want%20to%20book%20a%20free%20ITE%20hearing%20test"
       target="_blank"
       class="btn btn-lg"
       style="background:#FF7F2A; color:#fff;">
       
      <i class="fa-brands fa-whatsapp me-2"></i>
      Book Free Hearing Test

    </a>

  </div>
</section>  

<!-- Footer -->
  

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
    
     <?php include 'lead-form.html'; ?>
 <script src="lead-form.js"></script>
 
 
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
