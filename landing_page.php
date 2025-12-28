<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="DAMPA sa Tabing Dagat - Affordable beachfront transient houses in Nasugbu, Batangas">
  <title>DAMPA sa Tabing Dagat</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary-dark: #3D1203;
      --primary-brown: #7A1C1C;
      --accent-orange: #E48523;
      --accent-red: #BA3D03;
      --cream: #FFF6EC;
      --beige: #FAEED1;
      --tan: #C5A07E;
      --light-cream: #FFF8F0;
      --gold: #E8C580;
      --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
      font-family: 'Poppins', Arial, sans-serif;
      background: var(--cream);
      color: var(--primary-dark);
      overflow-x: hidden;
    }

    /* ===== ENHANCED NAVIGATION ===== */
    .topnav {
      background: var(--primary-dark);
      padding: 12px 0;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      width: 100%;
      z-index: 1000;
      transition: var(--transition);
      box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }

    .topnav.scrolled {
      padding: 8px 0;
      background: rgba(61, 18, 3, 0.98);
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 30px rgba(0,0,0,0.2);
    }

    .topnav .container-fluid {
      max-width: 1400px;
      margin: 0 auto;
    }

    .navbar-brand img {
      height: 55px;
      transition: var(--transition);
      filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }

    .topnav.scrolled .navbar-brand img {
      height: 45px;
    }

    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 600;
      font-size: 15px;
      padding: 8px 20px !important;
      margin: 0 2px;
      border-radius: 8px;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .navbar-nav .nav-link::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 2px;
      background: var(--accent-orange);
      transform: translateX(-50%);
      transition: width 0.3s ease;
    }

    .navbar-nav .nav-link:hover::before {
      width: 80%;
    }

    .navbar-nav .nav-link:hover {
      background: rgba(228, 133, 35, 0.1);
      color: var(--accent-orange) !important;
      transform: translateY(-2px);
    }

    .navbar-nav .nav-link i {
      margin-right: 6px;
      transition: var(--transition);
    }

    .navbar-nav .nav-link:hover i {
      transform: scale(1.2);
    }

    .dropdown-menu {
      background: var(--primary-dark);
      border: 1px solid var(--tan);
      border-radius: 12px;
      padding: 8px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.3);
      margin-top: 8px;
      animation: fadeInDown 0.3s ease;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .dropdown-item {
      color: #fff;
      padding: 10px 16px;
      border-radius: 8px;
      transition: var(--transition);
      margin: 2px 0;
    }

    .dropdown-item:hover {
      background: var(--accent-orange);
      color: #fff;
      transform: translateX(5px);
    }

    .search-box {
      position: relative;
    }

    .search-box input {
      background: rgba(255,255,255,0.1);
      border: 2px solid rgba(197, 160, 126, 0.3);
      color: #fff;
      padding: 8px 40px 8px 16px;
      border-radius: 25px;
      width: 200px;
      transition: var(--transition);
    }

    .search-box input:focus {
      background: rgba(255,255,255,0.15);
      border-color: var(--accent-orange);
      width: 250px;
      outline: none;
    }

    .search-box input::placeholder {
      color: rgba(255,255,255,0.6);
    }

    .search-box i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gold);
      cursor: pointer;
      transition: var(--transition);
    }

    .search-box i:hover {
      color: var(--accent-orange);
      transform: translateY(-50%) scale(1.2);
    }

    /* ===== HERO SECTION ===== */
    .hero {
      min-height: 100vh;
      background: linear-gradient(rgba(61, 18, 3, 0.5), rgba(61, 18, 3, 0.5)), 
                  url('images/beach-view.jpg') center/cover no-repeat;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      text-align: center;
      position: relative;
      padding: 120px 20px 60px;
    }

    .hero::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      height: 150px;
      background: linear-gradient(to top, var(--cream), transparent);
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 900px;
      animation: fadeInUp 1s ease;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .hero-content h1 {
      font-size: clamp(2.5rem, 5vw, 4rem);
      font-weight: 800;
      margin-bottom: 20px;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
      letter-spacing: 2px;
      animation: fadeInUp 1s ease 0.2s both;
    }

    .hero-content p {
      font-size: clamp(1rem, 2vw, 1.3rem);
      color: var(--gold);
      text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7);
      margin-bottom: 30px;
      animation: fadeInUp 1s ease 0.4s both;
    }

    .btn-primary-custom {
      background: var(--primary-brown);
      color: #fff;
      padding: 14px 40px;
      border: none;
      border-radius: 50px;
      font-weight: 700;
      font-size: 16px;
      text-transform: uppercase;
      letter-spacing: 1px;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 8px 25px rgba(122, 28, 28, 0.3);
      position: relative;
      overflow: hidden;
      animation: fadeInUp 1s ease 0.6s both;
    }

    .btn-primary-custom::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255,255,255,0.2);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .btn-primary-custom:hover::before {
      width: 300px;
      height: 300px;
    }

    .btn-primary-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(122, 28, 28, 0.5);
      background: #5E1414;
    }

    /* ===== SECTION STYLING ===== */
    section {
      padding: 80px 0;
      position: relative;
    }

    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }

    .section-title h3 {
      color: var(--accent-red);
      font-size: clamp(2rem, 4vw, 2.5rem);
      font-weight: 800;
      margin-bottom: 15px;
      position: relative;
      display: inline-block;
    }

    .section-title h3::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--accent-orange), var(--accent-red));
      border-radius: 2px;
    }

    .section-title p {
      color: var(--primary-dark);
      font-size: 1.1rem;
      opacity: 0.9;
      max-width: 700px;
      margin: 0 auto;
    }

    /* ===== ABOUT SECTION ===== */
    #about {
      background: #fff;
    }

    .about-card {
      background: var(--light-cream);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      transition: var(--transition);
      margin-top: 30px;
      border: 2px solid transparent;
    }

    .about-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 60px rgba(186, 61, 3, 0.2);
      border-color: var(--accent-orange);
    }

    .about-card h4 {
      color: var(--accent-red);
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
      padding-left: 20px;
    }

    .about-card h4::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 5px;
      background: linear-gradient(180deg, var(--accent-orange), var(--accent-red));
      border-radius: 3px;
    }

    .about-card ul {
      list-style: none;
      padding-left: 0;
    }

    .about-card ul li {
      padding: 12px 0;
      padding-left: 30px;
      position: relative;
      line-height: 1.7;
      transition: var(--transition);
    }

    .about-card ul li::before {
      content: '▸';
      position: absolute;
      left: 0;
      color: var(--accent-orange);
      font-size: 1.2rem;
      font-weight: bold;
    }

    .about-card ul li:hover {
      padding-left: 35px;
      color: var(--accent-red);
    }

    .about-image {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0,0,0,0.15);
      position: relative;
    }

    .about-image::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(228,133,35,0.2), rgba(186,61,3,0.2));
      opacity: 0;
      transition: var(--transition);
      z-index: 1;
    }

    .about-card:hover .about-image::before {
      opacity: 1;
    }

    .about-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }

    .about-card:hover .about-image img {
      transform: scale(1.05);
    }

    /* ===== ROOM CARDS ===== */
