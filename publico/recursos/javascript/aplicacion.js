/* ==================================================================
   JavaScript de la app · JV Brisas del Parque San Francisco
   ================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    /* --- Tamaño de letra (A− / A+), se recuerda en el navegador ---
       Ojo: se buscan solo los BOTONES con data-cambiar-letra. (Antes se buscaba
       [data-letra], que también calzaba con la etiqueta <html> y deshacía el cambio). */
    const niveles = ['chica', 'normal', 'grande', 'enorme'];
    const nombresNiveles = { chica: 'Pequeña', normal: 'Normal', grande: 'Grande', enorme: 'Muy grande' };
    const botonesLetra = document.querySelectorAll('button[data-cambiar-letra]');
    const avisoLetra = document.getElementById('aviso-letra');
    let esperaAviso;

    const aplicarLetra = (nivel, avisar) => {
        document.documentElement.dataset.letra = nivel;
        localStorage.setItem('jv-letra', nivel);
        // En el tamaño mínimo se desactiva A−, y en el máximo A+
        botonesLetra.forEach((boton) => {
            boton.disabled = boton.dataset.cambiarLetra === 'mas'
                ? nivel === niveles[niveles.length - 1]
                : nivel === niveles[0];
        });
        if (avisar && avisoLetra) {
            avisoLetra.textContent = 'Tamaño de letra: ' + nombresNiveles[nivel];
            avisoLetra.classList.add('visible');
            clearTimeout(esperaAviso);
            esperaAviso = setTimeout(() => avisoLetra.classList.remove('visible'), 1800);
        }
    };

    botonesLetra.forEach((boton) => {
        boton.addEventListener('click', () => {
            const actual = Math.max(0, niveles.indexOf(document.documentElement.dataset.letra || 'normal'));
            const nuevo = boton.dataset.cambiarLetra === 'mas'
                ? Math.min(actual + 1, niveles.length - 1)
                : Math.max(actual - 1, 0);
            aplicarLetra(niveles[nuevo], true);
        });
    });
    aplicarLetra(document.documentElement.dataset.letra || 'normal', false);

    /* --- Mostrar / ocultar clave --- */
    document.querySelectorAll('[data-ver-clave]').forEach((boton) => {
        boton.addEventListener('click', () => {
            const campo = document.getElementById(boton.dataset.verClave);
            const visible = campo.type === 'text';
            campo.type = visible ? 'password' : 'text';
            boton.innerHTML = visible ? '<i class="bi bi-eye"></i> Ver' : '<i class="bi bi-eye-slash"></i> Ocultar';
        });
    });

    /* --- Formato automático del RUT mientras se escribe (12.345.678-5) --- */
    document.querySelectorAll('[data-rut]').forEach((campo) => {
        campo.addEventListener('blur', () => {
            const limpio = campo.value.replace(/[^0-9kK]/g, '').toUpperCase();
            if (limpio.length < 2 || campo.value.includes('@')) return;
            const cuerpo = limpio.slice(0, -1).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            campo.value = `${cuerpo}-${limpio.slice(-1)}`;
        });
    });

    /* --- Total a pagar al marcar cuotas --- */
    const formPago = document.getElementById('form-pago');
    if (formPago) {
        const casillas = formPago.querySelectorAll('input[name="cuotas[]"]');
        const total = document.getElementById('total-pago');
        const boton = document.getElementById('boton-pagar');
        const todas = document.getElementById('marcar-todas');
        const actualizar = () => {
            let suma = 0;
            casillas.forEach((c) => { if (c.checked) suma += Number(c.dataset.monto); });
            total.textContent = '$' + suma.toLocaleString('es-CL');
            boton.disabled = suma === 0;
            // El botón dice lo que hará: si todas están marcadas, ofrece desmarcarlas
            if (todas) todas.textContent = [...casillas].every((c) => c.checked) ? 'Desmarcar todas' : 'Marcar todas';
        };
        casillas.forEach((c) => c.addEventListener('change', actualizar));
        todas?.addEventListener('click', () => {
            const marcar = [...casillas].some((c) => !c.checked);
            casillas.forEach((c) => { c.checked = marcar; });
            actualizar();
        });
        actualizar();
    }

    /* --- Reacciones a noticias sin recargar la página --- */
    document.querySelectorAll('form.form-reaccion').forEach((form) => {
        form.addEventListener('submit', async (evento) => {
            evento.preventDefault();
            const datos = new FormData(form);
            datos.append('tipo', evento.submitter.value);
            try {
                const resp = await fetch(form.action, {
                    method: 'POST',
                    body: datos,
                    headers: { 'X-Requested-With': 'fetch' },
                });
                const json = await resp.json();
                form.querySelectorAll('.boton-reaccion').forEach((b) => {
                    b.classList.toggle('marcada', b.value === json.miReaccion);
                    b.setAttribute('aria-pressed', b.value === json.miReaccion);
                    b.querySelector('.cantidad').textContent = json.conteo[b.value];
                });
            } catch {
                form.submit(); // si algo falla, se envía de forma normal
            }
        });
    });

    /* --- Confirmación antes de acciones importantes (eliminar, etc.) --- */
    document.querySelectorAll('form[data-confirmar]').forEach((form) => {
        form.addEventListener('submit', (evento) => {
            if (!window.confirm(form.dataset.confirmar)) evento.preventDefault();
        });
    });

    /* --- Vista previa de imagen al publicar noticia --- */
    const inputImagen = document.getElementById('imagen');
    const vistaPrevia = document.getElementById('vista-previa');
    if (inputImagen && vistaPrevia) {
        inputImagen.addEventListener('change', () => {
            const archivo = inputImagen.files[0];
            if (!archivo) { vistaPrevia.classList.add('d-none'); return; }
            vistaPrevia.src = URL.createObjectURL(archivo);
            vistaPrevia.classList.remove('d-none');
        });
    }
});
