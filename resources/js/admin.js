document.addEventListener("DOMContentLoaded", function () {
    // Seleccionamos los botones del menú
    let btnReservas = document.getElementById("btn-menu-reservas");
    let btnAmarres = document.getElementById("btn-menu-amarres");
    let btnUsuarios = document.getElementById("btn-menu-usuarios"); // Botón de usuarios
    let btnInformes = document.getElementById("btn-menu-informes"); // Botón de informes

    // Seleccionamos las secciones
    let seccionReservas = document.getElementById("seccion-reservas");
    let seccionAmarres = document.getElementById("seccion-amarres");
    let seccionUsuarios = document.getElementById("seccion-usuarios"); // Sección de usuarios
    let seccionInformes = document.getElementById("seccion-informes"); // Sección de informes

    function cambiarSeccion(seccionActiva, botonActivo) {
        // Ocultamos todas las secciones
        seccionReservas.classList.add("hidden");
        seccionAmarres.classList.add("hidden");
        if (seccionUsuarios) seccionUsuarios.classList.add("hidden");
        if (seccionInformes) seccionInformes.classList.add("hidden");

        // Mostramos la seleccionada
        seccionActiva.classList.remove("hidden");

        // Limpiamos los estilos de los botones
        let botones = [btnReservas, btnAmarres, btnUsuarios, btnInformes];
        for (let boton of botones) {
            if (boton) {
                boton.classList.remove("bg-teal-600", "text-white");
                boton.classList.add("text-slate-300", "hover:bg-slate-700");
            }
        }

        // Pintamos el botón activo
        botonActivo.classList.add("bg-teal-600", "text-white");
        botonActivo.classList.remove("text-slate-300", "hover:bg-slate-700");
    }

    // Asignamos los eventos a los botones
    if (btnReservas) {
        btnReservas.addEventListener("click", () =>
            cambiarSeccion(seccionReservas, btnReservas),
        );
    }
    if (btnAmarres) {
        btnAmarres.addEventListener("click", () =>
            cambiarSeccion(seccionAmarres, btnAmarres),
        );
    }

    // Solo añadimos el evento si el botón existe (porque los empleados no lo tienen)
    if (btnUsuarios) {
        btnUsuarios.addEventListener("click", () =>
            cambiarSeccion(seccionUsuarios, btnUsuarios),
        );
    }

    // Añadimos el evento al botón de informes
    if (btnInformes) {
        btnInformes.addEventListener("click", () =>
            cambiarSeccion(seccionInformes, btnInformes),
        );
    }

    // Si venimos de crear o editar un amarre, activamos automáticamente la pestaña de amarres
    // Si venimos de filtrar, activamos la pestaña de informes
    let seccionInicial =
        document.body.dataset.seccionActiva ||
        window.location.hash.replace("#", "");

    if (seccionInicial === "amarres" && btnAmarres) {
        cambiarSeccion(seccionAmarres, btnAmarres);
    } else if (seccionInicial === "informes" && btnInformes) {
        cambiarSeccion(seccionInformes, btnInformes);
    }

    // seleccionamos el nombre del contenedor crear amarre
    let modalCrear = document.getElementById("modal-crear-amarre");
    //seleccionamos los botones
    let btnAbrirCrear = document.getElementById("btn-abrir-modal-amarre");
    let btnCerrarCrear = document.getElementById("btn-cerrar-modal-amarre");
    let btnCancelarCrear = document.getElementById("btn-cancelar-modal-amarre");

    //si existen
    if (btnAbrirCrear && modalCrear) {
        //le asignamos un evento; eliminar la clase del css
        btnAbrirCrear.addEventListener("click", () =>
            modalCrear.classList.remove("hidden"),
        );
        btnCerrarCrear.addEventListener("click", () =>
            modalCrear.classList.add("hidden"),
        );
        btnCancelarCrear.addEventListener("click", () =>
            modalCrear.classList.add("hidden"),
        );
    }

    // // seleccionamos el nombre del contenedor editar amarre
    let modalEditar = document.getElementById("modal-editar-amarre");
    //selccionamos los botones
    let btnCerrarEditar = document.getElementById(
        "btn-cerrar-modal-editar-amarre",
    );
    let btnCancelarEditar = document.getElementById(
        "btn-cancelar-modal-editar-amarre",
    );
    //seleccionamos el form de editar
    let formEditar = document.getElementById("form-editar-amarre");
    //seleccionamos todos los botones de editar
    let botonesEditar = document.querySelectorAll(".btn-editar-amarre");

    //recorremos todos los botones con un bucle
    if (modalEditar) {
        botonesEditar.forEach((btn) => {
            //le añadimos un evento.
            //cuando hacemos click hacemos referencia al botón exacto que se ha pulsado
            btn.addEventListener("click", function () {
                //obtenmos los datos del amarre y lo inyectamos
                let id = this.getAttribute("data-id");
                document.getElementById("edit-amarre-muelle").value =
                    this.getAttribute("data-muelle");
                document.getElementById("edit-amarre-numero").value =
                    this.getAttribute("data-numero");
                document.getElementById("edit-amarre-tarifa").value =
                    this.getAttribute("data-tarifa");
                document.getElementById("edit-amarre-eslora").value =
                    this.getAttribute("data-eslora");
                document.getElementById("edit-amarre-manga").value =
                    this.getAttribute("data-manga");
                document.getElementById("edit-amarre-calado").value =
                    this.getAttribute("data-calado");
                document.getElementById("edit-amarre-estado").value =
                    this.getAttribute("data-estado");
                document.getElementById("edit-amarre-activo").value =
                    this.getAttribute("data-activo");
                document.getElementById("edit-amarre-observaciones").value =
                    this.getAttribute("data-observaciones") || "";

                //cambiamos la url del formulario y la adaptamos a cada amarre
                formEditar.action = `/backoffice/amarres/${id}`;
                //aparece el modal con los datos rellenos
                modalEditar.classList.remove("hidden");
            });
        });

        btnCerrarEditar.addEventListener("click", () =>
            modalEditar.classList.add("hidden"),
        );
        btnCancelarEditar.addEventListener("click", () =>
            modalEditar.classList.add("hidden"),
        );
    }

    // para dar de abja un amarre
    //buscamso todos los formularios para dar de baja un amarre
    //habra un formulario por cada botón de dar de baja
    let formsEliminar = document.querySelectorAll(".form-eliminar-amarre");
    formsEliminar.forEach((form) => {
        //añadimos el evento de confirmar dar de baja
        form.addEventListener("submit", function (e) {
            let confirmacion = confirm(
                "¿Seguro que deseas dar de baja o eliminar este amarre?",
            );
            //en el caso de que se pulse el botón cancelar
            //cancelamos el envio del formulario
            if (!confirmacion) {
                e.preventDefault();
            }
        });
    });

    // ==========================================
    // MODAL EDITAR RESERVA
    // ==========================================
    //seleccionamos los elementos del modal por su id
    let modalEditarReserva = document.getElementById("modal-editar-reserva");
    let btnCerrarReserva = document.getElementById("btn-cerrar-modal-reserva");
    let btnCancelarReserva = document.getElementById(
        "btn-cancelar-modal-reserva",
    );
    let formEditarReserva = document.getElementById("form-editar-reserva");
    //seleccionamos todos los botones de editar reserva (habrá uno por cada reserva)
    let botonesEditarReserva = document.querySelectorAll(".btn-editar-reserva");

    if (modalEditarReserva) {
        // Recorremos los botones editar con un bucle
        botonesEditarReserva.forEach((btn) => {
            //a cada botón le asignamos evento que desencadena una función
            btn.addEventListener("click", function () {
                //con el this hacemos referencia al botón exacto sobre el que se hace click
                //obtenemos el id exacto sobre la reserva que estamos editando
                let id = this.getAttribute("data-id");

                // Rellenamos los inputs del modal con los datos del botón
                document.getElementById("edit-reserva-entrada").value =
                    this.getAttribute("data-entrada");
                document.getElementById("edit-reserva-salida").value =
                    this.getAttribute("data-salida");
                document.getElementById("edit-reserva-precio").value =
                    this.getAttribute("data-precio");

                // Cambiamos la URL del formulario dinámicamente
                formEditarReserva.action = `/backoffice/reserva/${id}/modificar`;

                // Mostramos el modal
                modalEditarReserva.classList.remove("hidden");
            });
        });

        // Lógica para cerrar el modal
        if (btnCerrarReserva) {
            btnCerrarReserva.addEventListener("click", () =>
                modalEditarReserva.classList.add("hidden"),
            );
        }
        if (btnCancelarReserva) {
            btnCancelarReserva.addEventListener("click", () =>
                modalEditarReserva.classList.add("hidden"),
            );
        }
    }
    // ==========================================
    // MODAL DENEGAR RESERVA CON MOTIVO
    // ==========================================
    let modalDenegarReserva = document.getElementById("modal-denegar-reserva");
    let btnCerrarDenegar = document.getElementById("btn-cerrar-modal-denegar");
    let btnCancelarDenegar = document.getElementById(
        "btn-cancelar-modal-denegar",
    );
    let formDenegarReserva = document.getElementById("form-denegar-reserva");
    let spanCodigoDenegar = document.getElementById("denegar-codigo-reserva");
    let inputMotivoRechazo = document.getElementById("motivo_rechazo");
    let botonesDenegarReserva = document.querySelectorAll(
        ".btn-denegar-reserva",
    );

    if (modalDenegarReserva) {
        botonesDenegarReserva.forEach((btn) => {
            btn.addEventListener("click", function () {
                let id = this.getAttribute("data-id");
                let codigo = this.getAttribute("data-codigo");

                formDenegarReserva.action = `/backoffice/reserva/${id}/denegar`;
                if (spanCodigoDenegar) spanCodigoDenegar.textContent = codigo;
                if (inputMotivoRechazo) inputMotivoRechazo.value = "";

                modalDenegarReserva.classList.remove("hidden");
            });
        });

        if (btnCerrarDenegar) {
            btnCerrarDenegar.addEventListener("click", () =>
                modalDenegarReserva.classList.add("hidden"),
            );
        }
        if (btnCancelarDenegar) {
            btnCancelarDenegar.addEventListener("click", () =>
                modalDenegarReserva.classList.add("hidden"),
            );
        }
    }
});
