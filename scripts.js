document.addEventListener("DOMContentLoaded", () => {
    
    let citasGuardadas = JSON.parse(localStorage.getItem("misJuntas")) || [];

    const fotosIntegrantes = {
        "Tomate": "images/tomate.jpg",
        "Katari": "images/katari.jpg",
        "Tomas": "images/tomas.jpg",
        "Benja": "images/benja.jpg"
    };

    const inputFecha = document.getElementById("fechaJunta");
    const hoy = new Date().toISOString().split('T')[0];
    inputFecha.setAttribute('min', hoy);

    const boton = document.getElementById("btnAgendar");
    const listaUI = document.getElementById("listaJuntas");
    const CLAVE_ADMIN = "1234";

    // --- FUNCIÓN PARA EL ELEMENTO VISUAL ---
    function dibujarCita(datos) {
        const item = document.createElement("li");
        item.style.display = "flex";
        item.style.alignItems = "center";
        item.style.gap = "15px";
        item.style.marginBottom = "10px";
        item.style.justifyContent = "center";

        const rutaFoto = fotosIntegrantes[datos.quien];
        item.innerHTML = `
        <div style="display: flex; align-items: center; gap: 15px;">
            <img src="${rutaFoto}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid black; flex-shrink: 0;">
            <span style="position: static !important; text-shadow: none; color: Black; text-align: left;">
                📅 <strong style="color: Black;">${datos.cliente}</strong> con <strong style="color: Black;">${datos.quien}</strong> el ${datos.cuando}
            </span>
        </div>
        <button class="btn-admin-borrar" style="background: #ff4d4d; color: white; border: none; border-radius: 5px; padding: 5px 10px; cursor: pointer; font-size: 12px; margin-left:10px;">
            Borrar
        </button>`;

        const btnBorrar = item.querySelector(".btn-admin-borrar");
        btnBorrar.addEventListener("click", () => {
            const password = prompt("Ingrese la clave de administrador:");
            if (password === CLAVE_ADMIN) {
                if (confirm("¿Eliminar cita de " + datos.cliente + "?")) {
                    const index = citasGuardadas.findIndex(c => c.quien === datos.quien && c.cuando === datos.cuando && c.cliente === datos.cliente);
                    if (index > -1) {
                        citasGuardadas.splice(index, 1);
                        localStorage.setItem("misJuntas", JSON.stringify(citasGuardadas));
                        actualizarLista(); // <-- IMPORTANTE: Re-ordenar al borrar
                    }
                }
            } else if (password !== null) {
                alert("Clave incorrecta.");
            }
        });
        listaUI.appendChild(item);
    }

    // --- FUNCIÓN MAESTRA DE ORDENAMIENTO ---
    function actualizarLista() {
        listaUI.innerHTML = "";
        
        // Ordenamos el array
        citasGuardadas.sort((a, b) => {
            if (a.cuando < b.cuando) return -1;
            if (a.cuando > b.cuando) return 1;
            return 0;
        });

        // Dibujamos usando el bucle 'of'
        for (const cita of citasGuardadas) {
            dibujarCita(cita);
        }
    }

    // --- EJECUCIÓN INICIAL ---
    actualizarLista(); // Reemplaza al antiguo bucle for inicial

    // --- EVENTO AGENDAR ---
    boton.addEventListener("click", () => {
        const cliente = document.getElementById("nombreCliente").value;
        const integrante = document.getElementById("seleccionarIntegrante").value;
        const fecha = document.getElementById("fechaJunta").value;

        if (cliente === "" || fecha === "") {
            alert("Completa todos los campos.");
            return;
        }

        const ocupado = citasGuardadas.some(cita => cita.quien === integrante && cita.cuando === fecha);
        if (ocupado) {
            alert(`Ocupado el ${fecha}.`);
            return;
        }

        const nuevaCita = { cliente, quien: integrante, cuando: fecha };
        citasGuardadas.push(nuevaCita);
        localStorage.setItem("misJuntas", JSON.stringify(citasGuardadas));

        actualizarLista(); // <-- CAMBIO: En lugar de dibujarCita, usamos actualizarLista para que se ordene al instante

        document.getElementById("nombreCliente").value = "";
    });

    // --- BOTÓN LIMPIAR TODO ---
    const btnLimpiarTodo = document.getElementById("btnLimpiarTodo");
    btnLimpiarTodo.addEventListener("click", () => {
        const password = prompt("Clave de administrador para resetear:");
        if (password === CLAVE_ADMIN) {
            if (confirm("¿Borrar todo?")) {
                citasGuardadas.length = 0;
                localStorage.removeItem("misJuntas");
                actualizarLista(); // Limpia la pantalla ordenadamente
                alert("Agenda reseteada.");
            }
        }
    });
});