.room-card {
  background: #FAEED1;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 8px 30px rgba(61, 18, 3, 0.1);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  height: 100%;
  border: 2px solid transparent;
  position: relative;
}

.room-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 5px;
  background: #E48523;
  transform: scaleX(0);
  transition: transform 0.3s ease;
}

.room-card:hover::before {
  transform: scaleX(1);
}

.room-card:hover {
  transform: translateY(-15px) scale(1.02);
  box-shadow: 0 20px 50px rgba(186, 61, 3, 0.25);
  border-color: #E48523;
}

.room-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.room-card:hover img {
  transform: scale(1.1);
  filter: brightness(1.1);
}

.room-card .card-body {
  padding: 25px;
}

.room-card h4,
.room-card h5 {
  color: #3D1203;
  font-weight: 700;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.room-card:hover h4,
.room-card:hover h5 {
  color: #BA3D03;
}

.price-badge {
  background: #E48523;
  color: #fff;
  padding: 8px 18px;
  border-radius: 50px;
  font-weight: 700;
  font-size: 1.1rem;
  display: inline-block;
  box-shadow: 0 4px 15px rgba(228, 133, 35, 0.3);
}

.btn-book {
  background: #BA3D03;
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: 10px 25px;
  font-weight: 600;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 4px 15px rgba(186, 61, 3, 0.3);
  cursor: pointer;
}

.btn-book:hover {
  background: #3D1203;
  transform: translateX(5px);
  box-shadow: 0 6px 20px rgba(61, 18, 3, 0.4);
}

/* Section Title Styling */
.section-title {
  text-align: center;
  margin-bottom: 50px;
  position: relative;
}

.section-title h3 {
  color: #BA3D03;
  font-size: clamp(2rem, 4vw, 2.5rem);
  font-weight: 800;
  margin-bottom: 15px;
  position: relative;
  display: inline-block;
}

.section-title h3::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 80px;
  height: 4px;
  background: #E48523;
  border-radius: 2px;
}

