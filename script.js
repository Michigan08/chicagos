
document.addEventListener("DOMContentLoaded", function () {

    const dinosaurio = document.getElementById("dinosaurio");
    const imagenDino = document.getElementById("imagenDino");

    const login = document.getElementById("login");
    const volver = document.getElementById("volver");

    const formularioLogin = document.getElementById("formularioLogin");
    const formularioRegistro = document.getElementById("formularioRegistro");

    const btnRegistrar = document.getElementById("btnRegistrar");
    const volverLogin = document.getElementById("volverLogin");

    let abierto = false;

    function abrirLogin() {
        abierto = true;

        imagenDino.src = "img/dino_abierto.png";

        login.classList.remove("oculto");
        login.classList.remove("aparecer");

        formularioLogin.classList.remove("oculto");
        formularioRegistro.classList.add("oculto");

        void login.offsetWidth;
        login.classList.add("aparecer");

        dinosaurio.setAttribute("aria-expanded", "true");
    }

    function cerrarLogin() {
        abierto = false;

        login.classList.add("oculto");
        login.classList.remove("aparecer");

        imagenDino.src = "img/dino_intermedio.png";

        formularioLogin.classList.remove("oculto");
        formularioRegistro.classList.add("oculto");

        dinosaurio.setAttribute("aria-expanded", "false");

        document.getElementById("password").value = "";
        document.getElementById("passwordRegistro").value = "";
        document.getElementById("confirmarRegistro").value = "";
    }

    dinosaurio.addEventListener("click", function () {
        if (abierto) {
            cerrarLogin();
        } else {
            abrirLogin();
        }
    });

    btnRegistrar.addEventListener("click", function () {
        formularioLogin.classList.add("oculto");
        formularioRegistro.classList.remove("oculto");
    });

    volverLogin.addEventListener("click", function () {
        formularioRegistro.classList.add("oculto");
        formularioLogin.classList.remove("oculto");
    });

    volver.addEventListener("click", cerrarLogin);

});
