```php
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>¡Salva el planeta! | Reforestación CBTA 35</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap');

        :root {
            --verde-oscuro: #153f32;
            --verde: #287653;
            --verde-claro: #e8f3e9;
            --crema: #f7f5ed;
            --dorado: #d6a94b;
            --texto: #26372e;
            --blanco: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--texto);
            background: var(--crema);
            min-height: 100vh;
        }

        .encabezado {
            min-height: 330px;
            padding: 28px 7% 75px;
            position: relative;
            overflow: hidden;
            color: white;
            background:
                linear-gradient(110deg, rgba(14, 47, 36, .96), rgba(32, 104, 69, .87)),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1800&q=85');
            background-size: cover;
            background-position: center;
        }

        .barra-superior {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .marca {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .volver {
            display: inline-block;
            padding: 12px 20px;
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 30px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .volver:hover {
            color: var(--verde-oscuro);
            background: white;
            transform: translateY(-2px);
        }

        .presentacion {
            max-width: 1200px;
            margin: 65px auto 0;
            animation: aparecer .9s ease both;
        }

        .etiqueta {
            display: inline-block;
            margin-bottom: 16px;
            color: #e8d39b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .presentacion h1 {
            max-width: 750px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 6vw, 72px);
            line-height: 1.05;
            margin-bottom: 20px;
        }

        .presentacion p {
            max-width: 680px;
            color: #e5eee7;
            font-size: 16px;
            line-height: 1.8;
        }

        main {
            width: min(1000px, 90%);
            margin: -42px auto 70px;
            position: relative;
            z-index: 2;
        }

        .panel {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 18px 50px rgba(24, 57, 39, .10);
        }

        .introduccion {
            margin-bottom: 28px;
        }

        .introduccion h2,
        .resultado h2 {
            font-family: 'Playfair Display', serif;
            color: var(--verde-oscuro);
            font-size: clamp(25px, 4vw, 34px);
            margin-bottom: 12px;
        }

        .introduccion p {
            color: #66736a;
            line-height: 1.8;
        }

        .estado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin: 25px 0 12px;
        }

        .contador {
            color: var(--verde-oscuro);
            font-weight: 700;
            font-size: 14px;
        }

        .puntos {
            background: var(--verde-claro);
            color: var(--verde-oscuro);
            padding: 10px 16px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
        }

        .barra-progreso {
            height: 8px;
            background: #e6ebe5;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .progreso {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #287653, #a2c56d);
            border-radius: 20px;
            transition: width .4s ease;
        }

        .pregunta-numero {
            color: var(--verde);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .pregunta {
            font-family: 'Playfair Display', serif;
            font-size: clamp(22px, 3.5vw, 30px);
            line-height: 1.35;
            margin-bottom: 25px;
            color: #203b2d;
        }

        .respuestas {
            display: grid;
            gap: 13px;
        }

        .respuesta {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            padding: 17px 18px;
            border: 1px solid #e0e7df;
            border-radius: 14px;
            background: #fff;
            text-align: left;
            font-family: inherit;
            font-size: 15px;
            color: var(--texto);
            cursor: pointer;
            transition: .25s;
        }

        .respuesta:hover:not(:disabled) {
            border-color: var(--verde);
            background: #f3f8f2;
            transform: translateX(4px);
        }

        .letra {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #edf2ec;
            color: var(--verde-oscuro);
            font-weight: 700;
        }

        .respuesta:disabled {
            cursor: default;
        }

        .respuesta.correcta {
            background: #e9f7ec;
            border-color: #3d9858;
        }

        .respuesta.correcta .letra {
            color: white;
            background: #32824a;
        }

        .respuesta.incorrecta {
            background: #fff0ed;
            border-color: #d87a68;
        }

        .respuesta.incorrecta .letra {
            background: #b64e3c;
            color: white;
        }

        .comentario {
            display: none;
            padding: 17px 19px;
            border-radius: 12px;
            margin-top: 20px;
            line-height: 1.7;
            font-size: 14px;
        }

        .comentario.visible {
            display: block;
            animation: aparecer .35s ease;
        }

        .comentario.bien {
            color: #205b32;
            background: #e9f7ec;
        }

        .comentario.mal {
            color: #843c30;
            background: #fff0ed;
        }

        .acciones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .boton {
            display: inline-block;
            border: none;
            border-radius: 30px;
            padding: 14px 24px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: .25s;
        }

        .boton:hover {
            transform: translateY(-2px);
        }

        .boton-principal {
            color: white;
            background: var(--verde);
        }

        .boton-principal:hover {
            background: var(--verde-oscuro);
        }

        .boton-secundario {
            color: var(--verde-oscuro);
            background: var(--verde-claro);
        }

        .resultado {
            display: none;
            text-align: center;
            padding: 25px 5px 10px;
            animation: aparecer .6s ease;
        }

        .resultado.visible {
            display: block;
        }

        .circulo-resultado {
            width: 135px;
            height: 135px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0 auto 25px;
            border: 7px solid #dcebdc;
            border-radius: 50%;
            background: #edf6e9;
            color: var(--verde-oscuro);
        }

        .circulo-resultado strong {
            font-size: 35px;
            line-height: 1.1;
        }

        .circulo-resultado span {
            font-size: 12px;
            margin-top: 5px;
        }

        .mensaje-final {
            max-width: 650px;
            margin: 15px auto 25px;
            color: #657267;
            line-height: 1.8;
        }

        .consejo {
            text-align: left;
            background: #f4f7ef;
            border-left: 4px solid var(--dorado);
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            line-height: 1.8;
        }

        .consejo strong {
            display: block;
            color: var(--verde-oscuro);
            margin-bottom: 5px;
        }

        .nota {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid #e8ece6;
            color: #778278;
            font-size: 12px;
            text-align: center;
            line-height: 1.7;
        }

        footer {
            padding: 30px 5%;
            background: #153f32;
            color: #dce8dd;
            text-align: center;
            font-size: 13px;
            line-height: 1.8;
        }

        footer strong {
            color: white;
        }

        .subir {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 10;
            display: none;
            width: 46px;
            height: 46px;
            border: none;
            border-radius: 50%;
            color: white;
            background: var(--verde);
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 5px 18px rgba(0,0,0,.18);
        }

        .subir.visible {
            display: block;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 600px) {
            .encabezado {
                padding: 22px 6% 75px;
            }

            .presentacion {
                margin-top: 48px;
            }

            main {
                width: 94%;
            }

            .panel {
                padding: 23px 18px;
            }

            .respuesta {
                padding: 13px;
                font-size: 14px;
            }

            .acciones .boton {
                width: 100%;
                text-align: center;
            }

            .volver {
                padding: 10px 14px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    <header class="encabezado">
        <div class="barra-superior">
            <div class="marca">CBTA 35 · Proyecto de reforestación</div>

            <a class="volver" href="/">
                Volver a la página principal
            </a>
        </div>

        <div class="presentacion">
            <span class="etiqueta">Aprender · Cuidar · Reforestar</span>

            <h1>¡Salva el planeta!</h1>

            <p>
                Pon a prueba tus conocimientos sobre el cuidado de los árboles,
                la reforestación y la protección del medio ambiente.
                Cada respuesta es una oportunidad para aprender a cuidar nuestro entorno.
            </p>
        </div>
    </header>

    <main>
        <section class="panel">

            <div class="introduccion" id="inicio-juego">
                <h2>¿Cuánto sabes sobre la naturaleza?</h2>

                <p>
                    Responde las ocho preguntas y descubre cuántos puntos puedes
                    conseguir. Lee cada opción con atención y elige la respuesta
                    que consideres correcta.
                </p>
            </div>

            <div id="zona-juego">
                <div class="estado">
                    <span class="contador" id="contador">Pregunta 1 de 8</span>
                    <span class="puntos" id="puntos">Puntos: 0</span>
                </div>

                <div class="barra-progreso">
                    <div class="progreso" id="progreso"></div>
                </div>

                <div class="pregunta-numero" id="numero-pregunta">
                    Pregunta 01
                </div>

                <h2 class="pregunta" id="pregunta">
                    Preparando pregunta...
                </h2>

                <div class="respuestas" id="respuestas"></div>

                <div class="comentario" id="comentario" aria-live="polite"></div>

                <div class="acciones">
                    <button
                        class="boton boton-principal"
                        id="siguiente"
                        type="button"
                        style="display:none;"
                    >
                        Siguiente pregunta →
                    </button>
                </div>
            </div>

            <div class="resultado" id="resultado" aria-live="polite">
                <div class="circulo-resultado">
                    <strong id="calificacion">0/8</strong>
                    <span>respuestas correctas</span>
                </div>

                <h2 id="titulo-resultado">¡Juego terminado!</h2>

                <p class="mensaje-final" id="mensaje-final"></p>

                <div class="consejo">
                    <strong>Tu misión para cuidar el planeta</strong>
                    Planta especies adecuadas para tu región con orientación
                    de personas que conozcan la vegetación local. Cuida los
                    árboles jóvenes, ahorra agua y evita tirar basura en las
                    áreas verdes de tu escuela y comunidad.
                </div>

                <div class="acciones" style="justify-content:center;">
                    <button class="boton boton-principal" id="reiniciar" type="button">
                        Jugar de nuevo
                    </button>

                    <a class="boton boton-secundario" href="/">
                        Volver al inicio
                    </a>
                </div>
            </div>

            <div class="nota">
                Proyecto de reforestación · CBTA 35 Leona Vicario<br>
                Actividad educativa para promover el cuidado del medio ambiente.
            </div>

        </section>
    </main>

    <footer>
        <strong>CBTA 35 Leona Vicario</strong><br>
        Cuidar la naturaleza comienza con nuestras acciones.
    </footer>

    <button class="subir" id="subir" type="button" aria-label="Volver arriba">
        ↑
    </button>

    <script>
        const preguntas = [
            {
                pregunta: "¿Cuál es uno de los principales objetivos de la reforestación?",
                respuestas: [
                    "Eliminar todas las plantas de una zona",
                    "Recuperar áreas con árboles y vegetación",
                    "Aumentar la cantidad de basura",
                    "Desperdiciar los recursos naturales"
                ],
                correcta: 1,
                explicacion: "La reforestación ayuda a recuperar la vegetación y mejorar las condiciones del entorno."
            },
            {
                pregunta: "¿Qué beneficio proporcionan los árboles al ambiente?",
                respuestas: [
                    "Producen oxígeno y capturan dióxido de carbono",
                    "Contaminan todos los ríos",
                    "Eliminan el agua del suelo",
                    "Impiden que existan animales"
                ],
                correcta: 0,
                explicacion: "Los árboles realizan fotosíntesis, capturan dióxido de carbono y proporcionan hábitat a muchas especies."
            },
            {
                pregunta: "¿Qué debes considerar antes de plantar un árbol?",
                respuestas: [
                    "Plantar cualquier especie en cualquier lugar",
                    "No revisar las condiciones del terreno",
                    "Elegir una especie adecuada al clima y al suelo",
                    "Dejar la planta sin cuidados"
                ],
                correcta: 2,
                explicacion: "Elegir especies adecuadas para la región aumenta las posibilidades de que crezcan saludables."
            },
            {
                pregunta: "¿Por qué es importante cuidar las plantas después de sembrarlas?",
                respuestas: [
                    "Porque ya no necesitan agua ni atención",
                    "Porque necesitan seguimiento, agua adecuada y protección",
                    "Porque deben permanecer siempre en la oscuridad",
                    "Porque es necesario arrancarlas al crecer"
                ],
                correcta: 1,
                explicacion: "La plantación es solo el comienzo: las plantas jóvenes necesitan cuidados y seguimiento para establecerse."
            },
            {
                pregunta: "¿Qué acción ayuda a ahorrar agua en las áreas verdes?",
                respuestas: [
                    "Dejar las llaves abiertas",
                    "Regar las banquetas sin necesidad",
                    "Usar el agua sin medirla",
                    "Regar cuando sea necesario y evitar desperdiciarla"
                ],
                correcta: 3,
                explicacion: "El riego responsable reduce el desperdicio y ayuda a mantener saludables las plantas."
            },
            {
                pregunta: "¿Qué puede ocurrir cuando se destruyen los bosques?",
                respuestas: [
                    "Siempre aumenta la biodiversidad",
                    "Desaparecen todos los problemas ambientales",
                    "Se pierde hábitat y puede aumentar la erosión del suelo",
                    "El suelo nunca cambia"
                ],
                correcta: 2,
                explicacion: "La pérdida de bosques puede afectar a los animales, las plantas, el suelo y el ciclo del agua."
            },
            {
                pregunta: "¿Qué puedes hacer en tu escuela para apoyar la reforestación?",
                respuestas: [
                    "Participar en la plantación y cuidado de especies adecuadas",
                    "Dañar los árboles pequeños",
                    "Dejar basura en las áreas verdes",
                    "Arrancar las plantas sin motivo"
                ],
                correcta: 0,
                explicacion: "Participar en jornadas de plantación y cuidar las áreas verdes son acciones positivas para la comunidad escolar."
            },
            {
                pregunta: "¿Por qué es importante conservar la biodiversidad?",
                respuestas: [
                    "Porque todos los seres vivos deben desaparecer",
                    "Porque los seres vivos se relacionan y ayudan a mantener los ecosistemas",
                    "Porque las plantas no sirven para el ambiente",
                    "Porque los animales no necesitan hábitat"
                ],
                correcta: 1,
                explicacion: "La biodiversidad contribuye al equilibrio de los ecosistemas y favorece su funcionamiento."
            }
        ];

        let indiceActual = 0;
        let puntuacion = 0;
        let respondida = false;

        const contador = document.getElementById("contador");
        const puntos = document.getElementById("puntos");
        const progreso = document.getElementById("progreso");
        const numeroPregunta = document.getElementById("numero-pregunta");
        const preguntaElemento = document.getElementById("pregunta");
        const respuestasElemento = document.getElementById("respuestas");
        const comentario = document.getElementById("comentario");
        const siguiente = document.getElementById("siguiente");
        const zonaJuego = document.getElementById("zona-juego");
        const resultado = document.getElementById("resultado");

        function mostrarPregunta() {
            respondida = false;

            const actual = preguntas[indiceActual];

            contador.textContent =
                `Pregunta ${indiceActual + 1} de ${preguntas.length}`;

            puntos.textContent = `Puntos: ${puntuacion}`;

            progreso.style.width =
                `${(indiceActual / preguntas.length) * 100}%`;

            numeroPregunta.textContent =
                `Pregunta ${String(indiceActual + 1).padStart(2, "0")}`;

            preguntaElemento.textContent = actual.pregunta;

            respuestasElemento.innerHTML = "";
            comentario.textContent = "";
            comentario.className = "comentario";
            siguiente.style.display = "none";

            actual.respuestas.forEach((texto, indice) => {
                const boton = document.createElement("button");
                boton.type = "button";
                boton.className = "respuesta";

                const letra = document.createElement("span");
                letra.className = "letra";
                letra.textContent = String.fromCharCode(65 + indice);

                const contenido = document.createElement("span");
                contenido.textContent = texto;

                boton.appendChild(letra);
                boton.appendChild(contenido);

                boton.addEventListener("click", () => {
                    comprobarRespuesta(indice, boton);
                });

                respuestasElemento.appendChild(boton);
            });
        }

        function comprobarRespuesta(indiceElegido, botonElegido) {
            if (respondida) {
                return;
            }

            respondida = true;

            const actual = preguntas[indiceActual];
            const botones = respuestasElemento.querySelectorAll(".respuesta");

            botones.forEach(boton => {
                boton.disabled = true;
            });

            if (indiceElegido === actual.correcta) {
                puntuacion++;
                botonElegido.classList.add("correcta");

                comentario.textContent =
                    "¡Correcto! " + actual.explicacion;

                comentario.className = "comentario visible bien";
            } else {
                botonElegido.classList.add("incorrecta");
                botones[actual.correcta].classList.add("correcta");

                comentario.textContent =
                    "Esta vez no fue correcto. " + actual.explicacion;

                comentario.className = "comentario visible mal";
            }

            puntos.textContent = `Puntos: ${puntuacion}`;

            progreso.style.width =
                `${((indiceActual + 1) / preguntas.length) * 100}%`;

            siguiente.style.display = "inline-block";

            if (indiceActual === preguntas.length - 1) {
                siguiente.textContent = "Ver mis resultados";
            } else {
                siguiente.textContent = "Siguiente pregunta →";
            }
        }

        function mostrarResultados() {
            zonaJuego.style.display = "none";
            resultado.classList.add("visible");

            document.getElementById("calificacion").textContent =
                `${puntuacion}/${preguntas.length}`;

            const titulo = document.getElementById("titulo-resultado");
            const mensaje = document.getElementById("mensaje-final");

            const porcentaje = Math.round(
                (puntuacion / preguntas.length) * 100
            );

            if (puntuacion === 8) {
                titulo.textContent = "¡Excelente trabajo!";
                mensaje.textContent =
                    `Obtuviste ${puntuacion} de 8 respuestas correctas (${porcentaje}%). ` +
                    "Demostraste un gran conocimiento sobre la reforestación y el cuidado del planeta. ¡Sigue compartiendo lo que aprendiste!";
            } else if (puntuacion >= 6) {
                titulo.textContent = "¡Muy buen resultado!";
                mensaje.textContent =
                    `Obtuviste ${puntuacion} de 8 respuestas correctas (${porcentaje}%). ` +
                    "Vas por buen camino. Continúa aprendiendo y poniendo en práctica acciones para proteger la naturaleza.";
            } else if (puntuacion >= 4) {
                titulo.textContent = "¡Vas aprendiendo!";
                mensaje.textContent =
                    `Obtuviste ${puntuacion} de 8 respuestas correctas (${porcentaje}%). ` +
                    "Ya conoces algunos conceptos importantes. Repasa las explicaciones y vuelve a intentarlo.";
            } else {
                titulo.textContent = "¡Sigue intentándolo!";
                mensaje.textContent =
                    `Obtuviste ${puntuacion} de 8 respuestas correctas (${porcentaje}%). ` +
                    "Cada intento te ayuda a aprender. Revisa las explicaciones y juega otra vez para fortalecer tus conocimientos.";
            }

            progreso.style.width = "100%";
            window.scrollTo({ top: 0, behavior: "smooth" });
        }

        siguiente.addEventListener("click", () => {
            if (!respondida) {
                return;
            }

            if (indiceActual < preguntas.length - 1) {
                indiceActual++;
                mostrarPregunta();
            } else {
                mostrarResultados();
            }
        });

        document.getElementById("reiniciar").addEventListener("click", () => {
            indiceActual = 0;
            puntuacion = 0;
            respondida = false;

            resultado.classList.remove("visible");
            zonaJuego.style.display = "block";

            mostrarPregunta();

            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        const botonSubir = document.getElementById("subir");

        window.addEventListener("scroll", () => {
            if (window.scrollY > 350) {
                botonSubir.classList.add("visible");
            } else {
                botonSubir.classList.remove("visible");
            }
        });

        botonSubir.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });

        mostrarPregunta();
    </script>

</body>
</html>




<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Desafío de Reforestación | CBTA 35</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #edf7e9, #d5e9cd);
    color: #25452d;
}

header {
    background: linear-gradient(120deg, #174d31, #34794a);
    color: white;
    padding: 26px 15px;
    text-align: center;
}

header h1 {
    font-size: clamp(25px, 4vw, 38px);
    margin-bottom: 9px;
}

header p {
    color: #e0f2df;
    line-height: 1.6;
}

.contenedor {
    width: min(1100px, 94%);
    margin: 25px auto;
}

.introduccion, .panel {
    background: white;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 20px;
    box-shadow: 0 8px 24px #25452d15;
}

.introduccion {
    border-left: 5px solid #4d965c;
}

.introduccion h2 {
    color: #235b35;
    margin-bottom: 10px;
}

.introduccion p {
    color: #526b55;
    line-height: 1.7;
}

.estadisticas {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 17px;
}

.dato {
    padding: 15px 8px;
    text-align: center;
    border-radius: 13px;
    background: #eff7ed;
    border: 1px solid #d8e9d3;
}

.dato span {
    display: block;
    font-size: 13px;
    color: #66806a;
    margin-bottom: 7px;
}

.dato strong {
    color: #28623b;
    font-size: 21px;
}

.instrucciones {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.instruccion {
    flex: 1 1 180px;
    background: #f5f9f2;
    border: 1px solid #e0ebdc;
    border-radius: 11px;
    padding: 11px;
    font-size: 13px;
    line-height: 1.5;
}

.instruccion b {
    color: #28623b;
}

.lienzo-contenedor {
    width: 100%;
    overflow: hidden;
    border-radius: 14px;
    border: 3px solid #d3e6ce;
    background: #b8d994;
}

canvas {
    display: block;
    width: 100%;
    height: auto;
}

.mensaje {
    min-height: 48px;
    margin: 15px 0;
    padding: 13px;
    border-radius: 11px;
    background: #eff7ed;
    color: #285d37;
    text-align: center;
    font-weight: bold;
    line-height: 1.5;
}

.botones {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
}

.botones button, .boton-enlace {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 10px;
    padding: 14px 21px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
}

.botones button:hover:not(:disabled), .boton-enlace:hover {
    transform: translateY(-2px);
}

.principal {
    background: #34794a;
    color: white;
}

.secundario, .boton-enlace {
    background: #e5f1df;
    color: #285d37;
    border: 1px solid #c9dfc2;
}

.movimiento {
    display: grid;
    grid-template-columns: repeat(3, 55px);
    justify-content: center;
    gap: 7px;
    margin: 20px auto 0;
}

.movimiento button {
    padding: 12px 5px;
    font-size: 19px;
    background: #e4f0df;
    color: #285d37;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    touch-action: none;
}

.vacio {
    visibility: hidden;
}

.nota {
    margin-top: 18px;
    color: #647866;
    text-align: center;
    font-size: 13px;
    line-height: 1.6;
}

footer {
    margin-top: 28px;
    padding: 22px;
    text-align: center;
    background: #174d31;
    color: #e0f2df;
    font-size: 13px;
    line-height: 1.7;
}

@media (max-width: 650px) {
    .estadisticas {
        grid-template-columns: repeat(2, 1fr);
    }

    .panel, .introduccion {
        padding: 14px;
    }

    .botones button, .boton-enlace {
        flex: 1 1 140px;
    }
}
</style>
</head>

<body>

<header>
    <h1>Desafío de Reforestación</h1>
    <p>CBTA 35 Leona Vicario · Nivel 10 · Dificultad máxima</p>
</header>

<main class="contenedor">

    <section class="introduccion">
        <h2>El gran desafío del bosque</h2>
        <p>
            Este es el último y más difícil desafío. Recoge las semillas una por una,
            plántalas en los espacios vacíos y protege tu trabajo de los animales.
            Los conejos y los zorros se mueven por todo el terreno y pueden robar
            las semillas que encuentren en el suelo. ¡Administra tu tiempo y salva
            el bosque!
        </p>
    </section>

    <section class="panel">

        <div class="estadisticas">
            <div class="dato">
                <span>Dificultad</span>
                <strong>10 / 10</strong>
            </div>

            <div class="dato">
                <span>Semillas contigo</span>
                <strong id="enMano">0</strong>
            </div>

            <div class="dato">
                <span>Plantadas</span>
                <strong id="plantadas">0 / 18</strong>
            </div>

            <div class="dato">
                <span>Tiempo</span>
                <strong id="tiempo">90 s</strong>
            </div>
        </div>

        <div class="instrucciones">
            <div class="instruccion">
                <b>WASD o flechas</b><br>
                Mover al personaje.
            </div>

            <div class="instruccion">
                <b>E</b><br>
                Recoger semillas o recuperar una robada.
            </div>

            <div class="instruccion">
                <b>ESPACIO</b><br>
                Plantar una semilla en un espacio vacío cercano.
            </div>
        </div>

        <div class="lienzo-contenedor">
            <canvas id="juego" width="900" height="520"></canvas>
        </div>

        <div class="mensaje" id="mensaje" aria-live="polite">
            Pulsa «Comenzar desafío» para iniciar.
        </div>

        <div class="botones">
            <button class="principal" id="comenzar" type="button">
                Comenzar desafío
            </button>

            <button class="secundario" id="reiniciar" type="button">
                Reiniciar desafío
            </button>

            <a href="/" class="boton-enlace">Volver al inicio</a>
        </div>

        <div class="movimiento">
            <button class="vacio" tabindex="-1" aria-hidden="true"> </button>
            <button data-mover="arriba" aria-label="Mover arriba">↑</button>
            <button class="vacio" tabindex="-1" aria-hidden="true"> </button>
            <button data-mover="izquierda" aria-label="Mover izquierda">←</button>
            <button data-mover="abajo" aria-label="Mover abajo">↓</button>
            <button data-mover="derecha" aria-label="Mover derecha">→</button>
        </div>

        <p class="nota">
            Solo puedes cargar una semilla a la vez. Al plantarla, se consume.
            Si un animal roba una semilla, acércate a él y pulsa E para recuperarla.
        </p>

    </section>
</main>

<footer>
    Proyecto escolar de reforestación · CBTA 35 Leona Vicario<br>
    Cada semilla cuenta para construir un entorno más verde.
</footer>

<script>
(() => {
    "use strict";

    const canvas = document.getElementById("juego");
    const ctx = canvas.getContext("2d");

    const W = canvas.width;
    const H = canvas.height;
    const OBJETIVO = 18;
    const TIEMPO_INICIAL = 90;

    const elMano = document.getElementById("enMano");
    const elPlantadas = document.getElementById("plantadas");
    const elTiempo = document.getElementById("tiempo");
    const elMensaje = document.getElementById("mensaje");

    const btnComenzar = document.getElementById("comenzar");
    const btnReiniciar = document.getElementById("reiniciar");

    let jugador;
    let semillas = [];
    let parcelas = [];
    let animales = [];
    let lagos = [];
    let pasto = [];
    let flores = [];

    let jugando = false;
    let terminado = false;
    let ganado = false;
    let tiempoRestante = TIEMPO_INICIAL;
    let ultimoTiempo = 0;

    const teclas = {};

    function aleatorio(min, max) {
        return Math.random() * (max - min) + min;
    }

    function entero(min, max) {
        return Math.floor(aleatorio(min, max + 1));
    }

    function distancia(a, b) {
        return Math.hypot(a.x - b.x, a.y - b.y);
    }

    function mostrarMensaje(texto) {
        elMensaje.textContent = texto;
    }

    function enLago(x, y, margen = 0) {
        return lagos.some(lago => {
            const dx = (x - lago.x) / (lago.rx + margen);
            const dy = (y - lago.y) / (lago.ry + margen);
            return dx * dx + dy * dy < 1;
        });
    }

    function posicionLibre(lista, margen = 25, borde = 25) {
        for (let i = 0; i < 1500; i++) {
            const p = {
                x: aleatorio(borde, W - borde),
                y: aleatorio(borde, H - borde)
            };

            if (enLago(p.x, p.y, 18)) continue;

            if (lista.some(obj =>
                obj && typeof obj.x === "number" &&
                typeof obj.y === "number" &&
                distancia(p, obj) < margen
            )) {
                continue;
            }

            return p;
        }

        return {
            x: aleatorio(40, W - 40),
            y: aleatorio(40, H - 40)
        };
    }

    function crearPaisaje() {
        lagos = [
            { x: 145, y: 140, rx: 76, ry: 43 },
            { x: 755, y: 370, rx: 84, ry: 46 }
        ];

        pasto = [];
        flores = [];

        for (let i = 0; i < 240; i++) {
            pasto.push({
                x: aleatorio(5, W - 5),
                y: aleatorio(5, H - 5),
                alto: aleatorio(3, 8),
                inclinacion: aleatorio(-4, 4)
            });
        }

        for (let i = 0; i < 55; i++) {
            const p = posicionLibre([], 0, 15);

            if (!enLago(p.x, p.y, 8)) {
                flores.push({
                    x: p.x,
                    y: p.y,
                    color: [
                        "#f6d45d",
                        "#f7a8c4",
                        "#ffffff",
                        "#c8a7f5"
                    ][entero(0, 3)],
                    tamano: aleatorio(2, 4)
                });
            }
        }
    }

    function semillaEnMano() {
        return semillas.find(s => s.estado === "jugador");
    }

    function semillasDelSuelo() {
        return semillas.filter(s => s.estado === "suelo");
    }

    function contarPlantadas() {
        return parcelas.filter(p => p.plantada).length;
    }

    function actualizarDatos() {
        elMano.textContent = semillaEnMano() ? "1" : "0";
        elPlantadas.textContent = `${contarPlantadas()} / ${OBJETIVO}`;
        elTiempo.textContent = Math.max(0, Math.ceil(tiempoRestante)) + " s";
    }

    function crearDesafio() {
        jugando = false;
        terminado = false;
        ganado = false;
        tiempoRestante = TIEMPO_INICIAL;

        semillas = [];
        parcelas = [];
        animales = [];

        crearPaisaje();

        jugador = {
            x: W / 2,
            y: H - 48,
            radio: 13,
            velocidad: 205
        };

        // Dieciocho espacios de plantación.
        for (let i = 0; i < OBJETIVO; i++) {
            const p = posicionLibre([jugador, ...parcelas], 35, 30);

            parcelas.push({
                id: i,
                x: p.x,
                y: p.y,
                plantada: false,
                tipo: null
            });
        }

        // Exactamente dieciocho semillas, una por cada plantación.
        for (let i = 0; i < OBJETIVO; i++) {
            const p = posicionLibre(
                [jugador, ...parcelas, ...semillas],
                24,
                22
            );

            semillas.push({
                id: i,
                x: p.x,
                y: p.y,
                estado: "suelo",
                animalId: null
            });
        }

        // Dificultad máxima: ocho conejos y cinco zorros rápidos.
        for (let i = 0; i < 8; i++) {
            crearAnimal("conejo", i);
        }

        for (let i = 0; i < 5; i++) {
            crearAnimal("zorro", i);
        }

        btnComenzar.style.display = "inline-flex";
        btnComenzar.textContent = "Comenzar desafío";

        actualizarDatos();

        mostrarMensaje(
            "Desafío 10/10: planta los 18 espacios antes de que se termine el tiempo."
        );

        dibujar();
    }

    function crearAnimal(tipo, indice) {
        const p = posicionLibre(
            [...parcelas, ...semillas, ...animales, jugador],
            35,
            25
        );

        const animal = {
            id: tipo + "-" + indice,
            tipo,
            x: p.x,
            y: p.y,
            objetivoX: p.x,
            objetivoY: p.y,
            velocidad: tipo === "zorro"
                ? aleatorio(175, 215)
                : aleatorio(105, 145),
            semillaId: null,
            cambioObjetivo: 0,
            direccion: Math.random() < 0.5 ? -1 : 1
        };

        elegirDestino(animal);
        animales.push(animal);
    }

    /*
     * Los animales eligen objetivos en distintas partes del mapa.
     * Evitamos que el objetivo quede dentro de un lago o pegado
     * a los bordes. También se actualiza frecuentemente el destino.
     */
    function elegirDestino(animal) {
        for (let i = 0; i < 100; i++) {
            const x = aleatorio(35, W - 35);
            const y = aleatorio(35, H - 35);

            if (enLago(x, y, 20)) continue;

            animal.objetivoX = x;
            animal.objetivoY = y;
            animal.cambioObjetivo = aleatorio(0.65, 1.5);
            return;
        }

        animal.objetivoX = animal.x < W / 2 ? W - 60 : 60;
        animal.objetivoY = aleatorio(40, H - 40);
        animal.cambioObjetivo = 0.5;
    }

    function comenzarJuego() {
        if (ganado) return;

        jugando = true;
        terminado = false;
        btnComenzar.style.display = "none";

        mostrarMensaje(
            "¡Comenzó el desafío! Recoge una semilla con E y plántala con ESPACIO."
        );
    }

    function recogerSemilla() {
        if (!jugando) return;

        if (semillaEnMano()) {
            mostrarMensaje(
                "Ya llevas una semilla. Busca un espacio vacío y pulsa ESPACIO."
            );
            return;
        }

        // Recuperar primero una semilla robada por un animal cercano.
        const ladron = animales
            .filter(a => a.semillaId !== null)
            .map(a => ({ animal: a, d: distancia(jugador, a) }))
            .filter(a => a.d < 42)
            .sort((a, b) => a.d - b.d)[0];

        if (ladron) {
            const semilla = semillas.find(
                s => s.id === ladron.animal.semillaId
            );

            if (semilla && semilla.estado === "animal") {
                semilla.estado = "jugador";
                semilla.animalId = null;
                ladron.animal.semillaId = null;

                actualizarDatos();
                mostrarMensaje("¡Recuperaste la semilla robada!");
                return;
            }
        }

        const cercana = semillasDelSuelo()
            .map(s => ({ semilla: s, d: distancia(jugador, s) }))
            .filter(item => item.d < 34)
            .sort((a, b) => a.d - b.d)[0];

        if (!cercana) {
            mostrarMensaje("Acércate a una semilla del suelo y pulsa E.");
            return;
        }

        cercana.semilla.estado = "jugador";
        actualizarDatos();

        mostrarMensaje(
            "¡Semilla recogida! Acércate a un espacio vacío y pulsa ESPACIO."
        );
    }

    function plantar() {
        if (!jugando) return;

        const semilla = semillaEnMano();

        if (!semilla) {
            mostrarMensaje("Primero recoge una semilla pulsando E.");
            return;
        }

        const cercana = parcelas
            .filter(p => !p.plantada)
            .map(p => ({ parcela: p, d: distancia(jugador, p) }))
            .filter(item => item.d < 43)
            .sort((a, b) => a.d - b.d)[0];

        if (!cercana) {
            mostrarMensaje("Acércate a un espacio vacío para plantar.");
            return;
        }

        semilla.estado = "usada";
        semilla.animalId = null;

        cercana.parcela.plantada = true;
        cercana.parcela.tipo = Math.random() < 0.62 ? "arbol" : "flores";

        actualizarDatos();

        if (contarPlantadas() >= OBJETIVO) {
            completarDesafio();
        } else {
            mostrarMensaje(
                cercana.parcela.tipo === "arbol"
                    ? "¡Creció un árbol! Busca otra semilla."
                    : "¡Crecieron flores! Continúa reforestando."
            );
        }
    }

    function completarDesafio() {
        jugando = false;
        terminado = true;
        ganado = true;

        btnComenzar.style.display = "none";

        mostrarMensaje(
            "¡Felicidades! Superaste el desafío de dificultad 10/10 y reforestaste todo el terreno."
        );

        actualizarDatos();
        dibujar();
    }

    function perderDesafio() {
        jugando = false;
        terminado = true;
        ganado = false;

        btnComenzar.style.display = "inline-flex";
        btnComenzar.textContent = "Intentar de nuevo";

        mostrarMensaje(
            "Se terminó el tiempo. Pulsa «Intentar de nuevo» para volver a intentarlo."
        );

        actualizarDatos();
        dibujar();
    }

    function actualizarJugador(dt) {
        let dx = 0;
        let dy = 0;

        if (teclas.ArrowUp || teclas.w || teclas.W) dy--;
        if (teclas.ArrowDown || teclas.s || teclas.S) dy++;
        if (teclas.ArrowLeft || teclas.a || teclas.A) dx--;
        if (teclas.ArrowRight || teclas.d || teclas.D) dx++;

        if (dx && dy) {
            dx *= 0.7071;
            dy *= 0.7071;
        }

        const nx = jugador.x + dx * jugador.velocidad * dt;
        const ny = jugador.y + dy * jugador.velocidad * dt;

        if (
            nx > jugador.radio &&
            nx < W - jugador.radio &&
            !enLago(nx, jugador.y, jugador.radio)
        ) {
            jugador.x = nx;
        }

        if (
            ny > jugador.radio &&
            ny < H - jugador.radio &&
            !enLago(jugador.x, ny, jugador.radio)
        ) {
            jugador.y = ny;
        }
    }

    function actualizarAnimales(dt) {
        for (const animal of animales) {
            animal.cambioObjetivo -= dt;

            /*
             * Cuando llevan una semilla, huyen del jugador.
             * Si no llevan nada, persiguen semillas cercanas,
             * pero solo durante un tiempo antes de volver a recorrer
             * el terreno.
             */
            if (animal.semillaId !== null) {
                const angulo = Math.atan2(
                    animal.y - jugador.y,
                    animal.x - jugador.x
                );

                animal.objetivoX = Math.max(
                    30,
                    Math.min(W - 30, animal.x + Math.cos(angulo) * 130)
                );

                animal.objetivoY = Math.max(
                    30,
                    Math.min(H - 30, animal.y + Math.sin(angulo) * 130)
                );

                animal.cambioObjetivo = 0.2;
            } else {
                const semillasCercanas = semillasDelSuelo()
                    .map(s => ({ semilla: s, d: distancia(animal, s) }))
                    .filter(item => item.d < 150)
                    .sort((a, b) => a.d - b.d);

                if (semillasCercanas.length && Math.random() < 0.025) {
                    animal.objetivoX = semillasCercanas[0].semilla.x;
                    animal.objetivoY = semillasCercanas[0].semilla.y;
                    animal.cambioObjetivo = 0.45;
                } else if (animal.cambioObjetivo <= 0) {
                    elegirDestino(animal);
                }
            }

            const dx = animal.objetivoX - animal.x;
            const dy = animal.objetivoY - animal.y;
            const d = Math.hypot(dx, dy);

            if (d > 2) {
                const paso = Math.min(d, animal.velocidad * dt);
                const nx = animal.x + dx / d * paso;
                const ny = animal.y + dy / d * paso;

                if (
                    nx > 18 &&
                    nx < W - 18 &&
                    ny > 18 &&
                    ny < H - 18 &&
                    !enLago(nx, ny, 15)
                ) {
                    animal.x = nx;
                    animal.y = ny;
                } else {
                    // Si encuentra un obstáculo, cambia de dirección.
                    elegirDestino(animal);
                }
            } else if (animal.cambioObjetivo <= 0) {
                elegirDestino(animal);
            }

            // Robar una semilla del suelo al pasar cerca.
            if (animal.semillaId === null) {
                const robada = semillasDelSuelo().find(
                    s => distancia(animal, s) < 17
                );

                if (robada) {
                    robada.estado = "animal";
                    robada.animalId = animal.id;
                    animal.semillaId = robada.id;

                    mostrarMensaje(
                        animal.tipo === "zorro"
                            ? "¡Un zorro robó una semilla! Acércate y pulsa E para recuperarla."
                            : "¡Un conejo robó una semilla! Acércate y pulsa E para recuperarla."
                    );
                }
            }

            if (animal.semillaId !== null) {
                const semilla = semillas.find(
                    s => s.id === animal.semillaId
                );

                if (semilla && semilla.estado === "animal") {
                    semilla.x = animal.x - 8;
                    semilla.y = animal.y + 11;
                }
            }
        }
    }

    function actualizar(dt) {
        if (!jugando) return;

        tiempoRestante -= dt;

        if (tiempoRestante <= 0) {
            tiempoRestante = 0;
            perderDesafio();
            return;
        }

        actualizarJugador(dt);
        actualizarAnimales(dt);
        actualizarDatos();
    }

    function dibujarTerreno() {
        ctx.fillStyle = "#b8d994";
        ctx.fillRect(0, 0, W, H);

        ctx.globalAlpha = 0.35;
        ctx.strokeStyle = "#5b9149";
        ctx.lineWidth = 1.2;

        for (const p of pasto) {
            ctx.beginPath();
            ctx.moveTo(p.x, p.y);
            ctx.lineTo(p.x + p.inclinacion, p.y - p.alto);
            ctx.stroke();
        }

        ctx.globalAlpha = 1;

        for (const f of flores) {
            ctx.strokeStyle = "#467e3d";
            ctx.lineWidth = 1.4;
            ctx.beginPath();
            ctx.moveTo(f.x, f.y + 3);
            ctx.lineTo(f.x, f.y + 9);
            ctx.stroke();

            ctx.fillStyle = f.color;

            for (let i = 0; i < 5; i++) {
                const a = i * Math.PI * 2 / 5;

                ctx.beginPath();
                ctx.arc(
                    f.x + Math.cos(a) * f.tamano,
                    f.y + Math.sin(a) * f.tamano,
                    f.tamano * 0.75,
                    0,
                    Math.PI * 2
                );
                ctx.fill();
            }

            ctx.fillStyle = "#e9b944";
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.tamano * 0.55, 0, Math.PI * 2);
            ctx.fill();
        }

        for (const lago of lagos) {
            ctx.fillStyle = "#82c6d3";
            ctx.beginPath();
            ctx.ellipse(
                lago.x, lago.y, lago.rx, lago.ry,
                -0.1, 0, Math.PI * 2
            );
            ctx.fill();

            ctx.strokeStyle = "#559fac";
            ctx.lineWidth = 3;
            ctx.stroke();

            ctx.strokeStyle = "#d4f3f1";
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(lago.x - lago.rx * 0.45, lago.y - 4);
            ctx.quadraticCurveTo(
                lago.x - 10, lago.y - 13,
                lago.x + lago.rx * 0.45, lago.y - 2
            );
            ctx.stroke();
        }

        ctx.strokeStyle = "#709d59";
        ctx.lineWidth = 5;
        ctx.strokeRect(3, 3, W - 6, H - 6);
    }

    function dibujarParcela(p) {
        ctx.fillStyle = p.plantada ? "#8c6947" : "#9a7652";
        ctx.beginPath();
        ctx.ellipse(p.x, p.y + 7, 17, 10, 0, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = p.plantada ? "#765438" : "#b28b62";
        ctx.beginPath();
        ctx.ellipse(p.x, p.y + 5, 14, 7, 0, 0, Math.PI * 2);
        ctx.fill();

        if (!p.plantada) {
            ctx.strokeStyle = "#f6e6bc";
            ctx.lineWidth = 2;
            ctx.setLineDash([3, 3]);
            ctx.beginPath();
            ctx.arc(p.x, p.y + 4, 11, 0, Math.PI * 2);
            ctx.stroke();
            ctx.setLineDash([]);
            return;
        }

        if (p.tipo === "arbol") {
            ctx.fillStyle = "#76502f";
            ctx.fillRect(p.x - 3, p.y - 13, 6, 22);

            ctx.fillStyle = "#397d43";
            ctx.beginPath();
            ctx.arc(p.x, p.y - 18, 15, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#5b9e52";
            ctx.beginPath();
            ctx.arc(p.x - 7, p.y - 23, 9, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#75b85c";
            ctx.beginPath();
            ctx.arc(p.x + 6, p.y - 25, 8, 0, Math.PI * 2);
            ctx.fill();
        } else {
            const colores = ["#f6d45d", "#f7a8c4", "#ffffff", "#c8a7f5"];

            for (let i = 0; i < 5; i++) {
                const fx = p.x + Math.cos(i * 1.25) * 9;
                const fy = p.y - 7 + Math.sin(i * 1.25) * 5;

                ctx.strokeStyle = "#3f8146";
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(fx, fy);
                ctx.lineTo(fx, fy + 10);
                ctx.stroke();

                ctx.fillStyle = colores[i % colores.length];
                ctx.beginPath();
                ctx.arc(fx, fy - 2, 4, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = "#e7b83d";
                ctx.beginPath();
                ctx.arc(fx, fy - 2, 1.5, 0, Math.PI * 2);
                ctx.fill();
            }
        }
    }

    function dibujarSemilla(s) {
        if (s.estado === "usada" || s.estado === "animal") return;

        let x = s.x;
        let y = s.y;

        if (s.estado === "jugador") {
            x = jugador.x + 13;
            y = jugador.y + 12;
        }

        ctx.fillStyle = "#76502f";
        ctx.beginPath();
        ctx.ellipse(x, y, 5, 7, -0.5, 0, Math.PI * 2);
        ctx.fill();

        ctx.strokeStyle = "#c39b62";
        ctx.lineWidth = 1.3;
        ctx.beginPath();
        ctx.moveTo(x - 1, y - 4);
        ctx.lineTo(x + 1, y + 4);
        ctx.stroke();
    }

    function dibujarJugador() {
        ctx.fillStyle = "#25452d35";
        ctx.beginPath();
        ctx.ellipse(jugador.x, jugador.y + 14, 12, 5, 0, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = "#3d77b8";
        ctx.beginPath();
        ctx.roundRect(jugador.x - 9, jugador.y - 2, 18, 21, 5);
        ctx.fill();

        ctx.fillStyle = "#e9bb8a";
        ctx.beginPath();
        ctx.arc(jugador.x, jugador.y - 9, 9, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = "#493327";
        ctx.beginPath();
        ctx.arc(jugador.x, jugador.y - 12, 8, Math.PI, Math.PI * 2);
        ctx.fill();

        ctx.strokeStyle = "#314b67";
        ctx.lineWidth = 4;
        ctx.beginPath();
        ctx.moveTo(jugador.x - 4, jugador.y + 17);
        ctx.lineTo(jugador.x - 5, jugador.y + 22);
        ctx.moveTo(jugador.x + 4, jugador.y + 17);
        ctx.lineTo(jugador.x + 5, jugador.y + 22);
        ctx.stroke();
    }

    function dibujarAnimal(a) {
        ctx.save();

        if (a.tipo === "conejo") {
            ctx.fillStyle = "#eee9df";

            ctx.beginPath();
            ctx.ellipse(a.x - 5, a.y - 11, 4, 10, -0.2, 0, Math.PI * 2);
            ctx.ellipse(a.x + 4, a.y - 11, 4, 10, 0.2, 0, Math.PI * 2);
            ctx.fill();

            ctx.beginPath();
            ctx.ellipse(a.x, a.y, 12, 9, 0, 0, Math.PI * 2);
            ctx.arc(a.x + 8, a.y - 4, 7, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#ffffff";
            ctx.beginPath();
            ctx.arc(a.x - 11, a.y + 1, 4, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#453b34";
            ctx.beginPath();
            ctx.arc(a.x + 10, a.y - 5, 1.5, 0, Math.PI * 2);
            ctx.fill();
        } else {
            ctx.fillStyle = "#d87535";

            ctx.beginPath();
            ctx.ellipse(a.x, a.y, 13, 8, 0, 0, Math.PI * 2);
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(a.x + 4, a.y - 5);
            ctx.lineTo(a.x + 9, a.y - 14);
            ctx.lineTo(a.x + 13, a.y - 5);
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(a.x + 10, a.y - 5);
            ctx.lineTo(a.x + 17, a.y - 12);
            ctx.lineTo(a.x + 17, a.y - 3);
            ctx.fill();

            ctx.fillStyle = "#fff0dc";
            ctx.beginPath();
            ctx.moveTo(a.x + 7, a.y - 2);
            ctx.lineTo(a.x + 17, a.y + 1);
            ctx.lineTo(a.x + 8, a.y + 3);
            ctx.fill();

            ctx.fillStyle = "#4a3025";
            ctx.beginPath();
            ctx.arc(a.x + 12, a.y - 5, 1.5, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "#d87535";
            ctx.beginPath();
            ctx.moveTo(a.x - 9, a.y + 2);
            ctx.lineTo(a.x - 20, a.y - 5);
            ctx.lineTo(a.x - 17, a.y + 7);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = "#fff0dc";
            ctx.beginPath();
            ctx.arc(a.x - 18, a.y + 5, 3, 0, Math.PI * 2);
            ctx.fill();
        }

        ctx.restore();
    }

    function dibujar() {
        dibujarTerreno();

        parcelas.forEach(dibujarParcela);
        semillas.forEach(dibujarSemilla);
        animales.forEach(dibujarAnimal);
        dibujarJugador();

        if (!jugando) {
            ctx.fillStyle = "#183c2475";
            ctx.fillRect(0, 0, W, H);

            ctx.fillStyle = "#ffffff";
            ctx.textAlign = "center";
            ctx.font = "bold 32px Arial";

            let titulo = "¡Desafío 10/10!";

            if (ganado) {
                titulo = "¡Bosque reforestado!";
            } else if (terminado) {
                titulo = "Tiempo terminado";
            }

            ctx.fillText(titulo, W / 2, H / 2 - 5);

            ctx.font = "16px Arial";

            let subtitulo = "Planta los 18 espacios para ganar.";

            if (ganado) {
                subtitulo = "¡Superaste el desafío más difícil!";
            } else if (terminado) {
                subtitulo = "Pulsa Intentar de nuevo para volver a jugar.";
            }

            ctx.fillText(subtitulo, W / 2, H / 2 + 28);
        }
    }

    function bucle(timestamp) {
        if (!ultimoTiempo) ultimoTiempo = timestamp;

        const dt = Math.min((timestamp - ultimoTiempo) / 1000, 0.04);
        ultimoTiempo = timestamp;

        actualizar(dt);
        dibujar();

        requestAnimationFrame(bucle);
    }

    document.addEventListener("keydown", event => {
        const tecla = event.key;

        if (["ArrowUp", "ArrowDown", "ArrowLeft", "ArrowRight", " "]
            .includes(tecla)) {
            event.preventDefault();
        }

        teclas[tecla] = true;

        if (event.repeat) return;

        if (tecla.toLowerCase() === "e") {
            recogerSemilla();
        }

        if (tecla === " ") {
            plantar();
        }
    });

    document.addEventListener("keyup", event => {
        teclas[event.key] = false;
    });

    btnComenzar.addEventListener("click", () => {
        if (terminado && !ganado) {
            crearDesafio();
        }

        comenzarJuego();
    });

    btnReiniciar.addEventListener("click", () => {
        crearDesafio();
        comenzarJuego();

        mostrarMensaje(
            "Desafío reiniciado. Recoge semillas y planta los 18 espacios."
        );
    });

    document.querySelectorAll("[data-mover]").forEach(boton => {
        const mapa = {
            arriba: "ArrowUp",
            abajo: "ArrowDown",
            izquierda: "ArrowLeft",
            derecha: "ArrowRight"
        };

        const tecla = mapa[boton.dataset.mover];

        boton.addEventListener("pointerdown", event => {
            event.preventDefault();
            teclas[tecla] = true;
        });

        function soltar() {
            teclas[tecla] = false;
        }

        boton.addEventListener("pointerup", soltar);
        boton.addEventListener("pointerleave", soltar);
        boton.addEventListener("pointercancel", soltar);
    });

    crearDesafio();
    requestAnimationFrame(bucle);
})();
</script>

</body>
</html>






