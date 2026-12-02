@php
    $avatarChatbot = asset('img/chatbot.webp');
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('css/chatbot/estilos.css') }}">


<div class="chatbot" id="chatbot">

    {{-- ====================== VENTANA DEL CHAT ====================== --}}
    <div class="chatbot-ventana"
         id="chatbot-ventana"
         role="dialog"
         aria-label="Chat de ayuda"
         aria-modal="false">

        <div class="chatbot-cabecera">

            <div class="chatbot-avatar">
                <img class="cb-img" src="{{ $avatarChatbot }}" alt="Asistente virtual IBHunter">
                <span class="estado-online"></span>
            </div>

            <div class="chatbot-titulo">
                <strong>Asistente virtual IBHunter</strong>
                <small>
                    <span class="punto-online"></span>
                    En línea
                </small>
            </div>

            <button type="button"
                    class="chatbot-cerrar"
                    id="chatbot-cerrar"
                    aria-label="Cerrar chat">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>

        {{-- Mensajes --}}
        <div class="chatbot-mensajes"
             id="chatbot-mensajes"
             aria-live="polite">

            {{-- Mensaje inicial --}}
            <div class="mensaje-fila bot-fila">

                <div class="mensaje-avatar">
                    <img class="cb-img" src="{{ $avatarChatbot }}" alt="">
                </div>

                <div class="mensaje-contenido">
                    <div class="mensaje bot">
                        ¡Hola! <i class="far fa-hand-paper chatbot-greeting-icon" aria-hidden="true"></i> Soy el asistente virtual de IBHunter.
                        ¿En qué puedo ayudarte?
                    </div>
                    <span class="mensaje-hora">Ahora</span>
                </div>

            </div>

            {{-- Respuestas rápidas --}}
            <div class="chatbot-sugerencias" id="chatbot-sugerencias">
                <button type="button" class="sugerencia">¿Qué servicios ofrece IBHunter?</button>
                <button type="button" class="sugerencia">¿En qué sectores trabaja?</button>
                <button type="button" class="sugerencia">¿Cómo puedo contactar con IBHunter?</button>
            </div>

        </div>

        {{-- Entrada de mensajes --}}
        <form class="chatbot-pie" id="chatbot-form">
            <div class="chatbot-campo">

                <input type="text"
                       id="chatbot-input"
                       class="chatbot-input"
                       placeholder="Escribe tu mensaje..."
                       aria-label="Escribe tu mensaje"
                       autocomplete="off">

                <button type="submit"
                        class="chatbot-enviar"
                        aria-label="Enviar mensaje">
                    <i class="bi bi-send-fill"></i>
                </button>

            </div>
        </form>

    </div>


    {{-- ====================== SALUDO TEMPORAL ====================== --}}
    <div class="chatbot-saludo"
         id="chatbot-saludo"
         role="status"
         aria-live="polite">

        <button type="button"
                class="saludo-cerrar"
                id="saludo-cerrar"
                aria-label="Cerrar saludo">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="saludo-cabecera">

            <span class="tooltip-avatar">
                <img class="cb-img" src="{{ $avatarChatbot }}" alt="">
                <span class="tooltip-online"></span>
            </span>

            <span class="tooltip-nombre">
                <strong>Asistente virtual IBHunter</strong>
                <small>En línea</small>
            </span>

        </div>

        <p class="saludo-texto">
            ¡Hola! <i class="far fa-hand-paper chatbot-greeting-icon" aria-hidden="true"></i> Soy el asistente de IBHunter.
            Puedo ayudarte con información sobre nuestros servicios.
        </p>

    </div>


    {{-- ====================== BOTÓN FLOTANTE ====================== --}}
    <button type="button"
            class="chatbot-boton"
            id="chatbot-boton"
            aria-label="Abrir chat"
            aria-expanded="false"
            aria-controls="chatbot-ventana">

        <img class="cb-img icono-chat" src="{{ $avatarChatbot }}" alt="">
        <i class="bi bi-x-lg icono-cerrar"></i>
        <span class="chatbot-notificacion"></span>

        <span class="chatbot-tooltip" role="tooltip">

            <span class="tooltip-cabecera">

                <span class="tooltip-avatar">
                    <img class="cb-img" src="{{ $avatarChatbot }}" alt="">
                    <span class="tooltip-online"></span>
                </span>

                <span class="tooltip-nombre">
                    <strong>Asistente virtual IBHunter</strong>
                    <small>En línea</small>
                </span>

            </span>

            <span class="tooltip-flecha"></span>

        </span>

    </button>

</div>


