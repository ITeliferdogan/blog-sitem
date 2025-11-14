<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Misafir Kayıt</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('flags/t1.jpeg');
            background-size: cover;
            background-position: center;
            margin: 0;
            padding: 0;
            color: #333;
        }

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

        .container {
            width: 90%;
            max-width: 500px;
            margin: 100px auto 30px;
            padding: 30px;
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.25);
            color: #fff;
        }

        input[type="text"], input[type="email"], input[type="number"], input[type="password"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            color: black;
        }

        .custom-multiselect {
            position: relative;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            cursor: pointer;
            margin-bottom: 15px;
            user-select: none;
            color: #333;
        }

        .custom-multiselect span {
            display: block;
            color: #333;
        }

        .dropdown-options {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ccc;
            background-color: white;
            z-index: 10;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .dropdown-options label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: black;
        }

        .dropdown-options input {
            margin-right: 8px;
        }

        input[type="submit"], .admin-button {
            width: 100%;
            padding: 12px;
            background-color: rgb(49, 48, 53);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        input[type="submit"]:hover, .admin-button:hover {
            background-color: rgb(78, 82, 81);
        }
    </style>
</head>
<body>
<nav>
    <div class="nav-container">
        <a href="index.php" class="logo">ElfTravel</a>
        <div class="nav-links">
            <a href="hakkimda.php"><i class="fas fa-user"></i> Hakkımda</a>
            <a href="index.php"><i class="fas fa-home"></i> Ana Sayfa</a>
            <a href="misafir_kayit.php"><i class="fas fa-user-plus"></i> Kayıt Ol</a>
            <a href="giris.php"><i class="fas fa-sign-in-alt"></i> Giriş</a>
        </div>
    </div>
</nav>

<div class="container">
    <h2>Kayıt Formu</h2>
    <form method="post" action="misafir_kayit_islem.php">
        Ad: <input type="text" name="ad" required><br>
        Soyad: <input type="text" name="soyad" required><br>
        Mail: <input type="email" name="mail" required><br>
        Şifre: <input type="password" name="sifre" required><br>
        Yaş: <input type="number" name="yas" required><br>

        Meslek:
        <select name="meslek_id" required>
            <?php
            $meslekler = $conn->query("SELECT * FROM meslekler");
            while($row = $meslekler->fetch_assoc()) {
                echo "<option value='{$row['meslek_adi']}'>{$row['meslek_adi']}</option>";
            }
            ?>
        </select><br>

        <label for="ilgialani">İlgi Alanları:</label>
        <div class="custom-multiselect" onclick="toggleDropdown()">
            <span id="selected-interests">İlgi alanı seçin...</span>
            <div class="dropdown-options" id="interest-options">
                <?php
                $ilgiler = $conn->query("SELECT * FROM ilgialanlari");
                while($row = $ilgiler->fetch_assoc()) {
                    echo "<label><input type='checkbox' name='ilgialani[]' value='{$row['id']}'> {$row['ilgialani_adi']}</label>";
                }
                ?>
            </div>
        </div>

        <input type="submit" value="Kayıt Ol">
    </form>
<br>
    <a href="giris.php" class="admin-button">Zaten üye misiniz? Giriş Yap</a>
</div>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('interest-options');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(e) {
    const target = e.target;
    const dropdown = document.getElementById('interest-options');
    const container = document.querySelector('.custom-multiselect');

    if (!container.contains(target)) {
        dropdown.style.display = 'none';
    } else {
        updateSelectedText();
    }
});

function updateSelectedText() {
    const checkboxes = document.querySelectorAll('#interest-options input[type="checkbox"]:checked');
    const selected = Array.from(checkboxes).map(cb => cb.parentElement.textContent.trim());
    document.getElementById('selected-interests').textContent = selected.length > 0 ? selected.join(', ') : 'İlgi alanı seçin...';
}
</script>

</body>
</html>
