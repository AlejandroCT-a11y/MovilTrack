// Abrir y cerrar el menú en pantallas pequeñas.
const botonMenu = document.getElementById("boton-menu");
const menu = document.getElementById("menu");
if (botonMenu && menu) {
    document.body.classList.add("con-js");
    botonMenu.addEventListener("click", function () {
        const abierto = menu.classList.toggle("abierto");
        botonMenu.setAttribute("aria-expanded", String(abierto));
    });
}

const formulario = document.getElementById("formulario-encuesta");
if (formulario) {
    const edad = document.getElementById("edad");
    const aplicaciones = document.querySelectorAll(".seleccion-app");
    const mensaje = document.getElementById("mensaje-js");
    const botonEnviar = document.getElementById("boton-enviar");
    formulario.noValidate = true;

    // Solo pedir las horas de las aplicaciones seleccionadas.
    aplicaciones.forEach(function (app) {
        const horas = document.getElementById("horas-" + app.value);
        horas.disabled = !app.checked;
        horas.required = app.checked;
        app.addEventListener("change", function () {
            horas.disabled = !app.checked;
            horas.required = app.checked;
        });
    });

    formulario.addEventListener("submit", function (evento) {
        let error = "";
        let seleccionadas = 0;
        const numeroEdad = Number(edad.value);
        if (!Number.isInteger(numeroEdad) || numeroEdad < 1 || numeroEdad > 120) {
            error = "Escribe una edad entera entre 1 y 120 años.";
        }
        aplicaciones.forEach(function (app) {
            if (app.checked) {
                seleccionadas++;
                const horas = document.getElementById("horas-" + app.value);
                const numero = Number(horas.value.replace(",", "."));
                if (horas.value === "" || !Number.isFinite(numero) || numero < 0
                    || numero > 24 || Math.round(numero * 100) / 100 !== numero) {
                    error = "Revisa las horas: deben estar entre 0 y 24 y tener máximo dos decimales.";
                }
            }
        });
        if (seleccionadas === 0) error = "Selecciona al menos una aplicación.";
        mensaje.textContent = error;
        if (error !== "") {
            evento.preventDefault();
            mensaje.focus();
        } else {
            botonEnviar.disabled = true;
        }
    });
    window.addEventListener("pageshow", function () { botonEnviar.disabled = false; });
}
