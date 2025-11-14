<?php
session_start();
include 'config.php';

// Blog Arama
$arama = isset($_GET['ara']) ? trim($_GET['ara']) : '';
$blogSorgu = $conn->prepare("SELECT * FROM blog_yazilari WHERE baslik LIKE CONCAT('%', ?, '%') ORDER BY tarih DESC");
$blogSorgu->bind_param("s", $arama);
$blogSorgu->execute();
$bloglar = $blogSorgu->get_result();

// Yorum Ekleme
$yorum_mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['yorum'])) {
    $yorum = trim($_POST['yorum']);
    $mail = $_SESSION['mail'];
    $tarih = date("Y-m-d H:i:s");
    $stmt = $conn->prepare("INSERT INTO yorumlar (mail, blog_id, yorum, tarih) VALUES (?, NULL, ?, ?)");
    $stmt->bind_param("sss", $mail, $yorum, $tarih);
    if ($stmt->execute()) {
        $yorum_mesaj = '<div class="alert success">Yorum eklendi!</div>';
    } else {
        $yorum_mesaj = '<div class="alert error">Hata: ' . $stmt->error . '</div>';
    }
}

// Yorumları Getir
$yorumlar = $conn->query("SELECT yorumlar.*, misafirler.ad, misafirler.soyad FROM yorumlar LEFT JOIN misafirler ON yorumlar.mail = misafirler.mail WHERE blog_id IS NULL ORDER BY tarih DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elif'in Gezi Günlüğü</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #2c3e50;
      --secondary: #34495e;
      --accent: #e74c3c;
      --accent-light: #ff6b6b;
      --bg: #f8f9fa;
      --text: #2d3436;
      --text-light: #636e72;
      --light: #ffffff;
      --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
    }

    a {
      text-decoration: none;
      color: inherit;
      transition: var(--transition);
    }

    /* Navigation */
    nav {
      background: var(--primary);
      padding: 1rem 5%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    nav.scrolled {
      padding: 0.5rem 5%;
      background: rgba(44, 62, 80, 0.95);
    }

    .logo {
      color: var(--light);
      font-size: 1.8rem;
      font-weight: 700;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
    }

    .logo i {
      margin-right: 10px;
      color: var(--accent);
    }

    .menu {
      display: flex;
      gap: 2rem;
    }

    .menu a {
      color: var(--light);
      font-weight: 500;
      position: relative;
      padding: 0.5rem 0;
    }

    .menu a:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--accent);
      transition: var(--transition);
    }

    .menu a:hover:after {
      width: 100%;
    }

    .menu-toggle {
      display: none;
      cursor: pointer;
      color: var(--light);
      font-size: 1.5rem;
    }

    /* Hero Section */
    .hero {
      height: 100vh;
      min-height: 600px;
      background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.7)), url('flags/ams1.webp') center/cover no-repeat;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--light);
      padding: 0 2rem;
      position: relative;
      overflow: hidden;
    }

    .hero-content {
      max-width: 800px;
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 1s ease forwards 0.3s;
    }

    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 1.5rem;
      line-height: 1.2;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
    }

    .hero p {
      font-size: 1.3rem;
      margin-bottom: 2rem;
      opacity: 0.9;
    }

    .scroll-down {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      color: var(--light);
      font-size: 1.5rem;
      animation: bounce 2s infinite;
      cursor: pointer;
    }

    /* Main Content */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 5%;
    }

    .section {
      padding: 6rem 0;
    }

    .section-title {
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
    }

    .section-title h2 {
      font-size: 2.5rem;
      color: var(--primary);
      display: inline-block;
    }

    .section-title h2:after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--accent);
    }

    /* About Section */
    .about {
      text-align: center;
      background: var(--light);
      border-radius: 10px;
      padding: 3rem;
      box-shadow: var(--shadow);
      margin-bottom: 4rem;
      transition: var(--transition);
    }

    .about:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .about p {
      font-size: 1.1rem;
      margin: 1.5rem 0;
      color: var(--text-light);
    }

    /* Blog Search */
    .search-box {
      text-align: center;
      margin: 3rem 0;
    }

    .search-form {
      display: flex;
      max-width: 500px;
      margin: 0 auto;
    }

    .search-input {
      flex: 1;
      padding: 12px 20px;
      border: 2px solid #ddd;
      border-radius: 30px 0 0 30px;
      font-size: 1rem;
      outline: none;
      transition: var(--transition);
    }

    .search-input:focus {
      border-color: var(--accent);
    }

    .search-btn {
      background: var(--accent);
      color: var(--light);
      border: none;
      padding: 0 25px;
      border-radius: 0 30px 30px 0;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
    }

    .search-btn:hover {
      background: var(--accent-light);
    }

    /* Blog List */
    .blog-list {
      margin: 3rem 0;
    }

    .blog-list h3 {
      font-size: 1.8rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
      text-align: center;
    }

    .blog-items {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 2rem;
    }

    .blog-item {
      background: var(--light);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
    }

    .blog-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .blog-item a {
      display: block;
      padding: 1.5rem;
      color: var(--text);
      font-weight: 500;
      position: relative;
    }

    .blog-item a:after {
      content: '→';
      position: absolute;
      right: 1.5rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--accent);
      opacity: 0;
      transition: var(--transition);
    }

    .blog-item:hover a:after {
      opacity: 1;
      right: 1rem;
    }

    /* Countries Section */
    .countries {
      margin: 4rem 0;
    }

    .country-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 1.5rem;
    }

    .country-card {
      background: var(--light);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: var(--shadow);
      transition: var(--transition);
      text-align: center;
      padding: 2rem 1rem;
      position: relative;
      z-index: 1;
    }

    .country-card:before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      opacity: 0;
      z-index: -1;
      transition: var(--transition);
    }

    .country-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .country-card:hover:before {
      opacity: 1;
    }

    .country-card:hover h4 {
      color: var(--light);
    }

    .country-card h4 {
      font-size: 1.3rem;
      margin-bottom: 0.5rem;
      transition: var(--transition);
    }

    /* Comments Section */
    .comments-section {
      background: var(--light);
      border-radius: 10px;
      padding: 3rem;
      box-shadow: var(--shadow);
      margin-top: 4rem;
    }

    .alert {
      padding: 12px 20px;
      border-radius: 5px;
      margin-bottom: 1.5rem;
      font-weight: 500;
    }

    .success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .comment-form {
      margin-bottom: 2rem;
    }

    .comment-form textarea {
      width: 100%;
      height: 120px;
      padding: 15px;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      resize: none;
      margin-bottom: 1rem;
      transition: var(--transition);
    }

    .comment-form textarea:focus {
      border-color: var(--accent);
      outline: none;
    }

    .btn {
      display: inline-block;
      background: var(--accent);
      color: var(--light);
      padding: 12px 30px;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      font-weight: 500;
      font-size: 1rem;
      transition: var(--transition);
      box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);
    }

    .btn:hover {
      background: var(--accent-light);
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(231, 76, 60, 0.4);
    }

    .btn-block {
      display: block;
      width: 100%;
      text-align: center;
    }

    .comment-list {
      margin-top: 2rem;
    }

    .comment-item {
      padding: 1.5rem 0;
      border-bottom: 1px solid #eee;
      display: flex;
      gap: 1.5rem;
    }

    .comment-item:last-child {
      border-bottom: none;
    }

    .comment-avatar {
      width: 50px;
      height: 50px;
      background: var(--primary);
      color: var(--light);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      font-size: 1.2rem;
      flex-shrink: 0;
    }

    .comment-content {
      flex: 1;
    }

    .comment-author {
      font-weight: 600;
      margin-bottom: 0.3rem;
      color: var(--primary);
    }

    .comment-text {
      color: var(--text-light);
      margin-bottom: 0.5rem;
    }

    .comment-date {
      font-size: 0.8rem;
      color: #aaa;
    }

    /* Footer */
    footer {
      background: var(--primary);
      color: var(--light);
      padding: 4rem 0 2rem;
      text-align: center;
    }

    .footer-content {
      max-width: 800px;
      margin: 0 auto;
      padding: 0 5%;
    }

    .social-links {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      margin: 2rem 0;
    }

    .social-links a {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: var(--transition);
    }

    .social-links a:hover {
      background: var(--accent);
      transform: translateY(-3px);
    }

    .copyright {
      margin-top: 2rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      font-size: 0.9rem;
      opacity: 0.8;
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {
        transform: translateY(0) translateX(-50%);
      }
      40% {
        transform: translateY(-20px) translateX(-50%);
      }
      60% {
        transform: translateY(-10px) translateX(-50%);
      }
    }

    /* Responsive */
    @media (max-width: 992px) {
      .hero h1 {
        font-size: 3rem;
      }
    }

    @media (max-width: 768px) {
      .menu {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 70px);
        background: var(--primary);
        flex-direction: column;
        align-items: center;
        padding: 2rem 0;
        transition: var(--transition);
      }

      .menu.active {
        left: 0;
      }

      .menu a {
        margin: 1rem 0;
        font-size: 1.2rem;
      }

      .menu-toggle {
        display: block;
      }

      .hero h1 {
        font-size: 2.5rem;
      }

      .hero p {
        font-size: 1.1rem;
      }

      .section {
        padding: 4rem 0;
      }

      .section-title h2 {
        font-size: 2rem;
      }
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2rem;
      }

      .about, .comments-section {
        padding: 2rem;
      }

      .country-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
      }
    }
  </style>
