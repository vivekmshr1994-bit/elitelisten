<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IIC Hearing Aids | EliteListen</title>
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
<!-- Hero -->
<section class="hero text-center text-white">
<div class="container">

<h1>IIC Hearing Aids in Gurgaon – Invisible Hearing Aids by EliteListen</h1>

<p class="mt-3">
Looking for the most invisible hearing aid? EliteListen offers advanced 
<strong>IIC (Invisible-in-Canal) hearing aids</strong> designed for comfort,
clear speech and discreet everyday hearing support.
</p>

<div class="mt-4 d-flex flex-wrap justify-content-center gap-3">

<a href="tel:+918800792198" 
class="btn btn-lg btn-orange">
<i class="bi bi-telephone"></i> Call Now
</a>

<a href="https://wa.me/918800792198?text=Hello%20EliteListen%20I%20want%20to%20book%20a%20free%20hearing%20test"
class="btn btn-lg"
style="border:2px solid #FF7F2A;color:#FF7F2A;background:transparent;">
<i class="bi bi-whatsapp"></i> WhatsApp
</a>

</div>

</div>
</section>

<!-- About -->
<section class="container py-5">

<div class="row align-items-center">

<div class="col-lg-6">

<h2 class="section-title" style="color:#FF7F2A;">
What are IIC Hearing Aids?
</h2>

<p>
<strong>IIC hearing aids (Invisible-in-Canal)</strong> are the smallest and 
most discreet hearing aids available today. These devices sit deep inside the 
ear canal, making them almost completely invisible when worn.
</p>

<p>
At <strong>EliteListen Hearing Aid Clinic</strong>, our audiologists provide 
custom-fitted IIC hearing aids designed for comfort, natural sound quality 
and everyday listening support.
</p>

<p>
These hearing aids are ideal for people with <strong>mild to moderate hearing loss</strong> 
who want a discreet hearing solution without visible devices behind the ear.
</p>

<p>
Advanced features in modern IIC hearing aids include noise reduction,
feedback suppression and clear speech processing for quiet environments.
</p>

</div>

<div class="col-lg-6">

<img 
src="/images/2.-Completely-In-Canal-CIC-2-768x770.jpg"
loading="lazy"
class="img-fluid rounded shadow"
alt="Invisible IIC Hearing Aid Example">

</div>

</div>

</section>


aqwq<!-- Symptoms of Hearing Loss -->
<section class="py-5 bg-light">
<div class="container">

<h2 class="text-center mb-4" style="color:#FF7F2A;font-weight:700;">
Signs You May Need a Hearing Test
</h2>

<p class="text-center text-muted mb-5">
If you are experiencing the following symptoms, it may be time to schedule a professional hearing test with an audiologist.
Early diagnosis can help you choose the right hearing aid and improve your quality of life.
</p>

<div class="row text-center g-4">

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Difficulty Understanding Speech</h5>
<p class="text-muted">
You frequently ask people to repeat themselves, especially in noisy environments like restaurants or family gatherings.
</p>
</div>
</div>

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Increasing TV Volume</h5>
<p class="text-muted">
Family members complain that your television volume is too loud compared to normal listening levels.
</p>
</div>
</div>

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Trouble Hearing on Phone Calls</h5>
<p class="text-muted">
You struggle to clearly hear conversations during phone calls even when the volume is high.
</p>
</div>
</div>

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Missing Everyday Sounds</h5>
<p class="text-muted">
Sounds like doorbells, alarms, or birds may become difficult to hear.
</p>
</div>
</div>

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Ringing in the Ears</h5>
<p class="text-muted">
Persistent ringing or buzzing in the ears (tinnitus) may indicate hearing problems.
</p>
</div>
</div>

<div class="col-md-4">
<div class="p-4 bg-white shadow-sm rounded">
<h5>Avoiding Conversations</h5>
<p class="text-muted">
You may start avoiding social situations because conversations become difficult to follow.
</p>
</div>
</div>

</div>


<div class="text-center mt-5">

<a href="tel:8800792198"
class="btn btn-lg me-2"
style="background:#FF7F2A;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
📞 Call for Hearing Test
</a>

<a href="https://wa.me/918800792198"
target="_blank"
class="btn btn-lg"
style="background:#25D366;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
💬 WhatsApp Audiologist
</a>

</div>

</div>
</section>

<!-- More Hearing Aid Brands -->
<section class="container py-5">

