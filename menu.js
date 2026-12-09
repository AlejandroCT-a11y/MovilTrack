var boton = document.getElementById("btnMenu");
var menu = document.getElementById("menu");

boton.onclick = function() {
    if (menu.style.display == "none") {
        menu.style.display = "block";
    } else {
        menu.style.display = "none";
    }
};