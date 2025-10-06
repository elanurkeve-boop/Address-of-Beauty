<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address of Beauty</title>

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery-js/1.4.0/css/lightgallery.min.css">
      
    <link rel="stylesheet" href="css/style2.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>
<body> 
  <div class="container" id="signIn">
   <div class="form-box login">
    <form method="post" >
      <h1>Giriş yap</h1>
     <div class="input-box">
      <input type="text" name="uName" placeholder="Kullanıcı Adı" required>
     <i class="fa-solid fa-user"></i>
     </div>
     <div class="input-box">
      <input type="password" id="password" placeholder="Şifre" required>
      <i class="fa-solid fa-lock"></i>
     </div>
     <div class="forgot-link">
      <a href="#">Şifrenizimi unuttunuz?</a>
     </div>
     <button type="submit" class="btn" name="signIn" >Giriş yap</button>
     <p>Veya sosyal platformlarla giriş yapın</p>
     <div class="social-icons">
      <a href="#"><i class="fa-brands fa-google"></i></a>
       <a href="#"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-github"></i></a>
         <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
     </div>
    </form>
   </div> 
   <div class="form-box register" id="signUp">
    <form method="post" action="register.php">
      <h1>Kayıt ol</h1>
     <div class="input-box">
      <input type="text" name="uName" placeholder="Kullanıcı Adı" required>
     <i class="fa-solid fa-user"></i>
     </div>
     <div class="input-box">
      <input type="email" name="email" placeholder="E-posta" required>
     <i class="fa-solid fa-envelope"></i>
     </div>
     <div class="input-box">
      <input type="password" id="password" placeholder="Şifre" required>
      <i class="fa-solid fa-lock"></i>
     </div>
     <button type="submit" class="btn" name="signUp" >Kayıt ol</button>
     <p>Veya sosyal platformlarla giriş yapın</p>
     <div class="social-icons">
      <a href="#"><i class="fa-brands fa-google"></i></a>
       <a href="#"><i class="fa-brands fa-facebook"></i></a>
        <a href="#"><i class="fa-brands fa-github"></i></a>
         <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
     </div>
    </form>
   </div>

   <div class="toggle-box">
    <div class="toggle-panel toggle-left">
      <h1>Merhaba hoşgeldiniz!</h1>
      <p>Bir hesabın yok mu?</p>
      <button class="btn register-btn">Kayıt ol</button>
    </div>
    <div class="toggle-panel toggle-right">
      <h1>Tekrar hoşgeldiniz!</h1>
      <p>Zaten bir hesabın var mı?</p>
      <button class="btn login-btn">Giriş yap</button>
    </div>
   </div>
  </div>
</body>
 <script src="js/script2.js"></script>
</html>