<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signia Hearing Aids - EliteListen | Best Hearing Aids in India</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
     <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/images/favicon.ico" />
    <style>
        /* ===== EliteListen Colors from your website ===== */
        :root {
            --primary-blue: #1a5fb4; /* Main blue from ELITELISTEN logo */
            --secondary-blue: #2d7bd4; /* Lighter blue */
            --dark-blue: #1a2b4a; /* Dark blue for footer */
            --accent-yellow: #ffd43b; /* Yellow for highlights */
            --accent-orange: #ff8c00; /* Orange accent */
            --accent-green: #28a745; /* Green for success */
            --accent-red: #dc3545; /* Red for offers */
            --light-gray: #f8f9fa; /* Light background */
            --medium-gray: #e9ecef; /* Medium gray */
            --text-dark: #333333; /* Dark text */
            --text-light: #666666; /* Light text */
            --white: #ffffff; /* White */
            --border-gray: #dee2e6; /* Border color */
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--white);
            color: var(--text-dark);
            line-height: 1.6;
            font-size: 16px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== HEADER (Replace with your header) ===== */
        .header-placeholder {
            background: var(--white);
            border-bottom: 1px solid var(--border-gray);
            padding: 15px 0;
            text-align: center;
            font-weight: bold;
            color: #006400;
            font-size: 18px;
        }

        /* ===== TOP BAR ===== */
        .top-bar {
            background: #006400;
            color: var(--white);
            padding: 10px 0;
            font-size: 14px;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-bar-icons {
            display: flex;
            gap: 20px;
        }

        .top-bar-icons span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

   
        /* ===== LEAD FORM ===== */
        .lead-form-box {
            background: var(--white);
            border-radius: 12px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-gray);
        }

        .form-title {
            color: #006400;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            border: 1px solid var(--border-gray);
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #006400;
            box-shadow: 0 0 0 3px rgba(26, 95, 180, 0.1);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .submit-btn {
            background: #006400;
            color: var(--white);
            border: none;
            padding: 18px;
            width: 100%;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: linear-gradient(to right, #1554a1, #006400);
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(26, 95, 180, 0.3);
        }

        /* ===== BUTTONS ===== */
        .button-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 25px 0;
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
            background: #006400;
            color: var(--white);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #1554a1, #006400);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(26, 95, 180, 0.3);
        }

        .btn-secondary {
            background: var(--white);
            color: #006400;
            border: 2px solid #006400;
        }

        .btn-secondary:hover {
            background: #006400;
            color: var(--white);
            transform: translateY(-3px);
        }

        .btn-accent {
            background: linear-gradient(to right, #FF7F2A, #ff6b6b);
            color: var(--white);
        }

        .btn-accent:hover {
            background: linear-gradient(to right, #c82333, #FF7F2A);
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(220, 53, 69, 0.3);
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

        /* ===== BRANDS SECTION ===== */
        .brands-section {
            background: var(--light-gray);
            padding: 50px 0;
            text-align: center;
            border-top: 1px solid var(--border-gray);
            border-bottom: 1px solid var(--border-gray);
        }

        .section-title {
            color: var(--dark-blue);
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
        }

        .section-subtitle {
            color: var(--text-light);
            font-size: 18px;
            margin-bottom: 40px;
            text-align: center;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .brands-logos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .brand-logo {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #006400;
            font-size: 18px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-gray);
            height: 100px;
        }

        /* ===== CLINICS MAP SECTION ===== */
        .clinics-section {
            padding: 80px 0;
            background: var(--white);
        }

        .clinics-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .clinics-map {
            background: var(--light-gray);
            border-radius: 12px;
            padding: 30px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-gray);
        }

        .map-placeholder {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, var(--light-gray), var(--medium-gray));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-size: 18px;
        }

        .clinics-list {
            padding: 20px;
        }

        .clinics-list h3 {
            color: #006400;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .clinics-list ul {
            columns: 2;
            column-gap: 40px;
            list-style: none;
        }

        .clinics-list li {
            padding: 10px 0;
            border-bottom: 1px dashed var(--border-gray);
            break-inside: avoid;
        }

        .clinics-list li i {
            color: #006400;
            margin-right: 10px;
        }

       /* ===== NEW PRODUCT CARD SECTION (FINAL OPTIMIZED) ===== */

.products-section {
    padding: 50px 0;
    background: #f5f5f5;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    justify-items: center;
}

/* Product card container */
.product-card {
    width: 100%;
    max-width: 300px;
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e6e6e6;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    transition: 0.3s ease;
}

.product-card:hover {
    transform: translateY(-6px);
}

/* REAL IMAGE */
.product-image {
    width: 100%;
    height: 170px;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image img {
    max-width: 85%;
    max-height: 85%;
    display: block;
}

/* Badge */
.product-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #FF7F2A;
    color: #fff;
    padding: 5px 10px;
    font-size: 11px;
    border-radius: 14px;
    font-weight: 700;
}

/* Content */
.product-content {
    padding: 18px;
}

.product-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 10px;
    color: #003060;
}

/* Features */
.product-features {
    margin: 12px 0 15px;
    list-style: none;
}

.product-features li {
    font-size: 14px;
    padding: 5px 0;
    display: flex;
    align-items: center;
}

.product-features li i {
    color: #006400;
    margin-right: 8px;
}

/* Price + Button */
.product-price {
    border-top: 1px solid #eee;
    padding-top: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.price-new {
    font-size: 20px;
    font-weight: 800;
    color: #006400;
}

.btn-primary {
    padding: 10px 128px;
    background: #006400;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
}

/* MOBILE FIX */
@media (max-width: 768px) {

    .product-card {
        max-width: 92%;
    }

    .product-image {
        height: 150px;
    }

    .product-title {
        font-size: 16px;
    }

    .product-features li {
        font-size: 13px;
        padding: 4px 0;
    }

    .price-new {
        font-size: 18px;
    }

    .btn-primary {
        font-size: 13px;
        padding: 8px 128px;
    }
}

        /* ===== STEPS SECTION ===== */
        .steps-section {
            padding: 80px 0;
            background: var(--white);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 50px;
        }

        .step-card {
            text-align: center;
            padding: 40px 30px;
            background: var(--light-gray);
            border-radius: 12px;
            border: 1px solid var(--border-gray);
            transition: transform 0.3s;
        }

        .step-card:hover {
            transform: translateY(-10px);
            background: var(--white);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        #FF7F2A {
            background: #006400;
            color: var(--white);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            margin: 0 auto 25px;
        }

        .step-title {
            color: var(--dark-blue);
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        /* ===== REVIEWS SECTION ===== */
        .reviews-section {
            padding: 80px 0;
            background: var(--light-gray);
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .review-card {
            background: var(--white);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-gray);
        }

        .review-stars {
            color: var(--accent-yellow);
            margin-bottom: 20px;
            font-size: 18px;
        }

        .review-text {
            font-style: italic;
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .review-author {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #006400;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
        }

        .author-info h4 {
            color: var(--dark-blue);
            font-weight: 700;
        }

        .author-info p {
            color: var(--text-light);
            font-size: 14px;
        }

        /* ===== FAQ SECTION ===== */
        .faq-section {
            padding: 80px 0;
            background: var(--white);
            border-top: 1px solid var(--border-gray);
        }

        .faq-grid {
            max-width: 800px;
            margin: 50px auto 0;
        }

        .faq-item {
            border-bottom: 1px solid var(--border-gray);
            padding: 20px 0;
        }

        .faq-question {
            color: var(--dark-blue);
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-question i {
            transition: transform 0.3s;
        }

        .faq-answer {
            color: var(--text-light);
            margin-top: 15px;
            display: none;
        }

        /* ===== CTA SECTION ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--dark-blue), #006400);
            color: var(--white);
            padding: 80px 0;
            text-align: center;
        }

        .cta-title {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta-subtitle {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ===== FOOTER (Replace with your footer) ===== */
        .footer-placeholder {
            background: var(--dark-blue);
            color: var(--white);
            padding: 60px 0 30px;
            text-align: center;
        }

   
   
   /* ===== PREMIUM OFFERS BANNER ===== */
.offers-banner {
    background: linear-gradient(120deg, #ff6126, #ff2e63);
    padding: 60px 20px;
    border-radius: 16px;
    text-align: center;
    color: #fff;
    margin: 60px auto;
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}

.offers-title {
    font-size: 38px;
    font-weight: 900;
    margin-bottom: 15px;
}

.offers-subtitle {
    font-size: 18px;
    margin-bottom: 35px;
    opacity: 0.95;
}

/* Features Grid */
.offer-features {
    max-width: 900px;
    margin: 0 auto 40px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.offer-box {
    background: rgba(255,255,255,0.12);
    padding: 20px;
    border-radius: 12px;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.25);
    transition: 0.3s ease;
}

.offer-box:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.18);
}

.offer-box i {
    font-size: 30px;
    margin-bottom: 12px;
    color: #fff;
}

.offer-box h3 {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 8px;
}

.offer-box p {
    font-size: 14px;
    opacity: 0.9;
}

/* CTA Buttons */
.offer-cta {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.offer-btn-primary {
    background: #000;
    color: #fff;
    padding: 14px 28px;
    border-radius: 10px;
    font-size: 18px;
    border: none;
    cursor: pointer;
    font-weight: 800;
    transition: 0.3s;
}

.offer-btn-primary:hover {
    background: #222;
}

.offer-btn-secondary {
    background: transparent;
    border: 2px solid #fff;
    color: #fff;
    padding: 14px 28px;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.offer-btn-secondary:hover {
    background: rgba(255,255,255,0.2);
}

/* Mobile */
@media (max-width: 768px) {
    .offers-title {
        font-size: 28px;
    }
    .offers-subtitle {
        font-size: 16px;
    }
    .offer-cta {
        flex-direction: column;
    }
    .offer-btn-primary,
    .offer-btn-secondary {
        width: 100%;
    }
}


/* ===== PREMIUM STEPS SECTION ===== */

.steps-section {
    padding: 80px 20px;
    background: #ffffff;
    text-align: center;
}

.steps-title {
    font-size: 36px;
    font-weight: 900;
    color: #1a2b4a;
    margin-bottom: 50px;
}

/* Steps grid */
.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 35px;
    max-width: 1100px;
    margin: 0 auto;
}

.step-card {
    background: #f8f9fb;
    padding: 35px 25px;
    border-radius: 16px;
    border: 1px solid #e5e7eb;
    transition: 0.35s ease;
    position: relative;
    box-shadow: 0 6px 20px rgba(0,0,0,0.06);
}

.step-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

/* Step Number Circle */
.step-number {
    width: 70px;
    height: 70px;
    background: #006400;
    color: #fff;
    border-radius: 50%;
    font-size: 28px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 0 0 6px rgba(0,100,0,0.15);
}

/* Step Title */
.step-title {
    font-size: 22px;
    font-weight: 800;
    color: #003060;
    margin-bottom: 12px;
}

/* Step Description */
.step-card p {
    font-size: 15px;
    line-height: 1.6;
    color: #666;
}

/* Sub features */
.step-sub-features {
    margin-top: 50px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 18px;
}

.step-sub-btn {
    background: #ffffff;
    border: 2px solid #006400;
    padding: 12px 22px;
    border-radius: 10px;
    font-weight: 700;
    color: #006400;
    cursor: pointer;
    transition: 0.3s;
    display: flex;
    gap: 10px;
    align-items: center;
}

.step-sub-btn:hover {
    background: #006400;
    color: #fff;
}

/* Final CTA button */
.primary-cta {
    margin-top: 40px;
    padding: 16px 35px;
    font-size: 20px;
    font-weight: 800;
    background: #006400;
    color: #fff;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    gap: 12px;
    align-items: center;
    transition: 0.3s;
}

.primary-cta:hover {
    background: #004d00;
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0,100,0,0.25);
}

/* Mobile */
@media (max-width: 768px) {
    .steps-title {
        font-size: 28px;
    }
    .step-number {
        width: 60px;
        height: 60px;
        font-size: 24px;
    }
    .step-title {
        font-size: 19px;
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


/* ===== FLOATING RIGHT CHECK PRICING TAB ===== */

.floating-check-tab {
    position: fixed;
    right: -55px;               /* move half outside screen */
    top: 40%;
    transform: rotate(-90deg);
    background: #015299;
    color: #fff;
    padding: 12px 22px;
    font-size: 18px;
    font-weight: 700;
    border-radius: 0 0 10px 10px;
    text-decoration: none;
    z-index: 9999;
    letter-spacing: 0.5px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    transition: 0.3s ease;
}

.floating-check-tab:hover {
    background: #023f73;
    right: -45px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.35);
}

/* Mobile: hide or adjust */
@media (max-width: 768px) {
    .floating-check-tab {
        right: -60px;
        font-size: 16px;
        padding: 10px 18px;
    }
}


/* ============================
   HERO SECTION - FINAL VERSION
   (Heading → Image → CTA → Form)
============================ */

.hero-section {
    padding: 30px 0 50px;
    background: #ffffff;
}

.hero-content {
    max-width: 1200px;
    margin: auto;
    padding: 0 15px;
}

/* -------- H1 Heading -------- */

.hero-title {
    font-size: 38px;
    font-weight: 800;
    text-align: center;
    color: #1a2b4a;
    line-height: 1.2;
    margin-bottom: 10px;
}

.hero-title span {
    color: #006400;
}

/* -------- Benefits -------- */

.hero-benefits {
    text-align: center;
    color: #004aad;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 25px;
}

.hero-benefits span {
    margin-right: 12px;
}

/* -------- MAIN IMAGE -------- */

.hero-image {
    width: 100%;
    max-width: 650px;
    margin: 0 auto 25px;
    border-radius: 12px;
    overflow: hidden;
}

.hero-image img {
    width: 100%;
    display: block;
}

/* -------- CTA BUTTONS -------- */

.hero-cta {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.hero-cta button {
    padding: 15px 22px;
    font-size: 16px;
    font-weight: 700;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.primary-btn {
    background: #006400;
    color: #fff;
}

.secondary-btn {
    background: #fff;
    color: #006400;
    border: 2px solid #006400;
}

/* -------- FORM (white + green ONLY) -------- */

.lead-form-box {
    background: #ffffff;
    border-radius: 16px;
    padding: 25px;
    margin: auto;
    max-width: 450px;
    border: 1px solid #e6e6e6;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.form-title {
    text-align: center;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 10px;
    color: #1a2b4a;
}

.form-sub {
    text-align: center;
    font-size: 14px;
    color: #555;
    margin-bottom: 20px;
}

.lead-form-box input,
.lead-form-box textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 15px;
    margin-bottom: 15px;
}

.lead-form-box input:focus,
.lead-form-box textarea:focus {
    outline: none;
    border-color: #006400;
}

.submit-btn {
    width: 100%;
    padding: 15px;
    background: #006400;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
}

/* -------- RESPONSIVE FIX -------- */

@media (max-width: 768px) {

    .hero-title {
        font-size: 28px;
    }

    .hero-benefits {
        font-size: 15px;
    }

    .hero-cta {
        flex-direction: column;
    }

    .hero-cta button {
        width: 100%;
    }

    .lead-form-box {
        width: 100%;
        margin-top: 20px;
    }
}

.reviews-section {
    padding: 80px 0;
    background: var(--light-gray);
}

.reviews-slider {
    display: flex;
    gap: 20px;
    overflow: hidden;
    position: relative;
}

.review-card {
    min-width: 32%;
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    border: 1px solid var(--border-gray);
    transition: 0.3s ease;
}

.review-stars {
    color: #ffc107;
    font-size: 18px;
    margin-bottom: 15px;
}

.review-text {
    font-style: italic;
    color: #444;
    margin-bottom: 20px;
}

.review-author {
    display: flex;
    align-items: center;
    gap: 15px;
}

.author-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: #006400;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.author-info h4 {
    margin: 0;
    font-size: 18px;
}

.author-info p {
    margin: 0;
    font-size: 14px;
    color: #777;
}

/* Mobile */
@media (max-width: 768px) {
    .review-card { min-width: 80%; }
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

    <div class="container">
<section class="hero-section">

    <div class="hero-content">

        <!-- TITLE -->
        <h1 class="hero-title">
            Signia Hearing Aids For <span>Clear Hearing</span>
        </h1>

        <!-- BENEFITS -->
        <div class="hero-benefits">
            <span>✓ Free Home Visit</span>
            <span>✓ 0% EMI Options</span>
            <span>✓ Free Hearing Aid Trial</span>
        </div>

        <!-- BIG IMAGE -->
        <div class="hero-image">
            <img src="images/heroimagesection.png" alt="Hearing Aid Demo">
        </div>

        <!-- CTA BUTTONS -->
        <div class="hero-cta">
            <button class="primary-btn" href="javascript:void(0);" id="openDrawerPrice2">
                <i class="fas fa-download"></i> Download Price List
            </button>

            <!--<button class="secondary-btn">-->
            <!--    <i class="fas fa-calendar-check"></i> Book Free Trial-->
            <!--</button>-->
        </div>

<div class="lead-form-box">
    <h2 class="form-title">Book Free Hearing Test</h2>

    <form action="lead-handler.php" method="POST">

        <input type="text" name="name" placeholder="Your Name" required>

        <input type="tel" name="phone" placeholder="10 Digit Mobile Number" maxlength="10" required>

        <textarea name="problem" placeholder="Describe your hearing problem"></textarea>

        <button type="submit" class="submit-btn">Submit</button>

    </form>
</div>


    </div>

</section>





<!-- Trust Bar -->
<section class="trust-bar" style="background:#f9f9f9;padding:50px 20px;text-align:center;">
  <div class="trust-bar-header" style="margin-bottom:30px;">
    <h2 style="color:#006400;font-size:28px;margin-bottom:10px;">We Partner with Leading Hearing Aid Brands</h2>
    <p style="color:#555;font-size:16px;">Get the latest devices from world-renowned manufacturers with certified fitting & support.</p>
  </div>

  <div class="trust-bar-container" style="display:flex;flex-wrap:wrap;justify-content:center;gap:20px;">
    <a href="phonak_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="/images/Phonakcomanylogo.jpg" alt="Phonak Logo" style="max-width:100px;height:auto;">
      <strong>PHONAK</strong>
    </a>
    <a href="widex_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="/images/widexcompnaylogo.png" alt="Widex Logo" style="max-width:100px;height:auto;">
      <strong>WIDEX</strong>
    </a>
    <a href="oticon_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="/images/oticon-logo-png_seeklogo-217595.png" alt="Oticon Logo" style="max-width:100px;height:auto;">
      <strong>OTICON</strong>
    </a>
    <a href="signia_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="/images/signialogo.png" alt="Signia Logo" style="max-width:100px;height:auto;">
      <strong>SIGNIA</strong>
    </a>

 <a href="bernafone_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="images/bernafon-hearing-aids-logo.png.webp" alt="Signia Logo" style="max-width:100px;height:auto;">
      <strong>bernafon</strong>
    </a>

     <a href="starkey_hearing_aids.php" class="brand" style="background:white;border:2px solid #FF7F2A;border-radius:10px;padding:15px 25px;display:flex;flex-direction:column;align-items:center;gap:10px;transition:0.3s;text-decoration:none;color:#333;min-width:140px;">
      <img src="images/Starkey-500x500-logo.webp" alt="Signia Logo" style="max-width:100px;height:auto;">
      <strong>Starkey</strong>
    </a>

  </div>
</section>


<!-- OFFERS BANNER -->
<div class="offers-banner">
    <h2 class="offers-title">Save upto ₹31,000 on Signia Hearing Aids</h2>
    <p class="offers-subtitle">Don't miss this limited time offer</p>

    <div class="button-group" style="justify-content: center;">

        <!-- CALL NOW BUTTON -->
        <a href="tel:+919911917723" class="btn btn-accent btn-large">
            <i class="fas fa-phone"></i> Call Now
        </a>

        <!-- WHATSAPP BUTTON -->
        <a href="https://wa.me/919911917723?text=Hi,%20I%20want%20information%20about%20Signia%20Hearing%20Aids." 
           class="btn btn-whatsapp btn-large" target="_blank">
            <i class="fab fa-whatsapp"></i> WhatsApp
        </a>

    </div>
</div>


        <!-- PRODUCTS SECTION -->
<section class="products-section">
    <h2 class="section-title">Popular Signia Hearing Aids</h2>

    <div class="products-grid">

        <!-- PRODUCT 1 -->
        <div class="product-card">
            <div class="product-image">
                <img src="/images/Pure-Charge-Go-IX_graphite_next-to-charger_1920x1080 (1).jpg" alt="Signia Pure Charge & Go 7AX">
            </div>
            <div class="product-content">
                <h3 class="product-title">Signia Pure C&Go BCT IX</h3>
                <ul class="product-features">
                    <li><i class="fas fa-check"></i> Receiver in Canal</li>
                    <li><i class="fas fa-check"></i> Augmented Speech</li>
                    <li><i class="fas fa-check"></i> Immersive Sound</li>
                    <li><i class="fas fa-check"></i> 36-Hour Backup</li>
                </ul>
                <div class="product-price">
                    <!--<span class="price-new">From ₹67,990</span>-->
                    <button class="btn-primary" href="javascript:void(0);" id="openDrawerPrice2">Get Price</button>
                </div>
            </div>
        </div>

        <!-- PRODUCT 2 -->
        <div class="product-card">
            <div class="product-image">
                <img src="/images/Styletto-IX_black-silver_double_charger_1920x1080.jpg" alt="Signia Styletto X">
            </div>
            <div class="product-content">
                <h3 class="product-title">Signia Styletto IX</h3>
                <ul class="product-features">
                    <li><i class="fas fa-check"></i> Sleek Design</li>
                    <li><i class="fas fa-check"></i> On-the-go Charging</li>
                    <li><i class="fas fa-check"></i> Wireless Qi Charger</li>
                    <li><i class="fas fa-check"></i> Bluetooth</li>
                </ul>
                <div class="product-price">
                    <!--<span class="price-new">From ₹89,990</span>-->
                    <button class="btn-primary" href="javascript:void(0);" id="openDrawerPrice2">Get Price</button>
                </div>
            </div>
        </div>

        <!-- PRODUCT 3 -->
        <div class="product-card">
            <div class="product-image">
                <img src="/images/Portable-Charger-Silk_with-Silk-ChGo-IX-out_LED-on_shadow_1920x1080.jpg" alt="Signia Active Pro">
            </div>
            <div class="product-content">
                <h3 class="product-title">Signia Active Pro</h3>
                <ul class="product-features">
                    <li><i class="fas fa-check"></i> Earbud Style</li>
                    <li><i class="fas fa-check"></i> Bluetooth Streaming</li>
                    <li><i class="fas fa-check"></i> Noise Reduction</li>
                    <li><i class="fas fa-check"></i> Charging Case</li>
                </ul>
                <div class="product-price">
                    <!--<span class="price-new">From ₹54,990</span>-->
                    <button class="btn-primary" href="javascript:void(0);" id="openDrawerPrice2">Get Price</button>
                </div>
            </div>
        </div>

    </div>
</section>


       <!-- OFFERS BANNER PREMIUM -->
<div class="offers-banner">

    <h2 class="offers-title">Grab Offers on Signia Hearing Aids</h2>
    <p class="offers-subtitle">Invisible • Rechargeable • Bluetooth • Modern Digital Technology</p>

    <div class="offer-features">
        
        <div class="offer-box">
            <i class="fas fa-bluetooth-b"></i>
            <h3>Bluetooth Connectivity</h3>
            <p>Stream calls & media on Android/iOS</p>
        </div>

        <div class="offer-box">
            <i class="fas fa-brain"></i>
            <h3>Automatic Sound Detection</h3>
            <p>Adapts instantly to your surroundings</p>
        </div>

        <div class="offer-box">
            <i class="fas fa-eye-slash"></i>
            <h3>Nearly Invisible Design</h3>
            <p>Ready-to-wear comfortable hearing solution</p>
        </div>

    </div>

    <div class="offer-cta">
       <button class="btn-primary" href="javascript:void(0);" id="openDrawerPrice2">Get Price</button>

        <button class="offer-btn-secondary" href="javascript:void(0);" id="openDrawerPrice2">
            <i class="fas fa-download" ></i> Download Price List
        </button>
    </div>

</div>


<!-- PREMIUM STEPS SECTION -->
<section class="steps-section">

    <h2 class="steps-title">3 Easy Steps for Clear Hearing</h2>

    <div class="steps-grid">

        <div class="step-card">
            <div class="step-number">1</div>
            <h3 class="step-title">Consult an Audiologist</h3>
            <p>Get expert hearing evaluation from certified audiologists with advanced testing equipment.</p>
        </div>

        <div class="step-card">
            <div class="step-number">2</div>
            <h3 class="step-title">Book a Hearing Aid Trial</h3>
            <p>Experience real-life hearing improvement with a completely free, no-obligation trial.</p>
        </div>

        <div class="step-card">
            <div class="step-number">3</div>
            <h3 class="step-title">Reclaim Clear Hearing</h3>
            <p>Enjoy crystal-clear hearing with perfectly fitted, personalized Signia hearing aids.</p>
        </div>

    </div>

    <!-- Sub Features -->
    <div class="step-sub-features" href="javascript:void(0);" id="openDrawerPrice2">
        <button class="step-sub-btn"><i class="fas fa-shield-alt"></i> Unbeatable Price Guarantee</button>
        <button class="step-sub-btn"><i class="fas fa-certificate"></i> Extended Warranty</button>
        <button class="step-sub-btn"><i class="fas fa-life-ring"></i> Lifetime Aftercare</button>
    </div>

    <!-- Main CTA -->
    <button class="primary-cta" href="javascript:void(0);" id="openDrawerPrice2">
        <i class="fas fa-calendar-check"></i> Book an Appointment
    </button>

</section>


        <!-- PRODUCTS FOR EVERYONE -->
        <section class="products-section" style="background: var(--white);">
    <h2 class="section-title">WE HAVE SIGNIA HEARING AID MACHINE FOR EVERYONE</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 50px;">

        <!-- FIXED ICON -->
        <div style="text-align: center; padding: 30px; background: var(--light-gray); border-radius: 12px; border: 1px solid var(--border-gray);">
            <i class="fas fa-assistive-listening-systems" style="font-size: 48px; color: #006400; margin-bottom: 20px;"></i>
            <h3 style="color: var(--dark-blue); margin-bottom: 15px; font-weight: 700;">
                Digital Hearing Aid For Tinnitus
            </h3>
        </div>

        <div style="text-align: center; padding: 30px; background: var(--light-gray); border-radius: 12px; border: 1px solid var(--border-gray);">
            <i class="fas fa-briefcase" style="font-size: 48px; color: #006400; margin-bottom: 20px;"></i>
            <h3 style="color: var(--dark-blue); margin-bottom: 15px; font-weight: 700;">
                Hearing Aid For Working Professionals
            </h3>
        </div>
        
        <div style="text-align: center; padding: 30px; background: var(--light-gray); border-radius: 12px; border: 1px solid var(--border-gray);">
            <i class="fas fa-volume-up" style="font-size: 48px; color: #006400; margin-bottom: 20px;"></i>
            <h3 style="color: var(--dark-blue); margin-bottom: 15px; font-weight: 700;">
                Digital Hearing Aid With High Power & More Sound Clarity
            </h3>
        </div>
        
        <div style="text-align: center; padding: 30px; background: var(--light-gray); border-radius: 12px; border: 1px solid var(--border-gray);">
            <i class="fas fa-rupee-sign" style="font-size: 48px; color: #006400; margin-bottom: 20px;"></i>
            <h3 style="color: var(--dark-blue); margin-bottom: 15px; font-weight: 700;">
                Digital Hearing Aid Starting at Rs. 24,999 Each
            </h3>
        </div>

    </div>
</section>


<!-- REVIEWS SECTION -->
<section class="reviews-section">
    <h2 class="section-title">What EliteListen Users Say</h2>

    <div class="reviews-slider" id="reviewsSlider">

        <!-- 6 TOTAL REVIEWS (3 visible at a time) -->

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“EliteListen provided the best hearing consultation. The audiologist explained everything clearly and helped me choose the right Signia device.”</p>
            <div class="review-author">
                <div class="author-avatar">RK</div>
                <div class="author-info"><h4>Rohit Khanna</h4><p>Delhi</p></div>
            </div>
        </div>

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“Very professional team. I got a free home visit and trial. The rechargeable device works flawlessly.”</p>
            <div class="review-author">
                <div class="author-avatar">SD</div>
                <div class="author-info"><h4>Sunita Devi</h4><p>Gurgaon</p></div>
            </div>
        </div>

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“They suggested a perfect solution for my father's hearing loss. Excellent after-sales support.”</p>
            <div class="review-author">
                <div class="author-avatar">AS</div>
                <div class="author-info"><h4>Anil Sharma</h4><p>Noida</p></div>
            </div>
        </div>

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“I purchased Phonak Lumity from EliteListen. Sound clarity is superb and Bluetooth connectivity is seamless.”</p>
            <div class="review-author">
                <div class="author-avatar">PP</div>
                <div class="author-info"><h4>Pinklesh Parjapati</h4><p>Delhi</p></div>
            </div>
        </div>

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“Best service in NCR. The audiologist explained everything patiently and tuned the device perfectly.”</p>
            <div class="review-author">
                <div class="author-avatar">VD</div>
                <div class="author-info"><h4>Vimala Devi</h4><p>Gurgaon</p></div>
            </div>
        </div>

        <div class="review-card">
            <div class="review-stars">★★★★★</div>
            <p class="review-text">“Highly recommended! The hearing test, product guidance and service were amazing. Very satisfied.”</p>
            <div class="review-author">
                <div class="author-avatar">SS</div>
                <div class="author-info"><h4>Sharad Singh</h4><p>Noida</p></div>
            </div>
        </div>

    </div>
</section>


        <!-- FAQ SECTION -->
        <section class="faq-section">
            <h2 class="section-title">FAQ — Everything You Need to Know</h2>
            
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What is the right hearing aid for me?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our audiologist evaluates your hearing test, lifestyle and budget to shortlist 2-3 best options. You can try them before buying.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What is the digital hearing aid price?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>The Signia Hearing Aid Price in India starts with INR 24,999 and goes up to INR 6,99,999. The price varies based on features, technology, and model of the device.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Do you offer EMI and warranty?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer 0% EMI options and extended warranty on all hearing aids along with lifetime aftercare services.</p>
                    </div>
                </div>
                
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Can I get a home visit?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer free home visits for seniors and busy professionals. You can book a home visit through our website or by calling us.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What is the authenticity of your products?</span>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We are an authorized partner of Signia, Phonak, Widex, and Resound. All our products are 100% genuine with manufacturer warranty.</p>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 50px;">
                <div class="button-group" style="justify-content: center;">
                    <button class="btn btn-secondary">
                        <i class="fas fa-home"></i> Home Visit Available
                    </button>
                    <button class="btn btn-secondary">
                        <i class="fas fa-tag"></i> Unbeatable Price
                    </button>
                    <button class="btn btn-secondary">
                        <i class="fas fa-star"></i> Best Services
                    </button>
                    <!--<button class="btn btn-secondary">-->
                    <!--    <i class="fas fa-clinic-medical"></i> Clinic in 75+ Cities-->
                    <!--</button>-->
                </div>
                
                <button class="btn btn-primary btn-large" href="javascript:void(0);" id="openDrawerPrice2" style="margin-top: 30px;">
                    <i class="fas fa-calendar-check"></i> Book an Appointment
                </button>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="cta-section">
            <h2 class="cta-title">Get The Best Signia Hearing Aid Price With EliteListen</h2>
            <p class="cta-subtitle">EliteListen has a mind-blowing collection of different types of Signia hearing aids. We are your one-way platform for all your hearing aid needs. Our free home visit service and time guarantee make our services more trustable and reliable.</p>
            
            <div class="button-group" style="justify-content: center; margin-top: 40px;">
                <button class="btn btn-accent btn-large" href="javascript:void(0);" id="openDrawerPrice2">
                    <i class="fas fa-gift"></i> Get FREE Signia Hearing Aid Trial
                </button>
                <button class="btn btn-secondary btn-large" href="javascript:void(0);" id="openDrawerPrice2">
                    <i class="fas fa-download"></i> Get Best Offers On Signia Hearing Aid
                </button>
            </div>
             <footer>
        <div class="container section" style="padding-bottom:24px">
            <div class="top">
                <div>
                    <div class="logo" style="color:#fff"><img
                            src="/images/elitelistenmainlogo.png" width="36" height="36"
                            alt="logo"> EliteListen</div>
                    <p style="max-width:48ch;color:#bcd1ea;margin-top:10px">Premium hearing care with transparent
                        pricing, lifetime support.</p>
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
    
         <?php include 'lead-form.html'; ?>
         <?php include 'lead-form-price.html'; ?>
 <script src="lead-form.js"></script>
    
            
        </section>
    </div>
    
    
    <a href="javascript:void(0);" id="openDrawerPrice2" 
   target="_blank" 
   class="floating-check-tab">
   Check Pricing
</a>

  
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

<!-- Sticky Book Button (Left Side) -->
<div class="sticky-book" style="position:fixed; bottom:20px; left:20px; z-index:9999;">
  <a class="btn btn-cta" href="javascript:void(0);" id="openDrawerPrice2" style="background:#009fe3;color:#fff;padding:12px 20px;border-radius:6px;text-decoration:none;">Download Price List</a>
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
        // Phone number formatting
        document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
        
        // Form validation
        document.getElementById('signiaLeadForm').addEventListener('submit', function(e) {
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const honeypot = document.querySelector('input[name="honeypot"]').value;
            
            if (honeypot) {
                e.preventDefault();
                return;
            }
            
            if (!/^[0-9]{10}$/.test(phone)) {
                alert('Please enter a valid 10-digit mobile number');
                e.preventDefault();
                return;
            }
            
            // Form submission will be handled by your existing process-signia-lead.php
        });
        
        // FAQ toggle function
        function toggleFAQ(element) {
            const answer = element.nextElementSibling;
            const icon = element.querySelector('i');
            
            if (answer.style.display === 'block') {
                answer.style.display = 'none';
                icon.className = 'fas fa-plus';
            } else {
                answer.style.display = 'block';
                icon.className = 'fas fa-minus';
            }
        }
        
        // Initialize FAQs
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                toggleFAQ(this);
            });
        });
        
        // Button click actions
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function() {
                const buttonText = this.textContent.trim();
                
                // Handle different button actions
                if (buttonText.includes('Download')) {
                    // Simulate download action
                    alert('Price list download starting...');
                } else if (buttonText.includes('Call')) {
                    // Call action
                    window.location.href = 'tel:+918800792198';
                } else if (buttonText.includes('WhatsApp')) {
                    // WhatsApp action
                    window.open('https://wa.me/918800792198', '_blank');
                } else if (buttonText.includes('Book') || buttonText.includes('Appointment')) {
                    // Show booking form
                    document.getElementById('signiaLeadForm').scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
    
    
    <script>
let slider = document.getElementById("reviewsSlider");
let scrollAmount = 0;

setInterval(() => {
    scrollAmount += slider.clientWidth / 3; // One card slide

    if (scrollAmount >= slider.scrollWidth - slider.clientWidth) {
        scrollAmount = 0; // Reset to start
    }
    
    slider.scrollTo({
        left: scrollAmount,
        behavior: "smooth"
    });

}, 3000);
</script>

</body>
</html>