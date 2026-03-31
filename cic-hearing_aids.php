<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CIC Hearing Aids | EliteListen</title>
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

<style>

/* CTA Buttons */
.btn-orange{
background:#FF7F2A;
color:#fff;
border-radius:40px;
padding:14px 28px;
font-weight:600;
transition:all .3s ease;
}

.btn-orange:hover{
background:#e86816;
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.btn-outline-orange{
border:2px solid #FF7F2A;
color:#FF7F2A;
border-radius:40px;
padding:14px 28px;
font-weight:600;
transition:all .3s ease;
}

.btn-outline-orange:hover{
background:#FF7F2A;
color:#fff;
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

/* Feature Card Hover */
.feature-card{
transition:all .3s ease;
border-radius:14px;
}

.feature-card:hover{
transform:translateY(-8px);
box-shadow:0 15px 40px rgba(0,0,0,0.1);
}

/* Icon Circle */
.icon-pill{
font-size:32px;
color:#FF7F2A;
}

</style>


<!-- Hero -->
<section class="hero text-center text-white">
<div class="container">

<h1>CIC Hearing Aids – Powerful, Comfortable & Long-Lasting</h1>

<p class="mt-3">
EliteListen brings you advanced CIC hearing aids with superior clarity,
discreet design and comfortable all-day hearing support.
</p>

<div class="mt-4 d-flex justify-content-center flex-wrap gap-3">

<a href="tel:8800792198" class="btn btn-lg btn-orange">
📞 Call Now
</a>

<a href="https://wa.me/918800792198" target="_blank" class="btn btn-lg btn-outline-orange">
💬 WhatsApp
</a>

</div>

</div>
</section>



<!-- About -->
<section class="container py-5">
<div class="row align-items-center g-4">

<div class="col-lg-6">

<h2 class="section-title" style="color:#FF7F2A;">
What is a CIC Hearing Aid?
</h2>

<p>
CIC (Completely-in-Canal) hearing aids are among the smallest and most discreet hearing devices available.
They are custom made to fit deep inside your ear canal and remain nearly invisible.
</p>

<p>
EliteListen CIC hearing aids are ideal for people with mild to moderate hearing loss who prefer
a discreet solution with natural sound clarity and everyday comfort.
</p>

<p>
These devices provide noise reduction, feedback management and natural sound amplification.
However, because of their small size they generally do not include wireless connectivity features.
</p>

</div>


<div class="col-lg-6 text-center">

<img 
src="/images/Portable-Charger-Silk_with-Silk-ChGo-IX-out_LED-on_shadow_1000x1000.webp"
class="img-fluid rounded shadow"
alt="CIC hearing aid small invisible device"
loading="lazy"
width="600"
height="400">

</div>

</div>
</section>



<!-- Why Choose -->
<section class="py-5 bg-light">
<div class="container">

<h2 class="section-title text-center" style="color:#FF7F2A;">
Why Choose CIC Hearing Aids?
</h2>

<div class="row text-center mt-4 g-4">

<div class="col-md-3">
<div class="p-4 bg-white feature-card">

<div class="icon-pill mx-auto">
<i class="bi bi-eye-slash"></i>
</div>

<h5 class="mt-3">Nearly Invisible</h5>

<p>
Placed deep inside the ear canal making them almost impossible to notice.
</p>

</div>
</div>


<div class="col-md-3">
<div class="p-4 bg-white feature-card">

<div class="icon-pill mx-auto">
<i class="bi bi-ear"></i>
</div>

<h5 class="mt-3">Custom-Fit Design</h5>

<p>
Individually molded to your ear canal for maximum comfort.
</p>

</div>
</div>


<div class="col-md-3">
<div class="p-4 bg-white feature-card">

<div class="icon-pill mx-auto">
<i class="bi bi-soundwave"></i>
</div>

<h5 class="mt-3">Natural Sound</h5>

<p>
Clear sound with advanced noise reduction and feedback control.
</p>

</div>
</div>


<div class="col-md-3">
<div class="p-4 bg-white feature-card">

<div class="icon-pill mx-auto">
<i class="bi bi-battery-half"></i>
</div>

<h5 class="mt-3">Compact Size</h5>

<p>
Ultra small design that is lightweight and comfortable for daily use.
</p>

</div>
</div>

</div>

</div>
</section>

<style>

/* Conversion Section */
.cta-premium{
padding:70px 20px;
border-radius:18px;
background:#fff;
box-shadow:0 15px 40px rgba(0,0,0,0.08);
text-align:center;
}

/* CTA Buttons */

.btn-call{
background:#FF7F2A;
color:#fff;
padding:14px 32px;
border-radius:40px;
font-weight:600;
transition:all .3s ease;
}

.btn-call:hover{
background:#e86816;
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.btn-whatsapp{
border:2px solid #25D366;
color:#25D366;
padding:14px 32px;
border-radius:40px;
font-weight:600;
transition:all .3s ease;
}

.btn-whatsapp:hover{
background:#25D366;
color:#fff;
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* Trust Icons */

.trust-item{
font-weight:600;
color:#555;
}

.trust-item i{
color:#FF7F2A;
margin-right:8px;
}

</style>


<!-- PREMIUM CTA SECTION -->
<section class="container my-5">

<div class="cta-premium">

<h2 style="color:#FF7F2A;font-weight:700;">
Book Your Free Hearing Test Today
</h2>

<p style="max-width:650px;margin:auto;margin-top:10px;">
If you or your loved one is experiencing hearing difficulty, our certified audiologists at EliteListen
can help you find the best CIC hearing aid solution with a **free hearing consultation and trial**.
</p>


<!-- TRUST SIGNALS -->

<div class="row justify-content-center mt-4 g-3">

<div class="col-md-3 trust-item">
<i class="bi bi-check-circle"></i> Certified Audiologists
</div>

<div class="col-md-3 trust-item">
<i class="bi bi-check-circle"></i> Free Hearing Test
</div>

<div class="col-md-3 trust-item">
<i class="bi bi-check-circle"></i> Latest Digital Hearing Aids
</div>

<div class="col-md-3 trust-item">
<i class="bi bi-check-circle"></i> Lifetime Support
</div>

</div>


<!-- CTA BUTTONS -->

<div class="mt-4 d-flex justify-content-center flex-wrap gap-3">

<a href="tel:8800792198" class="btn btn-call">
📞 Call Now
</a>

<a href="https://wa.me/918800792198" target="_blank" class="btn btn-whatsapp">
💬 WhatsApp Expert
</a>

</div>

</div>

</section>


<style>

/* Card Hover Effect */
.model-card{
transition:all .3s ease;
border-radius:12px;
}

.model-card:hover{
transform:translateY(-6px);
box-shadow:0 12px 30px rgba(0,0,0,0.15);
}

</style>


<!-- MODELS -->
<section id="models" class="container py-5">

<h2 class="section-title text-center mb-4" style="color:#FF7F2A; font-size:1.8rem;">
Our Best-Selling CIC Hearing Aids
</h2>

<div class="row g-4 justify-content-center">

<!-- Signia -->
<div class="col-6 col-md-3">
<a href="signia_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center model-card">

<img src="/images/signialogo.png"
class="card-img-top p-4"
alt="Signia Insio CIC hearing aid"
style="max-height:80px;width:auto;margin:auto;"
loading="lazy">

<div class="card-body">

<h6 class="fw-bold mb-1">Signia Insio CIC</h6>

<p class="text-muted" style="font-size:0.9rem;">
Custom Fit • Natural Sound • Discreet
</p>

</div>
</div>

</a>
</div>



<!-- Phonak -->
<div class="col-6 col-md-3">
<a href="phonak_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center model-card">

<img src="/images/Phonakcomanylogo.jpg"
class="card-img-top p-4"
alt="Phonak Virto CIC hearing aid"
style="max-height:80px;width:auto;margin:auto;"
loading="lazy">

<div class="card-body">

<h6 class="fw-bold mb-1">Phonak Virto CIC</h6>

<p class="text-muted" style="font-size:0.9rem;">
Custom Shell • Noise Reduction • Clear Speech
</p>

</div>
</div>

</a>
</div>



<!-- Widex -->
<div class="col-6 col-md-3">
<a href="widex_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center model-card">

<img src="/images/widex-logo.png"
class="card-img-top p-4"
alt="Widex Moment CIC hearing aid"
style="max-height:80px;width:auto;margin:auto;"
loading="lazy">

<div class="card-body">

<h6 class="fw-bold mb-1">Widex Moment CIC</h6>

<p class="text-muted" style="font-size:0.9rem;">
PureSound Tech • Natural Listening
</p>

</div>
</div>

</a>
</div>



<!-- Starkey -->
<div class="col-6 col-md-3">
<a href="starkey_hearing_aids.php" class="text-decoration-none text-dark">

<div class="card shadow-sm border-0 h-100 text-center model-card">

<img src="/images/starkey-logo.png"
class="card-img-top p-4"
alt="Starkey Evolv CIC hearing aid"
style="max-height:80px;width:auto;margin:auto;"
loading="lazy">

<div class="card-body">

<h6 class="fw-bold mb-1">Starkey Evolv CIC</h6>

<p class="text-muted" style="font-size:0.9rem;">
AI Processing • Comfortable Fit
</p>

</div>
</div>

</a>
</div>

</div>
</section>

<style>

/* Side Cards */

.card-side{
position:relative;
padding:18px 22px;
background:#fff;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.05);
transition:all .3s ease;
}

.card-side:hover{
transform:translateY(-6px);
box-shadow:0 12px 30px rgba(0,0,0,0.12);
}


/* Icon */

.side-icon{
position:absolute;
top:18px;
width:30px;
height:30px;
border-radius:50%;
background:#FF7F2A;
color:#fff;
display:flex;
align-items:center;
justify-content:center;
font-size:13px;
}

.side-icon-right{
right:-15px;
}

.side-icon-left{
left:-15px;
}


/* Center Circle */

.center-circle{
width:260px;
height:260px;
border-radius:50%;
background:#fff;
padding:20px;
}

.center-image{
max-height:180px;
}


/* CTA Buttons */

.btn-custom-cta{
background:#FF7F2A;
color:#fff;
border-radius:40px;
padding:14px 30px;
font-weight:600;
transition:.3s;
}

.btn-custom-cta:hover{
background:#e76e1f;
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.btn-outline-custom{
border:2px solid #FF7F2A;
color:#FF7F2A;
border-radius:40px;
padding:14px 30px;
font-weight:600;
transition:.3s;
}

.btn-outline-custom:hover{
background:#FF7F2A;
color:#fff;
}


/* Mobile Fix */

@media(max-width:768px){

.center-circle{
width:200px;
height:200px;
margin:30px auto;
}

.side-icon-right,
.side-icon-left{
display:none;
}

}

</style>


<!-- CIC Brands / Cards with center image -->
<section id="brand-cards" class="py-5">

<div class="container">

<div class="row align-items-center gx-4">


<!-- LEFT STACK -->
<div class="col-md-4 d-flex flex-column justify-content-center">

<div class="card-side mb-4">

<div class="side-icon side-icon-right">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">Phonak CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
Phonak CIC hearing aids are virtually invisible and provide excellent speech clarity even in noisy environments.
Ideal for users looking for discreet custom hearing solutions.
</p>

</div>


<div class="card-side mb-4">

<div class="side-icon side-icon-right">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">Oticon CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
Oticon CIC devices use BrainHearing™ technology to deliver natural sound processing in an ultra-small design.
</p>

</div>


<div class="card-side mb-4">

<div class="side-icon side-icon-right">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">Widex CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
Widex CIC hearing aids deliver pure natural sound and comfortable fit, making them popular among first-time hearing aid users.
</p>

</div>

</div>



<!-- CENTER IMAGE -->

<div class="col-md-4 text-center">

<div class="center-circle mx-auto d-flex align-items-center justify-content-center shadow-sm">

<img 
src="/images/resound-key-3-cic-non-rechargeable-hearing-aid.webp"
alt="Completely in Canal CIC hearing aid invisible custom hearing device"
class="img-fluid center-image"
loading="lazy"
width="200"
height="200">

</div>

</div>



<!-- RIGHT STACK -->

<div class="col-md-4 d-flex flex-column justify-content-center">

<div class="card-side mb-4 text-end">

<div class="side-icon side-icon-left">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">ReSound CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
ReSound CIC hearing aids offer a nearly invisible fit with advanced digital sound processing for everyday listening comfort.
</p>

</div>


<div class="card-side mb-4 text-end">

<div class="side-icon side-icon-left">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">Starkey CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
Starkey CIC hearing aids combine AI-powered sound clarity with discreet design and comfortable custom fitting.
</p>

</div>


<div class="card-side mb-4 text-end">

<div class="side-icon side-icon-left">
<i class="fa-solid fa-check"></i>
</div>

<h5 class="mb-2">Signia CIC Hearing Aids</h5>

<p class="mb-0 text-muted">
Signia CIC devices deliver clear speech understanding and ultra-small design for people seeking invisible hearing solutions.
</p>

</div>

</div>

</div>

</div>



<!-- CTA -->

<div class="container text-center mt-4">

<a href="tel:8800792198" class="btn btn-lg btn-custom-cta me-2">
📞 Call Now
</a>

<a href="https://wa.me/918800792198" target="_blank" 
class="btn btn-lg"
style="background:#25D366;color:#fff;border-radius:40px;padding:14px 30px;font-weight:600;">
💬 WhatsApp Expert
</a>
</div>

</section>

<!-- Symptoms of Hearing Loss -->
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

<!-- Compare CIC Hearing Aids -->
<section class="py-5 bg-light">
<div class="container">

<h2 class="text-center mb-4" style="color:#FF7F2A;font-weight:700;">
Compare Top CIC Hearing Aids from Leading Brands
</h2>

<p class="text-center text-muted mb-4">
Explore the differences between the most popular <strong>CIC (Completely-in-Canal) hearing aids</strong>
from brands like Phonak, Oticon, Widex, Starkey, Signia and ReSound.
</p>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle text-center">

<thead style="background:#FF7F2A;color:#fff;">
<tr>
<th>Brand / Model</th>
<th>Battery Type</th>
<th>Connectivity</th>
<th>Best For</th>
</tr>
</thead>

<tbody>

<tr>
<td><strong>Phonak Virto P-Titanium CIC</strong></td>
<td>Disposable Battery</td>
<td>Limited Wireless</td>
<td>Ultra-discreet & durable titanium shell</td>
</tr>

<tr>
<td><strong>Oticon Own CIC</strong></td>
<td>Disposable Battery</td>
<td>BrainHearing™ processing</td>
<td>Natural sound clarity in noisy environments</td>
</tr>

<tr>
<td><strong>Widex Moment CIC</strong></td>
<td>Disposable Battery</td>
<td>PureSound™ Technology</td>
<td>Music lovers & natural sound preference</td>
</tr>

<tr>
<td><strong>Starkey Evolv CIC</strong></td>
<td>Disposable Battery</td>
<td>Advanced sound processing</td>
<td>Speech clarity with discreet fit</td>
</tr>

<tr>
<td><strong>Signia Insio CIC</strong></td>
<td>Disposable Battery</td>
<td>Remote control connectivity</td>
<td>Speech-in-noise performance</td>
</tr>

<tr>
<td><strong>ReSound CIC</strong></td>
<td>Disposable Battery</td>
<td>Basic wireless features</td>
<td>Comfortable everyday listening</td>
</tr>

</tbody>
</table>

</div>


<!-- CTA -->
<div class="text-center mt-4">

<a href="tel:8800792198"
class="btn btn-lg me-2"
style="background:#FF7F2A;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
📞 Call Now
</a>

<a href="https://wa.me/918800792198"
target="_blank"
class="btn btn-lg"
style="background:#25D366;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
💬 WhatsApp Expert
</a>

</div>

</div>
</section>

<!-- FAQ -->
<section class="py-5">
<div class="container">

<h2 class="section-title text-center" style="color:#FF7F2A;">
Frequently Asked Questions About CIC Hearing Aids
</h2>

<div class="accordion mt-4" id="faqAccordion">


<!-- FAQ 1 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
Are CIC hearing aids really invisible?
</button>
</h2>

<div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
<div class="accordion-body">
Yes. <strong>CIC (Completely-in-Canal) hearing aids</strong> sit deep inside the ear canal, making them almost invisible to others. They are one of the most discreet hearing aid styles available and are ideal for people who want a hidden hearing solution.
</div>
</div>
</div>


<!-- FAQ 2 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
Who can use CIC hearing aids?
</button>
</h2>

<div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
CIC hearing aids are best suited for people with <strong>mild to moderate hearing loss</strong>. Because of their small size, they may not provide enough amplification for severe or profound hearing loss.
</div>
</div>
</div>


<!-- FAQ 3 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
Do CIC hearing aids have Bluetooth connectivity?
</button>
</h2>

<div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
Most CIC hearing aids do not support full Bluetooth streaming because of their compact size. However, some advanced models offer remote-control apps or limited wireless connectivity.
</div>
</div>
</div>


<!-- FAQ 4 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
How long does the battery last in CIC hearing aids?
</button>
</h2>

<div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
CIC hearing aids usually use small disposable batteries such as size 10 or 312. Depending on usage and sound settings, the battery typically lasts between <strong>3 to 7 days</strong>.
</div>
</div>
</div>


<!-- FAQ 5 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
Are CIC hearing aids comfortable to wear?
</button>
</h2>

<div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
Yes. CIC hearing aids are <strong>custom-molded to the shape of your ear canal</strong>, making them secure and comfortable for daily wear. New users may need a short adjustment period.
</div>
</div>
</div>


<!-- FAQ 6 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq6">
Do CIC hearing aids require maintenance?
</button>
</h2>

<div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
Yes. Because CIC hearing aids sit deep inside the ear canal, they are more exposed to earwax and moisture. Regular cleaning and professional servicing help maintain performance.
</div>
</div>
</div>


<!-- FAQ 7 -->
<div class="accordion-item">
<h2 class="accordion-header">
<button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq7">
What is the price range of CIC hearing aids?
</button>
</h2>

<div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
<div class="accordion-body">
The price of CIC hearing aids depends on the brand, technology level, and customization. Premium brands such as Phonak, Signia, Widex, Starkey, and ReSound usually offer different technology tiers.
</div>
</div>
</div>

</div>
</div>
</section>



<!-- CTA -->
<section class="py-5 text-center text-white" style="background:#006400;">
<div class="container">

<h2>Ready to Experience Better Hearing?</h2>

<p>
Call our hearing experts or chat on WhatsApp to find the perfect CIC hearing aid for your needs.
</p>

<a href="tel:8800792198"
class="btn btn-lg me-2"
style="background:#FF7F2A;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
📞 Call Now
</a>

<a href="https://wa.me/918800792198"
target="_blank"
class="btn btn-lg"
style="background:#25D366;color:#fff;border-radius:40px;padding:14px 28px;font-weight:600;">
💬 WhatsApp Expert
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
<script type="application/ld+json">
{
"@context": "https://schema.org",
"@type": "FAQPage",
"mainEntity": [
{
"@type": "Question",
"name": "Are CIC hearing aids really invisible?",
"acceptedAnswer": {
"@type": "Answer",
"text": "CIC hearing aids sit deep inside the ear canal and are one of the most discreet hearing aid styles available."
}
},
{
"@type": "Question",
"name": "Who can use CIC hearing aids?",
"acceptedAnswer": {
"@type": "Answer",
"text": "CIC hearing aids are suitable for people with mild to moderate hearing loss."
}
},
{
"@type": "Question",
"name": "Do CIC hearing aids have Bluetooth?",
"acceptedAnswer": {
"@type": "Answer",
"text": "Most CIC hearing aids have limited wireless connectivity due to their small size."
}
}
]
}
</script>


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