<script>
(function () {

    /* ==================== ELEMENTOS ==================== */

    const chatbot      = document.getElementById('chatbot');
    const boton        = document.getElementById('chatbot-boton');
    const cerrar       = document.getElementById('chatbot-cerrar');
    const form         = document.getElementById('chatbot-form');
    const input        = document.getElementById('chatbot-input');
    const mensajes     = document.getElementById('chatbot-mensajes');
    const sugerencias  = document.getElementById('chatbot-sugerencias');
    const saludo       = document.getElementById('chatbot-saludo');
    const saludoCerrar = document.getElementById('saludo-cerrar');

    let temporizadorSaludo;

    if (!chatbot || !boton || !cerrar || !form || !input || !mensajes) {
        console.error('Chatbot: no se encontraron todos los elementos necesarios.');
        return;
    }


    /* ==================== CONSTANTES ==================== */

    const ICONO_BOT = '<img class="cb-img" src="{{ $avatarChatbot }}" alt="">';

    const CLAVE_STORAGE = 'ibhunter_chatbot';
    let historial = [];


    /* ==================== FORMATO DEL TEXTO ==================== */

    function escaparHtml(t) {
        return t.replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
    }

    function itemLista(txt) {
        // "<strong>Título</strong> – descripción"  ->  título arriba, descripción abajo
        const m = txt.match(/^(<strong>.*?<\/strong>)\s*[–—:-]\s*(.+)$/);

        return m
            ? '<li>' + m[1] + '<span>' + m[2] + '</span></li>'
            : '<li>' + txt + '</li>';
    }

    function formatearTexto(texto) {
        // 1. Escapar HTML (seguridad) y convertir **negrita**
        let t = escaparHtml(texto)
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

        // 2. Si el modelo devuelve la lista en una sola línea, separarla
        t = t.replace(/:\s+(?=1\.\s)/g, ':\n')
             .replace(/\s+(?=\d{1,2}\.\s+<strong>)/g, '\n');

        // 3. Armar párrafos y listas
        const lineas = t.split('\n');
        let html = '';
        let lista = null; // 'ol' | 'ul'

        const cerrarLista = () => {
            if (lista) {
                html += '</' + lista + '>';
                lista = null;
            }
        };

        lineas.forEach(linea => {
            const l = linea.trim();

            if (!l) {
                cerrarLista();
                return;
            }

            const num = l.match(/^(\d{1,2})\.\s+(.*)/);
            const vin = l.match(/^[-*•]\s+(.*)/);

            if (num) {
                if (lista !== 'ol') { cerrarLista(); html += '<ol>'; lista = 'ol'; }
                html += itemLista(num[2]);
            } else if (vin) {
                if (lista !== 'ul') { cerrarLista(); html += '<ul>'; lista = 'ul'; }
                html += itemLista(vin[1]);
            } else {
                cerrarLista();
                html += '<p>' + l + '</p>';
            }
        });

        cerrarLista();
        return html;
    }


    /* ==================== SALUDO ==================== */

    function mostrarSaludo() {
        if (!saludo || chatbot.classList.contains('abierto')) {
            return;
        }

        chatbot.classList.add('saludando');
        saludo.classList.add('visible');

        temporizadorSaludo = setTimeout(ocultarSaludo, 4000);
    }

    function ocultarSaludo() {
        if (!saludo) {
            return;
        }

        clearTimeout(temporizadorSaludo);

        saludo.classList.remove('visible');
        chatbot.classList.remove('saludando');
    }


    /* ==================== ABRIR / CERRAR CHAT ==================== */

    function abrirChat() {
        ocultarSaludo();

        chatbot.classList.add('abierto');
        boton.setAttribute('aria-expanded', 'true');
        boton.setAttribute('aria-label', 'Cerrar chat');

        input.focus();
        bajar();
        guardarEstado();
    }

    function cerrarChat() {
        chatbot.classList.remove('abierto');
        boton.setAttribute('aria-expanded', 'false');
        boton.setAttribute('aria-label', 'Abrir chat');

        guardarEstado();
    }


    /* ==================== UTILIDADES ==================== */

    function horaActual() {
        return new Date().toLocaleTimeString('es-PE', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function bajar() {
        mensajes.scrollTop = mensajes.scrollHeight;
    }


    /* ==================== PERSISTENCIA ==================== */

    function guardarEstado() {
        try {
            sessionStorage.setItem(CLAVE_STORAGE, JSON.stringify({
                mensajes: historial,
                abierto: chatbot.classList.contains('abierto')
            }));
        } catch (e) {}
    }

    function restaurarEstado() {
        try {
            const raw = sessionStorage.getItem(CLAVE_STORAGE);

            if (!raw) {
                return false;
            }

            const datos = JSON.parse(raw);

            if (!datos.mensajes || !datos.mensajes.length) {
                return false;
            }

            if (sugerencias) {
                sugerencias.remove();
            }

            historial = datos.mensajes;
            historial.forEach(m => agregarMensaje(m.texto, m.tipo, m.hora, false));

            if (datos.abierto) {
                chatbot.classList.add('abierto');
                boton.setAttribute('aria-expanded', 'true');
                boton.setAttribute('aria-label', 'Cerrar chat');
            }

            return true;
        } catch (e) {
            return false;
        }
    }

    function borrarSiSeRecargo() {
        const navegacion = performance.getEntriesByType('navigation')[0];

        if (navegacion && navegacion.type === 'reload') {
            try {
                sessionStorage.removeItem(CLAVE_STORAGE);
            } catch (e) {}
        }
    }


    /* ==================== MENSAJES ==================== */

    function agregarMensaje(texto, tipo, hora = horaActual(), guardar = true) {
        const esBot = tipo === 'bot';

        // Fila
        const fila = document.createElement('div');
        fila.className = 'mensaje-fila ' + (esBot ? 'bot-fila' : 'usuario-fila');

        // Avatar (solo bot)
        if (esBot) {
            const avatar = document.createElement('div');
            avatar.className = 'mensaje-avatar';
            avatar.innerHTML = ICONO_BOT;
            fila.appendChild(avatar);
        }

        // Contenido
        const contenido = document.createElement('div');
        contenido.className = 'mensaje-contenido';

        // Burbuja
        const burbuja = document.createElement('div');
        burbuja.className = 'mensaje ' + tipo;

        if (esBot) {
            burbuja.innerHTML = formatearTexto(texto);   
        } else {
            burbuja.textContent = texto;
        }

        // Hora
        const spanHora = document.createElement('span');
        spanHora.className = 'mensaje-hora';
        spanHora.textContent = hora;

        contenido.append(burbuja, spanHora);
        fila.appendChild(contenido);
        mensajes.appendChild(fila);

        if (guardar) {
            historial.push({ texto, tipo, hora });
            guardarEstado();
        }

        bajar();
    }

    function mostrarEscribiendo() {
        ocultarEscribiendo();

        const fila = document.createElement('div');
        fila.className = 'mensaje-fila bot-fila';
        fila.id = 'chatbot-escribiendo';

        fila.innerHTML =
            '<div class="mensaje-avatar">' +
                ICONO_BOT +
            '</div>' +
            '<div class="mensaje-contenido">' +
                '<div class="mensaje bot escribiendo">' +
                    '<span></span>' +
                    '<span></span>' +
                    '<span></span>' +
                '</div>' +
            '</div>';

        mensajes.appendChild(fila);

        bajar();
    }

    function ocultarEscribiendo() {
        const elemento = document.getElementById('chatbot-escribiendo');

        if (elemento) {
            elemento.remove();
        }
    }


    /* ==================== ENVÍO A LARAVEL ==================== */

    async function enviarMensaje(texto) {
        if (!texto) {
            return;
        }

        if (sugerencias && sugerencias.parentNode) {
            sugerencias.remove();
        }

        agregarMensaje(texto, 'usuario');
        mostrarEscribiendo();

        input.disabled = true;

        try {
            const respuesta = await fetch("{{ route('chatbot.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: texto
                })
            });

            // Obtener JSON
            let data;

            try {
                data = await respuesta.json();
            } catch (jsonError) {
                throw new Error('El servidor no devolvió una respuesta JSON válida.');
            }

            ocultarEscribiendo();

            // Verificar respuesta HTTP
            if (!respuesta.ok) {
                throw new Error(
                    data.response ||
                    data.message ||
                    `Error HTTP ${respuesta.status}`
                );
            }

            // Verificar respuesta del chatbot
            if (!data.response) {
                throw new Error('El servidor no devolvió el campo "response".');
            }

            agregarMensaje(data.response, 'bot');

        } catch (error) {

            console.error('Error chatbot:', error);

            ocultarEscribiendo();

            agregarMensaje(
                'Lo siento, ocurrió un error al procesar tu consulta. Inténtalo nuevamente.',
                'bot'
            );

        } finally {

            input.disabled = false;
            input.focus();

        }
    }


    /* ==================== EVENTOS ==================== */

    // Botón principal
    boton.addEventListener('click', function () {
        if (chatbot.classList.contains('abierto')) {
            cerrarChat();
        } else {
            abrirChat();
        }
    });

    // Botón cerrar
    cerrar.addEventListener('click', cerrarChat);

    // Cerrar al hacer click afuera
    document.addEventListener('click', function (e) {
        if (
            chatbot.classList.contains('abierto') &&
            !e.composedPath().includes(chatbot)
        ) {
            cerrarChat();
        }
    });

    // Escape
    document.addEventListener('keydown', function (e) {
        if (
            e.key === 'Escape' &&
            chatbot.classList.contains('abierto')
        ) {
            cerrarChat();
            boton.focus();
        }
    });

    // Respuestas rápidas
    if (sugerencias) {
        sugerencias.addEventListener('click', function (e) {
            const chip = e.target.closest('.sugerencia');

            if (!chip) {
                return;
            }

            enviarMensaje(chip.textContent.trim());
        });
    }

    // Formulario
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const texto = input.value.trim();

        if (!texto) {
            return;
        }

        input.value = '';

        enviarMensaje(texto);
    });


    /* ==================== SALUDO INICIAL / RESTAURAR ==================== */

    borrarSiSeRecargo();

    const hayHistorial = restaurarEstado();

    if (saludo && saludoCerrar) {

        saludoCerrar.addEventListener('click', function (e) {
            e.stopPropagation();
            ocultarSaludo();
        });

        saludo.addEventListener('click', abrirChat);

        if (!hayHistorial) {
            setTimeout(mostrarSaludo, 1000);
        }

    }

    if (hayHistorial) {
        bajar();
    }

})();
</script>
