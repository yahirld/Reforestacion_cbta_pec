
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EcoSuelo Inteligente | Naturaleza y Diseño</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f4f0e8;
            color: #20251f;
            font-family: 'DM Sans', sans-serif;
        }

        .barra-superior {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 7%;
            border-bottom: 1px solid #d8d3c8;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            letter-spacing: -1px;
        }

        .logo span {
            color: #547653;
        }

        .numero {
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .portada {
            padding: 55px 7% 70px;
        }

        .etiqueta {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #62765b;
            margin-bottom: 22px;
        }

        .titulo-principal {
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 8vw, 108px);
            font-weight: 400;
            line-height: 0.98;
            letter-spacing: -4px;
            max-width: 950px;
        }

        .titulo-principal em {
            color: #617b58;
            font-weight: 400;
        }

        .introduccion {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 35px;
            align-items: center;
            margin-top: 40px;
        }

        .texto-intro {
            max-width: 420px;
            font-size: 14px;
            line-height: 1.9;
            color: #65665d;
        }

        .imagen-portada {
            position: relative;
            height: 430px;
            overflow: hidden;
            background: #dce0d2;
        }

        .imagen-portada img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.7s ease;
        }

        .imagen-portada:hover img {
            transform: scale(1.04);
        }

        .texto-imagen {
            position: absolute;
            left: 25px;
            bottom: 25px;
            color: white;
            font-size: 10px;
            letter-spacing: 3px;
            text-transform: uppercase;
            text-shadow: 0 1px 8px #333;
        }

        .panel-central {
            padding: 75px 7%;
            background: #e7e3d8;
            text-align: center;
        }

        .panel-central .etiqueta {
            margin-bottom: 18px;
        }

        .panel-central h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(35px, 5vw, 62px);
            font-weight: 400;
            line-height: 1.15;
            max-width: 760px;
            margin: 0 auto 20px;
        }

        .panel-central p {
            color: #66685f;
            font-size: 14px;
            line-height: 1.8;
            max-width: 580px;
            margin: 0 auto;
        }

        .botones {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 32px;
        }

        .boton {
            display: inline-block;
            padding: 16px 29px;
            text-decoration: none;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s ease;
        }

        .boton-principal {
            background: #283d2c;
            color: white;
            border: 1px solid #283d2c;
        }

        .boton-principal:hover {
            background: #486749;
            border-color: #486749;
        }

        .boton-secundario {
            color: #283d2c;
            border: 1px solid #283d2c;
        }

        .boton-secundario:hover {
            background: #283d2c;
            color: white;
        }

        .seccion-proyecto {
            padding: 85px 7%;
        }

        .encabezado-seccion {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 25px;
            margin-bottom: 35px;
        }

        .encabezado-seccion h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(35px, 5vw, 60px);
            font-weight: 400;
        }

        .encabezado-seccion p {
            max-width: 300px;
            color: #66685f;
            font-size: 13px;
            line-height: 1.8;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .tarjeta {
            background: #fffdf8;
            padding-bottom: 25px;
        }

        .tarjeta img {
            width: 100%;
            height: 245px;
            object-fit: cover;
            display: block;
        }

        .tarjeta-contenido {
            padding: 24px 22px 0;
        }

        .tarjeta-numero {
            color: #75866b;
            font-size: 10px;
            letter-spacing: 2px;
        }

        .tarjeta h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 400;
            margin: 12px 0;
        }

        .tarjeta p {
            font-size: 13px;
            line-height: 1.8;
            color: #686960;
        }

        .franja-final {
            padding: 55px 7%;
            background: #283d2c;
            color: #f4f0e8;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .franja-final h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 48px);
            font-weight: 400;
        }

        .franja-final p {
            margin-top: 12px;
            color: #d4ddcf;
            font-size: 13px;
            line-height: 1.8;
            max-width: 550px;
        }

        .franja-final a {
            color: #283d2c;
            background: #f4f0e8;
            padding: 16px 24px;
            text-decoration: none;
            font-size: 11px;
            letter-spacing: 1px;
            white-space: nowrap;
            transition: 0.3s;
        }

        .franja-final a:hover {
            background: #d9e1d3;
        }

        footer {
            padding: 25px 7%;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #77776d;
            font-size: 11px;
            border-top: 1px solid #d8d3c8;
        }

        @media (max-width: 750px) {
            .barra-superior {
                padding: 20px 6%;
            }

            .numero {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .portada {
                padding: 45px 6%;
            }

            .titulo-principal {
                letter-spacing: -2px;
            }

            .introduccion {
                grid-template-columns: 1fr;
            }

            .imagen-portada {
                height: 300px;
            }

            .panel-central {
                padding: 60px 6%;
            }

            .seccion-proyecto {
                padding: 60px 6%;
            }

            .encabezado-seccion {
                align-items: start;
                flex-direction: column;
            }

            .tarjetas {
                grid-template-columns: 1fr;
            }

            .tarjeta img {
                height: 280px;
            }

            .franja-final {
                align-items: flex-start;
                flex-direction: column;
            }

            footer {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <header class="barra-superior">
        <div class="logo">EcoSuelo<span>.</span></div>
        <div class="numero">CBTA 35 · Leona Vicario</div>
    </header>

    <main>

        <section class="portada">
            <div class="etiqueta">Naturaleza · Tecnología · Futuro</div>

            <h1 class="titulo-principal">
                Una nueva mirada<br>
                hacia el <em>medio ambiente.</em>
            </h1>

            <div class="introduccion">
                <p class="texto-intro">
                    EcoSuelo Inteligente es una propuesta que combina la
                    tecnología con el cuidado de la naturaleza. Un espacio
                    dedicado a conocer la flora, observar las condiciones
                    ambientales y mejorar el mantenimiento de las áreas verdes.
                </p>

                <div class="imagen-portada">
                    <img
                        src="https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1400&q=85"
                        alt="Paisaje natural con árboles y vegetación"
                    >
                    <div class="texto-imagen">
                        Cuidar la naturaleza comienza con conocerla
                    </div>
                </div>
            </div>
        </section>

        <section class="panel-central" id="proyecto">
            <div class="etiqueta">EcoSuelo Inteligente · Proyecto ambiental</div>

            <h2>
                El futuro de nuestras áreas verdes comienza aquí.
            </h2>

            <p>
                Explora una propuesta que busca registrar las plantas,
                comprender el entorno y organizar acciones para conservar
                los espacios naturales de nuestra comunidad escolar.
            </p>

            <div class="botones">
                <a href="{{ route('welcome') }}" class="boton boton-principal">
                    Explorar contenido
                </a>

                <a href="{{ route('welcome') }}" class="boton boton-secundario">
                    Conocer el proyecto
                </a>
            </div>
        </section>

        <section class="seccion-proyecto">
            <div class="encabezado-seccion">
                <div>
                    <div class="etiqueta">Nuestra propuesta</div>
                    <h2>Conocer para conservar.</h2>
                </div>

                <p>
                    Tres áreas de trabajo para comprender y cuidar
                    mejor los recursos naturales.
                </p>
            </div>

            <div class="tarjetas">

                <article class="tarjeta">
                    <img
                        src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=900&q=85"
                        alt="Plantas verdes"
                    >

                    <div class="tarjeta-contenido">
                        <div class="tarjeta-numero">01 / FLORA</div>
                        <h3>Catálogo de flora</h3>
                        <p>
                            Registro de plantas y sus características para
                            conocer mejor la vegetación de nuestro entorno.
                        </p>
                    </div>
                </article>

                <article class="tarjeta">
                    <img
                        src="https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=900&q=85"
                        alt="Montañas y paisaje natural"
                    >

                    <div class="tarjeta-contenido">
                        <div class="tarjeta-numero">02 / AMBIENTE</div>
                        <h3>Monitoreo ambiental</h3>
                        <p>
                            Observación y registro de las condiciones del
                            entorno que pueden influir en las áreas verdes.
                        </p>
                    </div>
                </article>

                <article class="tarjeta">
                    <img
                        src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=900&q=85"
                        alt="Persona cuidando plantas"
                    >

                    <div class="tarjeta-contenido">
                        <div class="tarjeta-numero">03 / CONSERVACIÓN</div>
                        <h3>Bitácora de mantenimiento</h3>
                        <p>
                            Organización de actividades de riego, limpieza,
                            cuidado de plantas y conservación de jardines.
                        </p>
                    </div>
                </article>

            </div>
        </section>

        <section class="franja-final">
            <div>
                <div class="etiqueta">Nuestro compromiso</div>
                <h2>Pequeñas acciones, grandes cambios.</h2>
                <p>
                    Promovemos el conocimiento ambiental y la participación
                    para mantener espacios verdes más saludables y sostenibles.
                </p>
            </div>

            <a href="{{ route('welcome') }}">Ver información</a>
        </section>

    </main>

    <footer>
        <div>EcoSuelo Inteligente</div>
        <div>CBTA 35 · Leona Vicario</div>
        <div>Tecnología para cuidar nuestro entorno</div>
    </footer>

</body>
</html>










<br>
<a href="{{route('welcome')}}">Contenido</a><br>
<a href="{{route('conocer')}}">Contenido</a><br>