<h2 class="text-center mb-4" style="color:#FF7F2A;">
Top Hearing Aid Brands Available at EliteListen
</h2>

<div class="row g-4">


<!-- MODELS -->
<section id="models" class="container py-5">

<h2 class="section-title text-center mb-4"
style="color:#FF7F2A;font-size:1.8rem;">
Best Invisible IIC Hearing Aid Brands
</h2>

<div class="row g-4 justify-content-center">

<!-- Signia -->
<div class="col-6 col-md-3">
<a href="signia_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center"
style="border-radius:12px">

<img src="/images/signialogo.png"
loading="lazy"
class="card-img-top p-4"
alt="Signia Hearing Aids">

<div class="card-body">
<h6 class="fw-bold mb-1">Signia IIC Hearing Aids</h6>
<p class="text-muted small">
AI Processing • Natural Sound
</p>
</div>

</div>

</a>
</div>

<!-- Phonak -->
<div class="col-6 col-md-3">
<a href="phonak_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center"
style="border-radius:12px">

<img src="/images/Phonakcomanylogo.jpg"
loading="lazy"
class="card-img-top p-4"
alt="Phonak IIC Hearing Aids">

<div class="card-body">
<h6 class="fw-bold mb-1">Phonak IIC Hearing Aids</h6>
<p class="text-muted small">
Clear Speech • Noise Reduction
</p>
</div>

</div>

</a>
</div>

<!-- Widex -->
<div class="col-6 col-md-3">
<a href="widex_hearing_aids.php" class="text-decoration-none text-dark">
<div class="card shadow-sm border-0 h-100 text-center">
<img src="/images/widex-logo.png" loading="lazy" class="card-img-top p-4" alt="Widex Hearing Aids">
<div class="card-body">
<h6 class="fw-bold mb-1">Widex Hearing Aids</h6>
<p class="text-muted small">PureSound Technology • Natural Audio</p>
</div>
</div>
</a>
</div>

<!-- Starkey -->
<div class="col-6 col-md-3">
<a href="starkey_hearing_aids.php" class="text-decoration-none text-dark">
<div class="card shadow-sm border-0 h-100 text-center">
<img src="/images/starkey-logo.png" loading="lazy" class="card-img-top p-4" alt="Starkey Hearing Aids">
<div class="card-body">
<h6 class="fw-bold mb-1">Starkey Hearing Aids</h6>
<p class="text-muted small">AI Technology • Health Tracking</p>
</div>
</div>
</a>
</div>

<!-- ReSound -->
<div class="col-6 col-md-3">
<a href="resound_hearing_aids.php" class="text-decoration-none text-dark">
<div class="card shadow-sm border-0 h-100 text-center">
<img src="/images/resound-logo.png" loading="lazy" class="card-img-top p-4" alt="ReSound Hearing Aids">
<div class="card-body">
<h6 class="fw-bold mb-1">ReSound Hearing Aids</h6>
<p class="text-muted small">Smart App Control • Clear Speech</p>
</div>
</div>
</a>
</div>

<!-- Bernafon -->
<div class="col-6 col-md-3">
<a href="bernafon_hearing_aids.php" class="text-decoration-none text-dark">
<div class="card shadow-sm border-0 h-100 text-center">
<img src="/images/bernafon-logo.png" loading="lazy" class="card-img-top p-4" alt="Bernafon Hearing Aids">
<div class="card-body">
<h6 class="fw-bold mb-1">Bernafon Hearing Aids</h6>
<p class="text-muted small">Hybrid Technology • Powerful Sound</p>
</div>
</div>
</a>
</div>

<!-- Unitron -->
<div class="col-6 col-md-3">
<a href="unitron_hearing_aids.php" class="text-decoration-none text-dark">
<div class="card shadow-sm border-0 h-100 text-center">
<img src="/images/unitron-logo.png" loading="lazy" class="card-img-top p-4" alt="Unitron Hearing Aids">
<div class="card-body">
<h6 class="fw-bold mb-1">Unitron Hearing Aids</h6>
<p class="text-muted small">Flexible Technology • Natural Sound</p>
</div>
</div>
</a>
</div>

</div>

</section>


<!-- CTA -->
<div class="container text-center mt-4">

<a href="tel:+918800792198"
class="btn btn-lg btn-custom-cta me-2">
<i class="bi bi-telephone"></i> Call Now
</a>

