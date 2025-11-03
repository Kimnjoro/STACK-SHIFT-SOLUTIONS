<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <link rel="icon" href="assets/images/favicon.ico">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --------------------------------------------------- */
        /* 1. GLOBAL & UTILITY STYLES
        /* --------------------------------------------------- */
        :root {
            --primary-color: #007BFF;
            --secondary-color: #6c757d;
            --content-bg: rgba(255, 255, 255, 0.92);
            --surface-bg: rgba(248, 249, 250, 0.92);
            --text-color: #212529;
            --heading-color: #000;
            --border-color: #dee2e6;
            --white-color: #ffffff;
            --container-width: 1200px;
            --section-padding: 80px 0;
            --border-radius: 8px;
            --transition-speed: 0.3s;
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--text-color);
            background: url('assets/Stackshift logo.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            color: var(--heading-color);
            line-height: 1.3;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .container {
            max-width: var(--container-width);
            margin: 0 auto;
            padding: 0 25px;
        }

        main {
            flex-grow: 1;
            background-color: transparent;
        }

        section {
            padding: var(--section-padding);
        }

        main > section:not(.hero) {
            background-color: var(--content-bg);
            border-bottom: 1px solid var(--border-color);
        }

        .alternate-bg {
            background-color: var(--surface-bg) !important;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-title h2 {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .section-title p {
            font-size: 1.1rem;
            color: var(--secondary-color);
            max-width: 600px;
            margin: 0 auto;
        }

        .grid {
            display: grid;
            gap: 30px;
        }
        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        }

        /* --------------------------------------------------- */
        /* 2. BUTTONS
        /* --------------------------------------------------- */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all var(--transition-speed) ease;
            text-align: center;
            border: 2px solid transparent;
            text-decoration: none;
        }
        .btn.primary {
            background-color: var(--primary-color);
            color: var(--white-color);
        }
        .btn.primary:hover {
            background-color: #0056b3;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
        .btn.secondary {
            background-color: var(--white-color);
            color: var(--primary-color);
            border-color: var(--border-color);
        }
        .btn.secondary:hover {
            background-color: var(--primary-color);
            color: var(--white-color);
            border-color: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }

        /* --------------------------------------------------- */
        /* 3. NAVBAR (UPDATED – removed underline effect)
        /* --------------------------------------------------- */
        .navbar {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            padding-bottom: 15px;
        }
        .navbar .logo {
            font-size: 1.8em;
            font-weight: 700;
            color: var(--heading-color);
            text-decoration: none;
        }
        .nav-links a {
            color: var(--text-color);
            margin-left: 35px;
            font-weight: 500;
            position: relative;
            text-transform: uppercase;
            font-size: 0.9em;
            letter-spacing: 0.5px;
            text-decoration: none; /* 🔹 No underline */
        }
        .nav-links a::after {
            display: none; /* 🔹 Remove pseudo underline */
        }
        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary-color);
            text-decoration: none; /* 🔹 No underline on hover */
        }
        .hamburger {
            display: none;
            font-size: 2rem;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--heading-color);
        }

        /* --------------------------------------------------- */
        /* 4. HERO SECTION
        /* --------------------------------------------------- */
        .hero {
            background-color: transparent;
            height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 25px;
        }
        .hero-content {
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: var(--border-radius);
            backdrop-filter: blur(5px);
            box-shadow: var(--shadow);
        }
        .hero-content .hero-name {
            font-size: 5rem;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(45deg, var(--primary-color), #00c6ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero h1 {
            font-size: 2rem;
            font-weight: 500;
            margin-bottom: 25px;
        }
        .hero p {
            font-size: 1.25em;
            max-width: 700px;
            margin: 0 auto 40px;
            color: var(--secondary-color);
        }
        .page-hero {
            background-color: var(--content-bg);
            padding: 100px 0 50px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }
        .page-hero h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }
        .page-hero p {
            font-size: 1.1em;
            color: var(--secondary-color);
        }

        /* --------------------------------------------------- */
        /* 5. CARDS & CONTENT BLOCKS
        /* --------------------------------------------------- */
        .card {
            background-color: var(--white-color);
            padding: 40px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            transition: all var(--transition-speed) ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }
        .card .icon i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        /* --------------------------------------------------- */
        /* 6. PORTFOLIO STYLES
        /* --------------------------------------------------- */
        .portfolio-item {
            position: relative;
            overflow: hidden;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: transform var(--transition-speed) ease;
        }
        .portfolio-item img {
            width: 100%;
            display: block;
            transition: transform var(--transition-speed) ease;
        }
        .portfolio-item:hover img {
            transform: scale(1.05);
        }
        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 123, 255, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white-color);
            opacity: 0;
            transition: opacity var(--transition-speed) ease;
        }
        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }
        .portfolio-overlay h3 {
            color: var(--white-color);
            margin-bottom: 5px;
        }
        .portfolio-overlay p {
            color: var(--white-color);
            font-weight: 500;
        }

        /* --------------------------------------------------- */
        /* 7. CONTACT FORM
        /* --------------------------------------------------- */
        .contact-form .form-group {
            margin-bottom: 20px;
        }
        .contact-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .contact-form .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius);
            box-sizing: border-box;
            transition: border-color var(--transition-speed) ease;
        }
        .contact-form .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }
        .contact-info p {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .contact-info i {
            margin-right: 10px;
            color: var(--primary-color);
            font-size: 1.2em;
        }

        /* --------------------------------------------------- */
        /* 8. CTA & FOOTER
        /* --------------------------------------------------- */
        .cta-section {
            background-color: var(--primary-color);
            color: var(--white-color);
            text-align: center;
            padding: 60px 0;
        }
        .cta-section h2, .cta-section p {
            color: var(--white-color);
        }
        .cta-section .btn {
            background-color: var(--white-color);
            color: var(--primary-color);
            margin-top: 20px;
        }
        footer {
            background-color: rgba(248, 249, 250, 0.95);
            backdrop-filter: blur(5px);
            color: var(--secondary-color);
            padding: 60px 0 20px;
            margin-top: auto;
            border-top: 1px solid rgba(0,0,0,0.1);
        }
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 40px;
        }
        .footer-about, .footer-links, .footer-contact {
            flex: 1;
            min-width: 250px;
        }
        .footer-about h3 {
            color: var(--heading-color);
        }
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        .footer-links ul li {
            margin-bottom: 10px;
        }
        .footer-links ul li a {
            color: var(--text-color);
            transition: color var(--transition-speed) ease;
            text-decoration: none;
        }
        .footer-links ul li a:hover {
            color: var(--primary-color);
        }
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            font-size: 0.9em;
        }

        /* --------------------------------------------------- */
        /* 9. RESPONSIVE DESIGN
        /* --------------------------------------------------- */
        @media (max-width: 991px) {
            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                text-align: center;
                position: absolute;
                top: 100%;
                left: 0;
                background-color: var(--white-color);
                box-shadow: 0 5px 10px rgba(0,0,0,0.1);
            }
            .nav-links.active { display: flex; }
            .nav-links a {
                margin: 0;
                padding: 15px;
                width: 100%;
                border-bottom: 1px solid var(--border-color);
            }
            .nav-links a::after { display: none; }
            .hamburger { display: block; }
            .hero-content .hero-name { font-size: 4em; }
            .hero h1 { font-size: 1.5em; }
        }
        @media (max-width: 768px) {
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            .contact-info {
                margin-bottom: 30px;
            }
            .contact-info p {
                justify-content: center;
            }
        }
        @media (max-width: 576px) {
            .hero-content { padding: 25px; }
            .hero-content .hero-name { font-size: 3em; }
            .page-hero h1 { font-size: 2.2em; }
            .btn {
                width: 100%;
                margin: 10px 0 !important;
            }
            .cta-buttons {
                display: flex;
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
