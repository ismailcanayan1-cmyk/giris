<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>15 Bileşenli Kapsamlı PHP Formu</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .form-container { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        input[type="text"], input[type="email"], input[type="password"], input[type="number"],
        input[type="date"], input[type="time"], input[type="url"], select, textarea {
            width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
        }
        .inline-label { display: inline; font-weight: normal; margin-right: 15px; cursor: pointer;}
        .success-msg { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn-submit { background-color: #007bff; color: white; }
        .btn-submit:hover { background-color: #0056b3; }
        .btn-reset { background-color: #6c757d; color: white; margin-left: 10px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Kayıt ve Profil Formu</h2>

    <?php
    // Formun gönderilip gönderilmediğini kontrol eden PHP bloğu
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        echo '<div class="success-msg">Harika! Form başarıyla gönderildi ve PHP tarafından yakalandı.</div>';
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label for="ad_soyad">1. Adınız Soyadınız (Text)</label>
            <input type="text" id="ad_soyad" name="ad_soyad" placeholder="Örn: Ahmet Yılmaz" required>
        </div>

        <div class="form-group">
            <label for="eposta">2. E-posta Adresiniz (Email)</label>
            <input type="email" id="eposta" name="eposta" placeholder="ornek@mail.com" required>
        </div>

        <div class="form-group">
            <label for="sifre">3. Şifreniz (Password)</label>
            <input type="password" id="sifre" name="sifre" required>
        </div>

        <div class="form-group">
            <label for="yas">4. Yaşınız (Number)</label>
            <input type="number" id="yas" name="yas" min="18" max="100" placeholder="18-100 arası">
        </div>

        <div class="form-group">
            <label for="web_sitesi">5. Kişisel Web Siteniz (URL)</label>
            <input type="url" id="web_sitesi" name="web_sitesi" placeholder="https://...">
        </div>

        <div class="form-group">
            <label for="dogum_tarihi">6. Doğum Tarihiniz (Date)</label>
            <input type="date" id="dogum_tarihi" name="dogum_tarihi">
        </div>

        <div class="form-group">
            <label for="uygun_saat">7. Sizi Arayabileceğimiz Saat (Time)</label>
            <input type="time" id="uygun_saat" name="uygun_saat">
        </div>

        <div class="form-group">
            <label for="favori_renk">8. Profil Temanız İçin Favori Renginiz (Color)</label>
            <input type="color" id="favori_renk" name="favori_renk" value="#007bff">
        </div>

        <div class="form-group">
            <label for="deneyim_puani">9. Bilgisayar Kullanım Seviyeniz (Range)</label>
            <input type="range" id="deneyim_puani" name="deneyim_puani" min="1" max="10" value="5">
        </div>

        <div class="form-group">
            <label for="ozgecmis">10. Özgeçmişiniz (File)</label>
            <input type="file" id="ozgecmis" name="ozgecmis" accept=".pdf, .doc, .docx">
        </div>

        <div class="form-group">
            <label for="sehir">11. Yaşadığınız Şehir (Select)</label>
            <select id="sehir" name="sehir">
                <option value="">Lütfen Seçiniz...</option>
                <option value="istanbul">İstanbul</option>
                <option value="ankara">Ankara</option>
                <option value="izmir">İzmir</option>
                <option value="sakarya">Sakarya</option>
            </select>
        </div>

        <div class="form-group">
            <label>12. Cinsiyetiniz (Radio)</label>
            <input type="radio" id="cins_kadin" name="cinsiyet" value="Kadin">
            <label for="cins_kadin" class="inline-label">Kadın</label>
            
            <input type="radio" id="cins_erkek" name="cinsiyet" value="Erkek">
            <label for="cins_erkek" class="inline-label">Erkek</label>
        </div>

        <div class="form-group">
            <label>13. İlgi Alanlarınız (Checkbox)</label>
            <input type="checkbox" id="ilgi_yazilim" name="ilgialanlari[]" value="Yazılım">
            <label for="ilgi_yazilim" class="inline-label">Yazılım</label>
            
            <input type="checkbox" id="ilgi_tasarim" name="ilgialanlari[]" value="Tasarım">
            <label for="ilgi_tasarim" class="inline-label">Tasarım</label>
        </div>

        <div class="form-group">
            <label for="hakkinda">14. Kendinizden Kısaca Bahsedin (Textarea)</label>
            <textarea id="hakkinda" name="hakkinda" rows="4" placeholder="Buraya yazabilirsiniz..."></textarea>
        </div>

        <input type="hidden" name="form_kayit_no" value="987654321">

        <hr>

        <div class="form-group">
            <button type="submit" class="btn btn-submit">Formu Kaydet</button>
            <button type="reset" class="btn btn-reset">Tümünü Temizle</button>
        </div>

    </form>
</div>

</body>
</html>