.section-title p {
  color: #3D1203;
  font-size: 1.1rem;
  opacity: 0.9;
  max-width: 700px;
  margin: 0 auto;
}

    /* ===== AMENITIES ===== */
    .amenity-item {
      background: #fff;
      border-radius: 15px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: var(--transition);
      border: 2px solid transparent;
      height: 100%;
    }

    .amenity-item:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(228, 133, 35, 0.2);
      border-color: var(--accent-orange);
    }

    .amenity-item i {
      font-size: 3.5rem;
      color: var(--accent-orange);
      margin-bottom: 20px;
      transition: var(--transition);
      display: inline-block;
    }

    .amenity-item:hover i {
      transform: rotateY(360deg) scale(1.1);
      color: var(--accent-red);
    }

    .amenity-item h4 {
      color: var(--accent-red);
      font-weight: 700;
      margin-bottom: 10px;
    }

    /* ===== FEES SECTION ===== */
    .fees-card {
      background: var(--light-cream);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(61,18,3,0.1);
      border: 2px solid rgba(228,133,35,0.2);
      transition: var(--transition);
    }

    .fees-card:hover {
      box-shadow: 0 15px 45px rgba(186,61,3,0.2);
      transform: translateY(-5px);
    }

    .fees-card ul {
      list-style: none;
      padding: 0;
    }

    .fees-card li {
      padding: 15px;
      margin: 10px 0;
      background: linear-gradient(90deg, rgba(228,133,35,0.05), transparent);
      border-radius: 10px;
      border-left: 4px solid var(--accent-orange);
      transition: var(--transition);
    }

    .fees-card li:hover {
      background: linear-gradient(90deg, rgba(228,133,35,0.1), transparent);
      transform: translateX(10px);
      border-left-width: 6px;
    }

    /* ===== REVIEWS ===== */
    .review-card {
      background: var(--light-cream);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 8px 25px rgba(61,18,3,0.1);
      transition: var(--transition);
      border: 2px solid transparent;
      height: 100%;
      position: relative;
      overflow: hidden;
    }

    .review-card::before {
      content: '"';
      position: absolute;
      top: -10px;
      left: 20px;
      font-size: 6rem;
      color: rgba(228,133,35,0.1);
      font-family: Georgia, serif;
    }

    .review-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(186,61,3,0.2);
      border-color: var(--accent-orange);
    }

    .stars {
      color: var(--accent-orange);
      font-size: 1.2rem;
      margin: 10px 0;
    }

    /* ===== CONTACT SECTION ===== */
    #contact {
      background: var(--cream);
    }

    .contact-card {
      background: var(--light-cream);
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      transition: var(--transition);
      height: 100%;
    }

    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 50px rgba(186,61,3,0.2);
    }

    .contact-card a {
      color: var(--accent-red);
      text-decoration: none;
      font-weight: 600;
      transition: var(--transition);
    }

    .contact-card a:hover {
      color: var(--accent-orange);
      text-decoration: underline;
    }

    .map-container {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      height: 450px;
      transition: var(--transition);
    }

    .map-container:hover {
      transform: scale(1.02);
      box-shadow: 0 15px 50px rgba(0,0,0,0.25);
    }

    /* ===== FOOTER ===== */
    footer {
      background: var(--primary-dark);
      color: #f2e6da;
      padding: 60px 20px 20px;
    }

    .footer-link {
      color: #f6eede;
      text-decoration: none;
      transition: var(--transition);
      display: inline-block;
    }

    .footer-link:hover {
      color: var(--accent-orange);
      transform: translateX(5px);
    }

    .social-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
      color: #fff;
      transition: var(--transition);
      margin: 0 5px;
    }

    .social-icon:hover {
      background: var(--accent-orange);
      transform: translateY(-5px) rotate(360deg);
      box-shadow: 0 5px 20px rgba(228,133,35,0.4);
    }

    /* ===== SCROLL TO TOP ===== */
    #scrollTop {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: var(--accent-orange);
      color: #fff;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: var(--transition);
      z-index: 999;
      box-shadow: 0 5px 20px rgba(228,133,35,0.4);
    }

    #scrollTop.show {
      opacity: 1;
      visibility: visible;
    }

    #scrollTop:hover {
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 8px 30px rgba(228,133,35,0.6);
    }

    /* ===== LOADING ANIMATION ===== */
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: var(--primary-dark);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .loading-overlay.hide {
      opacity: 0;
      visibility: hidden;
    }

    .loader {
      width: 50px;
      height: 50px;
      border: 5px solid rgba(228,133,35,0.3);
      border-top-color: var(--accent-orange);
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .hero-content h1 {
        font-size: 2rem;
      }

      .section-title h3 {
        font-size: 1.8rem;
      }

      section {
        padding: 50px 0;
      }

      .about-card {
        padding: 25px;
      }
    }
  </style>
