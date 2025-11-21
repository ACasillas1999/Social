<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto-Grupo Ascencio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="theme.css">
    <link rel="icon" type="image/png" href="Img/focoRecurso.jpg">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap">
</head>
<body>

<div class="container">
  <div class="head__section">
    <div >
      <img src="Img/Logo_clasicoBlanco.png" alt="Logo de Grupo Ascencio">
    </div>
    <h1>@grupoascencio</h1>
    <p>Líderes en la industria eléctrica, ferretera, iluminación y comercial</p>
  </div>

  

  <div class="social__links">
    <ul>
        <li>
            <a href="https://www.grupoascencio.com.mx/" target="_blank">
                <i class="fas fa-globe"></i>
                <span>Nuestra Web</span>
            </a>
        </li>
        <li>
            <a href="https://api.whatsapp.com/send/?phone=3339010653&text&type=phone_number&app_absent=0" target="_blank">
            <i class="fab fa-whatsapp"></i>
                <span>Atención a Clientes</span>
            </a>
        </li>

        <li>
            <a href="https://mx.linkedin.com/company/grupo-a-scencio" target="_blank">
            <i class="fab fa-linkedin-in"></i>
                <span>Linkedin</span>
            </a>
        </li>

        <li>
            <a href="https://www.instagram.com/grupoascencio/" target="_blank">
                <i class="fab fa-instagram"></i>
                <span>Instagram</span>
            </a>
        </li>
        
        <li>
            <a href="https://www.facebook.com/grupoascencio" target="_blank">
                <i class="fab fa-facebook-f"></i>
                <span>Facebook</span>
            </a>
        </li>
        <li>
            <a href="https://www.tiktok.com/@grupoascencio" target="_blank">
                <i class="fab fa-tiktok"></i>
                <span>TikTok</span>
            </a>
        </li>
        <li>
            <a href="https://www.youtube.com/@grupoascencio839" target="_blank">
                <i class="fab fa-youtube"></i>
                <span>Youtube</span>
            </a>
        </li>
    </ul>
</div>
    <p></p>


  <!-- New Share Box -->
  <!--<div class="share-box">
    <input type="checkbox" id="share-menu" class="share-menu-tg">
    <label for="share-menu" class="share-menu-label">
      <i class="fa fa-share-alt"></i>
    </label>
    <ul class="share-menu">
      <li class="share-menu-item">
        <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.grupoascencio.com.mx" id="facebook-share" target="_blank"><i class="fab fa-facebook"></i></a>
      </li>
      <li class="share-menu-item">
        <a href="https://twitter.com/intent/tweet?url=https://www.grupoascencio.com.mx&text=Descubre%20Grupo%20Ascencio" id="twitter-share" target="_blank"><i class="fab fa-twitter"></i></a>
      </li>
      <li class="share-menu-item">
        <a href="mailto:?subject=Conoce%20Grupo%20Ascencio&body=Visita%20https://www.grupoascencio.com.mx" id="google-plus-share" target="_blank"><i class="fab fa-google-plus"></i></a>
      </li>

      <li class="share-menu-item">
        <a href="https://api.whatsapp.com/send/?phone=3339010653&text&type=phone_number&app_absent=0" id="google-plus-share" target="_blank"><i class="fab fa-google-plus"></i></a>
      </li>
    </ul>
  </div>-->

<!--------https://api.whatsapp.com/send/?phone=3339010653&text&type=phone_number&app_absent=0--------------->

<div class="wrapper">
  <div id="main-div">
    <div id="main-button" class="wave">
      <i class="fas fa-share-alt"></i> <!-- Aquí agregamos el ícono deseado -->
    </div>
    <button><i class="fas fa-phone-alt"></i> Comparte en</button>
    
    <!-- Snapchat -->
    <a href="#" onclick="openSnapchat()" class="snapchat-color">
    <i class="fab fa-snapchat-ghost"></i>
</a>

    
    <!-- Facebook -->
    <a href="https://www.facebook.com/sharer/sharer.php?u=http://contacto.grupoascencio.com.mx" class="facebook-color">
      <i class="fab fa-facebook-f"></i></a>
    
    <!-- LinkedIn -->
    <a href="https://www.linkedin.com/shareArticle?mini=true&url=http://contacto.grupoascencio.com.mx" class="linkedin-color">
      <i class="fab fa-linkedin-in"></i></a>
    
    <!-- WhatsApp -->
    <a href="https://api.whatsapp.com/send?text=https://http://contacto.grupoascencio.com.mx" class="whatsapp-color">
      <i class="fab fa-whatsapp"></i></a>
    
    <!-- Messenger -->
    <a href="#" onclick="openApp('fb-messenger://share?link=http://contacto.grupoascencio.com.mx', 'http://m.me/grupoascencio', 'https://play.google.com/store/apps/details?id=com.facebook.orca')" class="messenger-color">
      <i class="fab fa-facebook-messenger"></i></a>
  </div>