<a href="https://wa.me/918800792198?text=Hello%20EliteListen%20I%20want%20information%20about%20IIC%20hearing%20aids"
class="btn btn-lg btn-outline-custom">
<i class="bi bi-whatsapp"></i> WhatsApp
</a>

</div>
<!-- FAQ -->
<section class="py-5">
<div class="container">

<h2 class="section-title text-center" style="color:#FF7F2A;">
Frequently Asked Questions About IIC Hearing Aids
</h2>

<div class="accordion mt-4" id="faqAccordion">

<!-- FAQ 1 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading1">
<button class="accordion-button"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq1"
aria-expanded="true"
aria-controls="faq1">

Are IIC hearing aids really invisible?

</button>
</h2>

<div id="faq1"
class="accordion-collapse collapse show"
aria-labelledby="heading1"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
Yes, IIC (Invisible-in-Canal) hearing aids sit deep inside the ear canal, making them the most invisible type of hearing aid available today.
</div>

</div>
</div>

<!-- FAQ 2 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading2">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq2"
aria-expanded="false"
aria-controls="faq2">

Who can use IIC hearing aids?

</button>
</h2>

<div id="faq2"
class="accordion-collapse collapse"
aria-labelledby="heading2"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
IIC hearing aids are suitable for people with mild to moderate hearing loss who want a completely invisible hearing solution.
</div>

</div>
</div>

<!-- FAQ 3 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading3">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq3"
aria-expanded="false"
aria-controls="faq3">

Do IIC hearing aids have Bluetooth connectivity?

</button>
</h2>

<div id="faq3"
class="accordion-collapse collapse"
aria-labelledby="heading3"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
Due to their extremely small size, most IIC hearing aids do not support full Bluetooth streaming features.
</div>

</div>
</div>

<!-- FAQ 4 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading4">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq4"
aria-expanded="false"
aria-controls="faq4">

How long does the battery last in IIC hearing aids?

</button>
</h2>

<div id="faq4"
class="accordion-collapse collapse"
aria-labelledby="heading4"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
IIC hearing aids typically use size-10 batteries that last around 3-5 days depending on usage.
</div>

</div>
</div>

<!-- FAQ 5 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading5">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq5"
aria-expanded="false"
aria-controls="faq5">

Are IIC hearing aids comfortable to wear?

</button>
</h2>

<div id="faq5"
class="accordion-collapse collapse"
aria-labelledby="heading5"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
Yes, IIC hearing aids are custom-made to fit deep inside the ear canal. Most users find them comfortable after a short adjustment period.
</div>

</div>
</div>

<!-- FAQ 6 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading6">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq6"
aria-expanded="false"
aria-controls="faq6">

Do IIC hearing aids require maintenance?

</button>
</h2>

<div id="faq6"
class="accordion-collapse collapse"
aria-labelledby="heading6"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
Yes, because IIC hearing aids sit deep in the ear canal they can be exposed to earwax and moisture, so regular cleaning and servicing are recommended.
</div>

</div>
</div>

<!-- FAQ 7 -->
<div class="accordion-item">
<h2 class="accordion-header" id="heading7">

<button class="accordion-button collapsed"
type="button"
data-bs-toggle="collapse"
data-bs-target="#faq7"
aria-expanded="false"
aria-controls="faq7">

What is the price range of IIC hearing aids?

</button>
</h2>

<div id="faq7"
class="accordion-collapse collapse"
aria-labelledby="heading7"
data-bs-parent="#faqAccordion">

<div class="accordion-body">
IIC hearing aids are usually premium devices because they are custom-made and designed to be completely invisible inside the ear canal.
</div>

</div>
</div>

</div>
</div>
</section>



<!-- FINAL CTA -->
<section class="py-5 text-center text-white" style="background:#006400;">
  <div class="container">
    <h2>Ready to Experience Better Hearing?</h2>
    <p>
      Visit <strong>EliteListen</strong> for a free hearing test and
      discover the best <strong>IIC hearing aids</strong> from top
      global brands.
    </p>

     <a href="https://wa.me/919818889604"
       class="btn btn-lg btn-light">
       WhatsApp Now
    </a>
  </div>
</section>


  <!-- Footer -->
  

    <footer>
        <div class="container section" style="padding-bottom:24px">
            <div class="top">
                <div>
                    <div class="logo" style="color:#fff"><img
                            src="/images/elitelistenmainlogo1.webp" width="36" height="36"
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
                        <li><a href="tel:+918800792198">+91 8800792198</a></li>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
