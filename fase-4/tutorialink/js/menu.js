// Menu del celular: el boton de tres rayas abre y cierra la lista de enlaces.
var botonMenu = document.getElementById("menu");
var navegacion = document.getElementById("navegacion");

function abrirMenu() {
    navegacion.classList.add("abierto");
    botonMenu.setAttribute("aria-expanded", "true");
    botonMenu.setAttribute("aria-label", "Cerrar menú");
}

function cerrarMenu() {
    navegacion.classList.remove("abierto");
    botonMenu.setAttribute("aria-expanded", "false");
    botonMenu.setAttribute("aria-label", "Abrir menú");
}

function abrirOCerrarMenu() {
    if (navegacion.classList.contains("abierto")) {
        cerrarMenu();
    } else {
        abrirMenu();
    }
}

// Con la tecla Escape tambien se cierra el menu.
function cerrarConEscape(evento) {
    if (evento.key === "Escape" && navegacion.classList.contains("abierto")) {
        cerrarMenu();
        botonMenu.focus();
    }
}

// En la pagina de inicio de sesion no hay menu, por eso se revisa primero.
if (botonMenu != null) {
    botonMenu.addEventListener("click", abrirOCerrarMenu);
    document.addEventListener("keydown", cerrarConEscape);
}
