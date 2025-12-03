<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>BoardApp | To-Do List Modern</title>

  <!-- MDBootstrap -->
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.css"
    rel="stylesheet"
  />

  <!-- Font & Icon -->
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap"
    rel="stylesheet"
  />
  <script src="https://kit.fontawesome.com/a2e0b0f1c4.js" crossorigin="anonymous"></script>

  <style>
    body {
      font-family: "Poppins", sans-serif;
      color: #333;
      scroll-behavior: smooth;
      overflow-x: hidden;
    }


    .navbar {
      background: rgba(255, 255, 255, 0.85) !important;
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }
    .navbar.scrolled {
      background: rgba(218, 153, 153, 0.95) !important;
    }
    .navbar-brand {
      font-weight: 700;
      color: #6a11cb !important;
    }
    .nav-link {
      color: #444 !important;
      font-weight: 500;
      transition: 0.3s;
    }
    .nav-link:hover {
      color: #2575fc !important;
    }

    /* 🌌 Hero Section (Animated Gradient Background) */
    .hero {
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      position: relative;
      background: linear-gradient(-45deg, #eae3f2, #bfcfeb, #ff758c, #42e695);
      background-size: 400% 400%;
      animation: gradientMove 10s ease infinite;
    }

    @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .hero h1 {
      font-weight: 700;
      font-size: 3rem;
      margin-bottom: 1rem;
    }
    .hero p {
      font-size: 1.1rem;
      opacity: 0.95;
      max-width: 650px;
    }
    .hero img {
      max-width: 400px;
      margin-top: 2.5rem;
      border-radius: 16px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
      animation: float 3s ease-in-out infinite;
    }

    .btn-light {
      color: #2575fc;
      font-weight: 600;
      border-radius: 30px;
      padding: 10px 30px;
      background: white;
      transition: 0.3s;
    }
    .btn-light:hover {
      background: #f0f0ff;
      transform: translateY(-2px);
    }

    /* 💫 Section */
    section {
      padding: 100px 0;
    }

    /* 🔹 Alternating Modern Backgrounds */
    #about {
      background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
    }
    #features {
      background: linear-gradient(135deg, #c9ffbf 0%, #ffafbd 100%);
    }
    #benefits {
      background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
    }

    .section-title {
      font-weight: 700;
      margin-bottom: 20px;
      color: #2c3e50;
    }
    .section-subtitle {
      color: #6c757d;
      font-size: 1.1rem;
      max-width: 700px;
      margin: 0 auto 40px;
    }

    /* 🖼️ Images */
    .about-img {
      border-radius: 20px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }
    .about-img:hover {
      transform: scale(1.03);
    }

    /* 🔸 Cards */
    .card {
      border: none;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
    }
    .feature-icon {
      font-size: 2.5rem;
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 15px;
    }

    /* 🌀 Scroll Fade Animation */
    .fade-in {
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.8s ease;
    }
    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }

    /* 🌙 Footer */
    footer {
      background: #fff;
      padding: 30px 0;
      text-align: center;
      color: #555;
      border-top: 1px solid #eee;
    }

    /* ✨ Animations */
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="{{ route('landing') }}">🗓️ BoardApp</a>
      <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarNav">
        <i class="fas fa-bars"></i>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-center">
          <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
          <li class="nav-item"><a class="nav-link" href="#benefits">Kegunaan</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('boards.index') }}">Board</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('profile.show') }}">Profil</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <h1> Buat Hidupmu Lebih Teratur </h1>
    <p>BoardApp: To-do list modern dengan tampilan kekinian dan pengalaman yang memotivasi kamu setiap hari.</p>
    <a href="#about" class="btn btn-light mt-3">Pelajari Lebih Lanjut</a>
    <img src="https://i.pinimg.com/736x/d9/0c/c5/d90cc57de6419a30d0b4366fcc8e1d49.jpg" alt="hero illustration">
  </section>

  <!-- About -->
  <section id="about" class="fade-in">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0">
          <img src="https://i.pinimg.com/1200x/41/e4/8f/41e48f226597daf5235a91aabd887093.jpg" alt="about" class="about-img w-100">
        </div>
        <div class="col-md-6">
          <h2 class="section-title">Apa itu BoardApp?</h2>
          <p>TodoList membantu kamu mengatur tugas dengan cara yang mudah,dan efisien. Cocok buat pelajar, pekerja, dan siapa pun yang ingin produktif tanpa stres.</p>
          <a href="{{ route('boards.index') }}" class="btn btn-primary mt-3">Mulai Sekarang 🚀</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="fade-in text-center text-dark">
    <div class="container">
      <h2 class="section-title">Fitur Unggulan</h2>
      <p class="section-subtitle">Kami membuat manajemen waktu terasa menyenangkan dan berwarna 🎨</p>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card p-4">
            <i class="fas fa-columns feature-icon"></i>
            <h5>Manajemen Board</h5>
            <p>Kelola proyek dan to-do list kamu dengan sistem visual yang intuitif.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4">
            <i class="fas fa-users feature-icon"></i>
            <h5>Kolaborasi Tim</h5>
            <p>Bagikan tugas dan capai target bersama rekanmu secara real-time.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card p-4">
            <i class="fas fa-bullseye feature-icon"></i>
            <h5>Target Harian</h5>
            <p>Motivasi diri dengan target dan progres visual yang menyenangkan.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Benefits -->
  <section id="benefits" class="fade-in">
    <div class="container">
      <div class="row align-items-center flex-md-row-reverse">
        <div class="col-md-6 mb-4 mb-md-0">
          <img src="https://i.pinimg.com/736x/0b/49/45/0b49457beec5086d10058827ed8b121c.jpg" alt="benefits" class="about-img w-100">
        </div>
        <div class="col-md-6">
          <h2 class="section-title">Kenapa Harus BoardApp?</h2>
          <ul class="text-muted list-unstyled">
            <li>🎨 Tampilan aesthetic yang menyenangkan dilihat.</li>
            <li>⚡ Mudah digunakan dengan pengalaman interaktif.</li>
            <li>🤝 Cocok untuk kerja tim maupun individu.</li>
            <li>💡 Membuat produktivitas jadi kebiasaan positif.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>© {{ date('Y') }} <strong>BoardApp</strong>  🌟</p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.3.0/mdb.min.js"></script>
  <script>
    const elements = document.querySelectorAll(".fade-in");
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add("visible");
      });
    });
    elements.forEach(el => observer.observe(el));

    // Navbar blur saat scroll
    window.addEventListener("scroll", () => {
      const nav = document.querySelector(".navbar");
      nav.classList.toggle("scrolled", window.scrollY > 50);
    });
  </script>
</body>
</html>