</head>
<body>

  <!-- Loading Overlay -->
  <div class="loading-overlay" id="loadingOverlay">
    <div class="loader"></div>
  </div>

  <!-- Enhanced Navigation -->
  <nav class="navbar navbar-expand-lg topnav">
    <div class="container-fluid px-4">
      <a class="navbar-brand" href="#home">
        <img src="images/Dampa Logo.png" alt="DAMPA Logo">
      </a>
      
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item">
            <a class="nav-link" href="#home"><i class="fa fa-home"></i> Home</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#rooms" role="button" data-bs-toggle="dropdown">
              <i class="fa fa-bed"></i> Rooms
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#room1"><i class="fa fa-door-open"></i> Room 1</a></li>
              <li><a class="dropdown-item" href="#room2"><i class="fa fa-door-open"></i> Room 2</a></li>
              <li><a class="dropdown-item" href="#room3"><i class="fa fa-door-open"></i> Small Room</a></li>
              <li><a class="dropdown-item" href="#room4"><i class="fa fa-heart"></i> Couple Room</a></li>
              <li><a class="dropdown-item" href="#room5"><i class="fa fa-users"></i> Big Room</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about"><i class="fa fa-info-circle"></i> About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact"><i class="fa fa-phone"></i> Contact</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="login.php"><i class="fa fa-sign-in-alt"></i> Log In</a>
          </li>
        </ul>

      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="hero">
    <div class="hero-content">
      <h1>DAMPA sa Tabing Dagat</h1>
      <p>Very Affordable Staycation — Newly Renovated Transient Houses<br>Beachfront • Family & Barkada Friendly</p>
      <button class="btn-primary-custom" onclick="openLogin()">
        <span style="position: relative; z-index: 1;">Book Your Stay Now</span>
      </button>
    </div>
  </section>

  <!-- About Section -->
  <section id="about">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h3>About DAMPA sa Tabing Dagat</h3>
        <p>Reserve now to experience an outing and stay at our newly renovated transient houses</p>
      </div>

      <div class="row">
        <div class="col-12">
          <div class="about-card" data-aos="fade-up" data-aos-delay="100">
            <div class="row align-items-center">
              <div class="col-lg-6">
                <h4>Resort Overview</h4>
                <p>Summer is waving!! Reserve na po kayo para ma-experience ninyo po ang stay at outing dito sa aming <strong>DAMPA sa Tabing Dagat (Newly Renovated - Transient House)</strong>.</p>
                <ul>
                  <li><strong>5 Transient Houses</strong> — 2 Regular Rooms and 1 Small Room with airconditioned (each can accommodate 15 pax). Rate: ₱7,000</li>
                  <li><strong>Room 4</strong> — Couple room (2–7 pax). Rate: ₱2,500</li>
                  <li><strong>Room 5 (Big Room)</strong> — 20 pax capacity. Rate: ₱7,000</li>
                  <li>Each room includes attached open cottage, long table & chairs, CR, sink & faucet, free use of gas stove & stainless grill</li>
                  <li>Generator available, sari-sari store on site, tent pitching (rental), bonfire (wood sold on site)</li>
                </ul>
              </div>
              <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="about-image">
                  <img src="images/welcome-to-dampa.jpg" alt="DAMPA Resort" class="img-fluid">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