</head>
<body>
  <nav id="navbar">
    <a class="logo" href="index.php"><i class="fas fa-globe-europe"></i>Elif'in Günlüğü</a>
    <div class="menu-toggle" id="mobile-menu">
      <i class="fas fa-bars"></i>
    </div>
    <div class="menu" id="main-menu">
      <a href="index.php">Ana Sayfa</a>
      <a href="hakkimda.php">Hakkımda</a>
      <a href="misafir_kayıt.php">Kayıt Ol</a>
      <a href="giris.php">Giriş Yap</a>
    </div>
  </nav>

  <header class="hero">
    <div class="hero-content">
      <h1>Elif'in Gezi Günlüğü</h1>
      <p>Her ülke ayrı bir hikâye, her şehir yeni bir macera...</p>
    </div>
    <div class="scroll-down">
      <i class="fas fa-chevron-down"></i>
    </div>
  </header>

  <main class="container">
    <section class="section">
      <div class="about">
        <div class="section-title">
          <h2>Ben Kimim?</h2>
        </div>
        <p>Merhaba! Ben Elif. Gezdiğim yerleri, tattığım yemekleri ve keşfettiğim kültürleri burada paylaşıyorum. Dünya benim ilham kaynağım! Yeni yerler keşfetmek ve farklı kültürleri tanımak en büyük tutkum.</p>
        <a href="hakkimda.php" class="btn">Daha Fazla</a>
      </div>

      <div class="search-box">
        <form method="get" class="search-form">
          <input type="text" name="ara" placeholder="Blog başlığı ara..." value="<?php echo htmlspecialchars($arama); ?>" class="search-input">
          <button type="submit" class="search-btn">Ara</button>
        </form>
      </div>

      <div class="blog-list">
        <h3>Son Blog Yazıları</h3>
        <div class="blog-items">
          <?php while ($b = $bloglar->fetch_assoc()): ?>
            <div class="blog-item">
              <a href="blog_detay.php?id=<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['baslik']); ?></a>
            </div>
          <?php endwhile; ?>
        </div>
      </div>

      <div class="countries">
        <div class="section-title">
          <h2>Gezdiğim Ülkeler</h2>
        </div>
        <div class="country-grid">
          <div class="country-card">
            <h4>Türkiye</h4>
          </div>
          <div class="country-card">
            <h4>Portekiz</h4>
          </div>
          <div class="country-card">
            <h4>İtalya</h4>
          </div>
          <div class="country-card">
            <h4>Hollanda</h4>
          </div>
        </div>
      </div>

      <div class="comments-section">
        <div class="section-title">
          <h2>Yorumlar</h2>
        </div>
        <?php echo $yorum_mesaj; ?>
        
        <?php if (isset($_SESSION['mail'])): ?>
          <form method="post" class="comment-form">
            <textarea name="yorum" placeholder="Yorumunuzu buraya yazın..."></textarea>
            <button type="submit" class="btn">Gönder</button>
          </form>
        <?php else: ?>
          <a href="giris.php" class="btn btn-block">Yorum Yapmak İçin Giriş Yapın</a>
        <?php endif; ?>

        <div class="comment-list">
          <?php while ($y = $yorumlar->fetch_assoc()): ?>
            <div class="comment-item">
              <div class="comment-avatar"><?php echo substr($y['ad'], 0, 1) . substr($y['soyad'], 0, 1); ?></div>
              <div class="comment-content">
                <div class="comment-author"><?php echo htmlspecialchars($y['ad'] . ' ' . $y['soyad']); ?></div>
                <div class="comment-text"><?php echo htmlspecialchars($y['yorum']); ?></div>
                <div class="comment-date"><?php echo date('d.m.Y H:i', strtotime($y['tarih'])); ?></div>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="footer-content">
      <div class="logo"><i class="fas fa-globe-europe"></i>Elif'in Günlüğü</div>
      <p>Dünyayı keşfetmeye devam ediyoruz. Yeni maceralar için takipte kalın!</p>
      <div class="social-links">
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
        <a href="#"><i class="fab fa-pinterest"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
      <div class="copyright">
        &copy; 2025 Elif'in Gezi Günlüğü. Tüm hakları saklıdır.
      </div>
    </div>
  </footer>

  <script>
    // Mobile Menu Toggle
    const mobileMenu = document.getElementById('mobile-menu');
    const mainMenu = document.getElementById('main-menu');

    mobileMenu.addEventListener('click', () => {
      mainMenu.classList.toggle('active');
      mobileMenu.innerHTML = mainMenu.classList.contains('active') ? 
        '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
    });

    // Navbar Scroll Effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Smooth Scrolling
    document.querySelector('.scroll-down').addEventListener('click', (e) => {
      e.preventDefault();
      document.querySelector('.section').scrollIntoView({
        behavior: 'smooth'
      });
    });

    // Animation on scroll
    const animateOnScroll = () => {
      const elements = document.querySelectorAll('.blog-item, .country-card');
      elements.forEach(element => {
        const elementPosition = element.getBoundingClientRect().top;
        const screenPosition = window.innerHeight / 1.2;
        
        if (elementPosition < screenPosition) {
          element.style.opacity = '1';
          element.style.transform = 'translateY(0)';
        }
      });
    };

    // Set initial state for animation
    document.querySelectorAll('.blog-item, .country-card').forEach(element => {
      element.style.opacity = '0';
      element.style.transform = 'translateY(20px)';
      element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });

    window.addEventListener('scroll', animateOnScroll);
    window.addEventListener('load', animateOnScroll);
  </script>
</body>
</html>