<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Hakkımda</title>
    <style>
        /* Sıfırlama */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', sans-serif;
    min-height: 100vh;
    background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    color: white;
}

.overlay {
    background-color: rgba(0, 0, 0, 0.5); /* okunabilirlik için karartma */
    padding: 30px;
    border-radius: 10px;
    max-width: 800px;
    width: 100%;
    text-align: center;
}

h1 {
    font-size: 36px;
    margin-bottom: 15px;
}

p {
    font-size: 18px;
    line-height: 1.6;
}

@media (max-width: 768px) {
    h1 {
        font-size: 28px;
    }

    p {
        font-size: 16px;
    }
}

@media (max-width: 480px) {
    .overlay {
        padding: 20px;
    }

    h1 {
        font-size: 24px;
    }

    p {
        font-size: 14px;
    }
}

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

/* Navigation */
nav {
    background-color: #121212;
    width: 100%;
    padding: 12px 0;
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5);
}

.nav-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.logo {
    color: #ffcc00;
    font-weight: bold;
    font-size: 1.5rem;
    text-decoration: none;
}

.nav-links {
    display: flex;
    gap: 20px;
}

.nav-links a {
    color: #e0e0e0;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
    transition: color 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-links a:hover {
    color: #90caf9;
    text-shadow: 0 0 5px rgba(144, 202, 249, 0.7);
}

.nav-links a i {
    font-size: 1rem;
}

        .container {
    max-width: 800px;
    margin: 50px auto;
    background-color: rgba(255, 255, 255, 0.6); /* Yarı saydam beyaz */
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    text-align: center;
    
    /* Blur efekti */
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); /* Safari için */
    
    /* Düzgün kenar ve yumuşaklık */
    border: 1px solid rgba(255, 255, 255, 0.3);
}


        .container img {
            width: 200px;
            height: auto;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .container h2 {
            color: #00796b;
            margin-bottom: 15px;
        }

        .container p {
            font-size: 18px;
            line-height: 1.6;
            color: #333;
        }
        nav {
    background-color: #121212; /* Daha koyu arka plan */
    padding: 12px 0;
    border-bottom: 3px solid #ffcc00;

    text-align: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5); /* Derinlik efekti */
}

nav a {
    color: #e0e0e0; /* Açık gri yazı */
    text-decoration: none;
    margin: 0 18px;
    font-weight: bold;
    font-size: 16px;
    transition: color 0.3s ease;
}

nav a:hover {
    color: #90caf9; /* Mavi tonlu hover efekti */
    text-shadow: 0 0 5px rgba(144, 202, 249, 0.7);
}


        nav a:first-child {
            margin-left: 0;
        }

        nav a:last-child {
            margin-right: 0;
        }

        /* Contact Section */
       .contact-section {
    background-color: rgba(255, 255, 255, 0.6); /* Yarı saydam beyaz */
    padding: 30px;
    margin: 50px auto;
    max-width: 800px;
    border-radius: 10px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    text-align: center;

    /* Blur efekti */
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); /* Safari için */

    /* Kenar çizgisi ile daha yumuşak görünüm */
    border: 1px solid rgba(255, 255, 255, 0.3);
}


        .contact-section h3 {
            color: #00796b;
            margin-bottom: 15px;
        }

        .contact-section p {
            font-size: 18px;
            color: #333;
        }

        .contact-section a {
            font-size: 18px;
            color: #1e3c72;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .contact-section a:hover {
            color: #ffcc00;
        }
    </style>
</head>
<body>

<!-- Navigation Menu -->
<!-- Navigation -->
<nav>
    <div class="nav-container">
        <a href="index.php" class="logo">ElfTravel</a>
        <div class="nav-links">
            <a href="hakkimda.php"><i class="fas fa-user"></i> Hakkımda</a>
            <a href="index.php"><i class="fas fa-home"></i> Ana Sayfa</a>
            <a href="giris.php"><i class="fas fa-user-plus"></i> Kayıt Ol</a>
            
        </div>
    </div>
</nav>
<!-- About Section -->
<div class="container">
    <img src="flags/ben.jpg" alt="Elif Erdoğan">
    <h2>Merhaba! Ben Elif Erdoğan</h2>
    <p>
        Seyahat etmeyi, keşfetmeyi ve öğrendiklerimi paylaşmayı seviyorum. Bu blogda hem kendi deneyimlerimi hem de tanıştığım insanların ilginç hikayelerini paylaşıyorum.
        Yeni kültürler, yemekler ve coğrafyalarla tanışmak beni heyecanlandırıyor. Umarım paylaştıklarım sizlere de ilham olur!
    </p>
</div>

<!-- Contact Section -->
<div class="contact-section">
    <h3>Bana Buradan Ulaşabilirsiniz</h3>
    <p>Herhangi bir soru ya da öneriniz için bana e-posta gönderebilirsiniz.</p>
    <p><a href="mailto:elif.erdogan367@gmail.com">elif.erdogan367@gmail.com</a></p>
</div>

</body>
</html>
