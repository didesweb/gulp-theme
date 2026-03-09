document.addEventListener("DOMContentLoaded", function () { 
  /*function crearCookie(nombre, valor){
    valor = escape(valor);
    var hoy = new Date();
    hoy.setMonth(hoy.getMonth() + 120);
    document.cookie = nombre+"="+valor+";expires="+hoy.toUTCString()+";domain=."+window.location.hostname+";path=/; SameSite=None; Secure";
    document.cookie = nombre+"="+valor+";path=/";
  }*/
  function crearCookie(nombre, valor){
    valor = escape(valor);
    var hoy = new Date();
    hoy.setMonth(hoy.getMonth() + 120);
    document.cookie = nombre + "=" + valor + ";expires=" + hoy.toUTCString() + ";path=/;SameSite=Lax";
  }

  function borrarCookie(nombre){
    var hoy = new Date();
    hoy.setMonth(hoy.getMonth() - 1);
    document.cookie = nombre+"=x;expires="+hoy.toUTCString()+";domain=."+window.location.hostname+";path=/; SameSite=None; Secure";
  }
  function borrarCookieNotSecure(nombre){
    document.cookie = nombre+'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
  }
  function getCookie(nombre){
    var cookies = document.cookie;
    var cookieArr = cookies.split("; "); 
    for(var i=0; i < cookieArr.length; i++){
      var parArr = cookieArr[i].split("=");
      cookieArr[i] = parArr;    
      if( parArr[0] === nombre){
        return unescape(parArr[1]);
      }
    }
    return undefined;
  }
  var showcookies = document.getElementById("cookies");
  var showconfigcookies = document.getElementById("modal-cookies");
  var aceptarcookies = document.getElementById("aceptar-cookies");
  var configurarcookies = document.getElementById("configurar-cookies");
  var guardarcookies = document.getElementById("guardar-cookies");
  var hiddencookies = document.getElementById("hidden-cookies");
  var catapultcookie1 = document.getElementById("catapultCookie1");
  var catapultcookie2 = document.getElementById("catapultCookie2");
  var catapultcookie3 = document.getElementById("catapultCookie3");
  var catapultcookie4 = document.getElementById("catapultCookie4");
  var catapultcookie5 = document.getElementById("catapultCookie5");
  var aceptarTodasCookies = document.getElementById("aceptar-todas-cookies");

  function showCookies() {
    if (showcookies) {
        // window.onscroll = function() {
          showcookies.style.cssText = "display: block;";
        // };
      }
  }
  function hideCookies() {
    if (showcookies) {
        showcookies.style.cssText = "display: none;";
      }
  }
  function showConfigCookies() {
      if (showconfigcookies) {
        showconfigcookies.style.cssText = "display: block;";
      }
      if (showcookies) {
        showcookies.style.cssText = "display: none;";
      }
  }
  function hideConfigCookies() {
      showconfigcookies.style.cssText = "display: none;";
  }
  function showHiddenCookies() {
      hiddencookies.style.cssText = "display: block;";
  }
  function hideHiddenCookies() {
      hiddencookies.style.cssText = "display: none;";
  }
  if (configurarcookies) { 
    configurarcookies.addEventListener("click",function(e){
        showConfigCookies();
        hideCookies()
    },false);
  }

  if (aceptarTodasCookies) { 
    aceptarTodasCookies.addEventListener("click", function () {
      const cookies = document.querySelectorAll('input.cookies');
      cookies.forEach(input => {
        if (!input.checked) {
          const span = input.nextElementSibling;
          if (span) span.click();
        }
      });

    }, false);
  }

  if (guardarcookies) {
    guardarcookies.addEventListener("click",function(e){
        hideConfigCookies();
        showHiddenCookies();
        if (catapultcookie1) {
          if (catapultcookie1.checked == 0) {
            document.cookie = "necessary_cookies" +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            borrarCookieNotSecure("necessary_cookies", 1);
            borrarCookie("necessary_cookies", 1);
          }else{    
            crearCookie("necessary_cookies", 1);
          }
        }
        if (catapultcookie2) {
          if (catapultcookie2.checked == 0) {
            document.cookie = "preferences_cookies" +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            borrarCookieNotSecure("preferences_cookies", 1);
            borrarCookie("preferences_cookies", 1);
          }else{    
            crearCookie("preferences_cookies", 1);
          }
        }
        if (catapultcookie3) {
          if (catapultcookie3.checked == 0) {
            document.cookie = "statistics_cookies" +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            borrarCookieNotSecure("statistics_cookies", 1);
            borrarCookie("statistics_cookies", 1);
          }else{    
            crearCookie("statistics_cookies", 1);
          }
        }
        if (catapultcookie4) {
          if (catapultcookie4.checked == 0) {
            document.cookie = "marketing_cookies" +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            borrarCookieNotSecure("marketing_cookies", 1);
            borrarCookie("marketing_cookies", 1);
          }else{    
            crearCookie("marketing_cookies", 1);
          }
        }
        if (catapultcookie5) {
          if (catapultcookie5.checked == 0) {
            document.cookie = "unclassified_cookies" +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            borrarCookieNotSecure("unclassified_cookies", 1);
            borrarCookie("unclassified_cookies", 1);
          }else{    
            crearCookie("unclassified_cookies", 1);
          }
        }
        window.location.reload(false); 
    },false);
  }
  if (hiddencookies) { 
    hiddencookies.addEventListener("click",function(e){
        showConfigCookies();
    },false);
  }
  if (aceptarcookies) {  
    aceptarcookies.addEventListener("click",function(e){
        crearCookie("necessary_cookies", 1);
        crearCookie("preferences_cookies", 1);
        crearCookie("statistics_cookies", 1);
        crearCookie("marketing_cookies", 1);
        crearCookie("unclassified_cookies", 1);
        hideCookies();
        showHiddenCookies();
        window.location.reload(false); 
    },false);
  }
  var rechazarcookies = document.getElementById("rechazar-cookies");
  if (rechazarcookies) {
    rechazarcookies.addEventListener("click", function(e) {
      borrarCookieNotSecure("necessary_cookies");
      borrarCookieNotSecure("preferences_cookies");
      borrarCookieNotSecure("statistics_cookies");
      borrarCookieNotSecure("marketing_cookies");
      borrarCookieNotSecure("unclassified_cookies");

      borrarCookie("necessary_cookies");
      borrarCookie("preferences_cookies");
      borrarCookie("statistics_cookies");
      borrarCookie("marketing_cookies");
      borrarCookie("unclassified_cookies");

      window.location.reload(false);
    }, false);
  }
  if (!getCookie("necessary_cookies")) {
      showCookies();
  }
  if (getCookie("necessary_cookies")) {
      showHiddenCookies();
      if (catapultcookie1) {
        catapultcookie1.setAttribute("checked", "true");
      }
  }
  if (getCookie("preferences_cookies")) {
      showHiddenCookies();
      if (catapultcookie2) {
        catapultcookie2.setAttribute("checked", "true");
      }
  }
  if (getCookie("statistics_cookies")) {
      if (catapultcookie3) {
        catapultcookie3.setAttribute("checked", "true");
      }
  }
  if (getCookie("marketing_cookies")) {
      if (catapultcookie4) {
        catapultcookie4.setAttribute("checked", "true");
      }
  }
  if (getCookie("unclassified_cookies")) {
      if (catapultcookie5) {
        catapultcookie5.setAttribute("checked", "true");
      }
  }
});