</div>

<script>
function openSnapchat() {
    var appUrl = 'snapchat://creativeKitWeb/camera/1?attachmentUrl=http://contacto.grupoascencio.com.mx';
    var fallbackUrl = 'https://www.snapchat.com/scan?attachmentUrl=http%3A%2F%2Fcontacto.grupoascencio.com.mx';
    var storeUrl = 'https://play.google.com/store/apps/details?id=com.snapchat.android';

    var start = Date.now();

    // Intentar abrir la aplicación de Snapchat
    window.location.href = appUrl;

    // Si no se abre la aplicación, redirigir a la web después de un retraso
    setTimeout(function() {
        if (Date.now() - start < 1500) {
            // Redirigir a la versión web o a la tienda de aplicaciones
            window.location.href = fallbackUrl;
        }
    }, 1000);
}
</script>
<script>
  function openApp(appUrl, webUrl, storeUrl) {
    // Intentar abrir la app
    window.location = appUrl;

    // Fallback a la versión web o la tienda de aplicaciones si la app no está instalada
    setTimeout(function() {
      if (!document.hidden) {
        window.location = webUrl;  // Fallback a la versión web
      }
    }, 1500); // Espera para comprobar si se abrió la app

    // Fallback a la tienda de aplicaciones si la app no está instalada
    setTimeout(function() {
      if (!document.hidden) {
        window.location = StoreURL;  // Redirige a la tienda de aplicaciones
      }
    }, 2500); // Espera más para redirigir a la tienda
  }
</script>



  <!--<button data-testid="UrlClipboardCopy" class="share-on-socials__copy-to-clipboard-button pl-3 w-[92%] h-[60px] rounded-sm border border-[#e0e2d9] hover:bg-[#f3f3f1]"><div class="flex justify-between items-center"><div class="flex items-center" data-testid="UrlPreview"><div class="w-5 mr-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 25" height="25" style="display: block; width: auto;"><path d="M13.5108 5.85343L17.5158 1.73642L19.8404 4.11701L15.6393 8.12199H21.5488V11.4268H15.6113L19.8404 15.5345L17.5158 17.8684L11.7744 12.099L6.03299 17.8684L3.70842 15.5438L7.93745 11.4361H2V8.12199H7.90944L3.70842 4.11701L6.03299 1.73642L10.038 5.85343V0H13.5108V5.85343ZM10.038 16.16H13.5108V24.0019H10.038V16.16Z" fill="#43E660"></path></svg></div><div class="flex pl-2 items-center"><p>linktr.ee/</p><p>grupoascencio</p></div></div><div class="flex h-full rounded-sm w-24 justify-center items-center"><p color="#000000">Copy</p></div></div></button>-->

    <script>
       var mainDiv = document.getElementById('main-button');
mainDiv.addEventListener('click', function(){
  this.children.item(0).classList.toggle('fa-times');
  this.classList.toggle('open');
});
    </script>

 <!-- <div class="share__page">
    <button onclick="compartirPagina()">Compartir esta página</button>
  </div>-->
</div>

<script>
  function compartirEnlace(enlace, mensaje) {
    if (navigator.share) {
      navigator.share({
        title: 'Grupo Ascencio',
        text: mensaje,
        url: enlace
      }).catch(console.error);
    } else {
      alert('La función de compartir no está disponible en este dispositivo. Utiliza los enlaces a redes sociales.');
    }
  }

  function compartirPagina() {
    const url = window.location.href;
    const mensaje = 'Descubre Grupo Ascencio, líderes en la industria eléctrica, ferretera, iluminación y comercial. ¡Visítanos!';
    
    if (navigator.share) {
      navigator.share({
        title: 'Grupo Ascencio',
        text: mensaje,
        url: url
      }).catch(console.error);
    } else {
      window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(mensaje)}`, '_blank');
    }
  }
</script>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    var p = document.querySelector('.head__section p');
    if (p) {
      p.textContent = 'Líderes en la industria eléctrica, ferretera, iluminación y comercial';
    }
  });
  
</script>

</body>
</html>