<!-- Rooms Section -->
<section id="rooms" style="background: #fff;">
  <div class="container">
    <div class="section-title" data-aos="fade-up">
      <h3>Room Gallery & Rates</h3>
      <p>Click "Book Now" to reserve — you will be prompted to log in or sign up first</p>
    </div>

    <div class="row g-3 justify-content-center">
      <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
        <div class="room-card" id="room1">
          <img src="images/ac-room-1.jpg" alt="Room 1" class="img-fluid">
          <div class="card-body p-3">
            <h5 style="font-size: 1.1rem; margin-bottom: 8px;">Room 1</h5>
            <p style="font-size: 0.85rem; margin-bottom: 10px;">Up to 15 pax. Cottage, CR, fans, stove & grill.</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-badge" style="font-size: 0.9rem; padding: 5px 12px;">₱7,000</span>
              <button class="btn-book" style="font-size: 0.85rem; padding: 6px 12px;" onclick="openLogin()">Book</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
        <div class="room-card" id="room2">
          <img src="images/ac-room-1 (3).jpg" alt="Room 2" class="img-fluid">
          <div class="card-body p-3">
            <h5 style="font-size: 1.1rem; margin-bottom: 8px;">Room 2</h5>
            <p style="font-size: 0.85rem; margin-bottom: 10px;">Up to 15 pax. Great for groups and family outings.</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-badge" style="font-size: 0.9rem; padding: 5px 12px;">₱7,000</span>
              <button class="btn-book" style="font-size: 0.85rem; padding: 6px 12px;" onclick="openLogin()">Book</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300">
        <div class="room-card" id="room3">
          <img src="images/small-room(1).jpg" alt="Small Room" class="img-fluid">
          <div class="card-body p-3">
            <h5 style="font-size: 1.1rem; margin-bottom: 8px;">Small Room</h5>
            <p style="font-size: 0.85rem; margin-bottom: 10px;">Up to 15 pax. Air-conditioned with seaside view.</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-badge" style="font-size: 0.9rem; padding: 5px 12px;">₱7,000</span>
              <button class="btn-book" style="font-size: 0.85rem; padding: 6px 12px;" onclick="openLogin()">Book</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="400">
        <div class="room-card" id="room4">
          <img src="images/ac-room3-room.jpg" alt="Couple Room" class="img-fluid">
          <div class="card-body p-3">
            <h5 style="font-size: 1.1rem; margin-bottom: 8px;">Couple Room</h5>
            <p style="font-size: 0.85rem; margin-bottom: 10px;">2–7 pax. Cozy and intimate for couples.</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-badge" style="font-size: 0.9rem; padding: 5px 12px;">₱2,500</span>
              <button class="btn-book" style="font-size: 0.85rem; padding: 6px 12px;" onclick="openLogin()">Book</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="500">
        <div class="room-card" id="room5">
          <img src="images/ac-room1-cottage.jpg" alt="Big Room" class="img-fluid">
          <div class="card-body p-3">
            <h5 style="font-size: 1.1rem; margin-bottom: 8px;">Big Room</h5>
            <p style="font-size: 0.85rem; margin-bottom: 10px;">Up to 20 pax. Ideal for large groups.</p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="price-badge" style="font-size: 0.9rem; padding: 5px 12px;">₱7,000</span>
              <button class="btn-book" style="font-size: 0.85rem; padding: 6px 12px;" onclick="openLogin()">Book</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

  <!-- Amenities Section -->
  <section id="amenities">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h3>Amenities & Facilities</h3>
        <p>Everything you need for a comfortable and fun stay</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="100">
          <div class="amenity-item">
            <i class="fas fa-umbrella-beach"></i>
            <h4>Beachfront</h4>
            <p>Soft sand, clean seawater, and two small kubo in front</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="200">
          <div class="amenity-item">
            <i class="fas fa-house"></i>
            <h4>Open Cottage</h4>
            <p>Attached to rooms with long table & chairs</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="300">
          <div class="amenity-item">
            <i class="fas fa-toilet"></i>
            <h4>Private CR</h4>
            <p>Tiled CR for each room with sink & faucet</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="400">
          <div class="amenity-item">
            <i class="fas fa-utensils"></i>
            <h4>Kitchen & Grill</h4>
            <p>Free use of gas stove & stainless steel grill</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="500">
          <div class="amenity-item">
            <i class="fas fa-fire"></i>
            <h4>Bonfire</h4>
            <p>Bonfire nights — wood available on site</p>
          </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6" data-aos="fade-up" data-aos-delay="600">
          <div class="amenity-item">
            <i class="fas fa-bolt"></i>
            <h4>Generator Backup</h4>
            <p>Generator available during brownouts</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Fees Section -->
  <section id="fees" style="background: #fff;">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h3>Exclusions & Additional Fees</h3>
        <p>Fees paid separately by guests on arrival (not included in room rates)</p>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="fees-card" data-aos="fade-up" data-aos-delay="100">
            <ul>
              <li><strong>Parking Fees (overnight):</strong> ₱80 (motor), ₱150 (car/van), ₱200 (jeep). Security attendant on duty.</li>
              <li><strong>Ecological Fee (barangay):</strong> ₱20 per head (adults 8 yrs & above). Children 7 yrs & below exempt. Official receipt issued.</li>
              <li><strong>Excess Guests:</strong> Additional ₱200 per excess person beyond agreed count (adults & kids).</li>
              <li><strong>Down Payment / Reservation Fee:</strong> ₱1,000 (non-refundable) to reserve the slot. First to pay DP secures the date.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reviews Section -->
  <section id="reviews">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h3>Customer Reviews</h3>
        <p>What guests are saying about DAMPA sa Tabing Dagat</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="review-card">
            <strong style="font-size: 1.2rem; color: var(--primary-dark);">Maria R.</strong>
            <div class="stars">★★★★★</div>
            <p>"Great place for a family outing — clean beach, plenty of space, very affordable. Will book again!"</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="review-card">
            <strong style="font-size: 1.2rem; color: var(--primary-dark);">Jun D.</strong>
            <div class="stars">★★★★☆</div>
            <p>"Rooms were spacious, generator saved us during a short brownout, and the staff were friendly."</p>
          </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="review-card">
            <strong style="font-size: 1.2rem; color: var(--primary-dark);">Ana P.</strong>
            <div class="stars">★★★★★</div>
            <p>"Bonfire night was so fun. Great location near BSU and easy to find."</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="contact">
    <div class="container">
      <div class="section-title" data-aos="fade-up">
        <h3>Contact & Location</h3>
        <p>PM for reservations & inquiries — or contact us using the details below</p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
          <div class="contact-card">
            <h4 style="color: var(--accent-red); margin-bottom: 20px;">Reach Us</h4>
            <p><i class="fab fa-facebook me-2" style="color: var(--accent-orange);"></i><strong>FB Account:</strong> <a href="https://www.facebook.com/EmmaruthPaloParis" target="_blank">Emmaruth Palo Paris</a></p>
            <p><i class="fab fa-facebook-square me-2" style="color: var(--accent-orange);"></i><strong>FB Page:</strong> <a href="https://www.facebook.com/DAMPAsaTabingDagat" target="_blank">DAMPA sa Tabing Dagat</a></p>
            <p><i class="fas fa-phone me-2" style="color: var(--accent-orange);"></i><strong>Contact Number:</strong> <a href="tel:+639459862423">0945 986 2423</a></p>
            <p><i class="fas fa-map-marker-alt me-2" style="color: var(--accent-orange);"></i><strong>Location:</strong> Tanigue St., Brgy. Bucana, Nasugbu, Batangas (Near BSU Nasugbu)</p>
            <p style="margin-top: 20px;">PM on FB for reservations & other inquiries. Down payment of ₱1,000 required to reserve (non-refundable).</p>
            <div class="d-flex gap-2 flex-wrap mt-4">
              <a href="https://www.facebook.com/DAMPAsaTabingDagat" target="_blank" class="btn-primary-custom text-decoration-none" style="padding: 12px 25px; font-size: 14px;">
                <i class="fab fa-facebook-messenger me-2"></i>Message on FB
              </a>
              <button class="btn-primary-custom" onclick="openLogin()">
                <i class="fas fa-calendar-check me-2"></i>Book Now
              </button>
            </div>
          </div>
        </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
          <div class="map-container">
            <iframe
              src="https://www.google.com/maps?q=Tanigue%20St.%20Brgy.%20Bucana%20Nasugbu%20Batangas&output=embed"
              width="100%"
              height="450"
              style="border:0; border-radius: 20px;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-3 col-md-6" data-aos="fade-up">
          <img src="images/Dampa Logo.png" alt="logo" style="max-width: 120px; margin-bottom: 20px;">
          <p>DAMPA sa Tabing Dagat — Affordable staycation by the sea. Experience comfort, relaxation, and fun with your loved ones.</p>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <h5 style="color: var(--gold); margin-bottom: 20px;">Quick Links</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><a href="#rooms" class="footer-link"><i class="fas fa-chevron-right me-2"></i>Rooms</a></li>
            <li class="mb-2"><a href="#amenities" class="footer-link"><i class="fas fa-chevron-right me-2"></i>Amenities</a></li>
            <li class="mb-2"><a href="#reviews" class="footer-link"><i class="fas fa-chevron-right me-2"></i>Reviews</a></li>
            <li class="mb-2"><a href="#contact" class="footer-link"><i class="fas fa-chevron-right me-2"></i>Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <h5 style="color: var(--gold); margin-bottom: 20px;">Contact Info</h5>
          <ul class="list-unstyled">
            <li class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color: var(--accent-orange);"></i>Tanigue St., Brgy. Bucana, Nasugbu, Batangas</li>
            <li class="mb-2"><i class="fas fa-phone me-2" style="color: var(--accent-orange);"></i><a href="tel:+639459862423" class="footer-link">0945 986 2423</a></li>
            <li class="mb-2"><i class="fab fa-facebook me-2" style="color: var(--accent-orange);"></i><a href="https://www.facebook.com/DAMPAsaTabingDagat" target="_blank" class="footer-link">DAMPA sa Tabing Dagat</a></li>
          </ul>
        </div>

        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <h5 style="color: var(--gold); margin-bottom: 20px;">Follow Us</h5>
          <div class="d-flex gap-2">
            <a href="https://www.facebook.com/DAMPAsaTabingDagat" target="_blank" class="social-icon">
              <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" class="social-icon">
              <i class="fab fa-instagram"></i>
            </a>
            <a href="#" class="social-icon">
              <i class="fab fa-twitter"></i>
            </a>
          </div>
        </div>
      </div>

      <hr style="border-color: rgba(255,255,255,0.1); margin: 40px 0 20px;">
      
      <div class="text-center">
        <p style="margin: 0; opacity: 0.8;">© 2025 DAMPA sa Tabing Dagat. All Rights Reserved.</p>
      </div>
    </div>
  </footer>

  <!-- Scroll to Top Button -->
  <button id="scrollTop" onclick="scrollToTop()">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>

    
    // Loading Animation
    window.addEventListener('load', () => {
      const loadingOverlay = document.getElementById('loadingOverlay');
      setTimeout(() => {
        loadingOverlay.classList.add('hide');
      }, 800);
    });

    // Smooth Scroll for Navigation Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
          // Close mobile menu if open
          const navbarCollapse = document.querySelector('.navbar-collapse');
          if (navbarCollapse.classList.contains('show')) {
            bootstrap.Collapse.getInstance(navbarCollapse).hide();
          }
        }
      });
    });

    // Navbar Scroll Effect
    let lastScroll = 0;
    const navbar = document.querySelector('.topnav');

    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset;

      // Add scrolled class
      if (currentScroll > 100) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }

      // Show/Hide Scroll to Top Button
      const scrollTopBtn = document.getElementById('scrollTop');
      if (currentScroll > 300) {
        scrollTopBtn.classList.add('show');
      } else {
        scrollTopBtn.classList.remove('show');
      }

      lastScroll = currentScroll;
    });

    // Scroll to Top Function
    function scrollToTop() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }

    // Book Now Function
    function openLogin() {
      window.location.href = "login.php";
    }

    // Search Functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
      searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          const searchTerm = this.value.toLowerCase();
          // Simple search implementation
          alert('Search functionality coming soon! Searching for: ' + searchTerm);
        }
      });
    }

    // Animate on Scroll (Simple Implementation)
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, observerOptions);

    // Observe all elements with data-aos attribute
    document.querySelectorAll('[data-aos]').forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(30px)';
      el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(el);
    });

    // Room Card Hover Effect Enhancement
    document.querySelectorAll('.room-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-15px) scale(1.02)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });

    // Amenity Item Click Effect
    document.querySelectorAll('.amenity-item').forEach(item => {
      item.addEventListener('click', function() {
        const icon = this.querySelector('i');
        icon.style.transform = 'rotateY(360deg) scale(1.2)';
        setTimeout(() => {
          icon.style.transform = 'rotateY(0) scale(1)';
        }, 600);
      });
    });

    // Interactive Button Ripple Effect
    document.querySelectorAll('.btn-primary-custom, .btn-book').forEach(button => {
      button.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.style.position = 'absolute';
        ripple.style.borderRadius = '50%';
        ripple.style.background = 'rgba(255,255,255,0.6)';
        ripple.style.width = ripple.style.height = '100px';
        ripple.style.left = (e.clientX - rect.left - 50) + 'px';
        ripple.style.top = (e.clientY - rect.top - 50) + 'px';
        ripple.style.animation = 'ripple 0.6s ease-out';
        ripple.style.pointerEvents = 'none';
        
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
      });
    });

    // Add CSS for ripple animation
    const style = document.createElement('style');
    style.textContent = `
      @keyframes ripple {
        from {
          transform: scale(0);
          opacity: 1;
        }
        to {
          transform: scale(2);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(style);

    // Counter Animation for Prices
    function animateCounter(element, target) {
      let current = 0;
      const increment = target / 50;
      const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        element.textContent = '₱' + Math.floor(current).toLocaleString();
      }, 20);
    }

    // Observe price badges
    const priceObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const priceText = entry.target.textContent.replace('₱', '').replace(',', '');
          const priceValue = parseInt(priceText);
          animateCounter(entry.target, priceValue);
          priceObserver.unobserve(entry.target);
        }
      });
    });

    document.querySelectorAll('.price-badge').forEach(badge => {
      priceObserver.observe(badge);
    });

    // Parallax Effect for Hero
    window.addEventListener('scroll', () => {
      const hero = document.querySelector('.hero');
      const scrolled = window.pageYOffset;
      if (hero) {
        hero.style.backgroundPositionY = scrolled * 0.5 + 'px';
      }
    });

    // Console Welcome Message
    console.log('%c🏖️ Welcome to DAMPA sa Tabing Dagat! ', 'background: #E48523; color: white; font-size: 20px; padding: 10px;');
    console.log('%cBook your perfect beach getaway today!', 'color: #BA3D03; font-size: 14px;');
  </script>
</body>
</html>