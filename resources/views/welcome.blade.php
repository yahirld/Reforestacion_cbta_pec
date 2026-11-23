
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reforestación | CBTA 35 Leona Vicario</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --verde: #285b3b;
            --verde-oscuro: #102d20;
            --verde-medio: #527c4c;
            --verde-claro: #dce9d2;
            --crema: #faf8f1;
            --blanco: #ffffff;
            --texto: #25352a;
            --gris: #657368;
            --linea: #dce4d8;
            --dorado: #d5b77a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--crema);
            color: var(--texto);
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            width: 100%;
            object-fit: cover;
        }

        button {
            font-family: inherit;
        }

        /* ANIMACIONES */

        .revelar {
            opacity: 0;
            transform: translateY(25px);
            animation: aparecer 1s ease forwards;
        }

        .demora-1 {
            animation-delay: .15s;
        }

        .demora-2 {
            animation-delay: .3s;
        }

        .demora-3 {
            animation-delay: .45s;
        }

        @keyframes aparecer {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes brillo {
            0%, 100% {
                opacity: .4;
            }

            50% {
                opacity: .9;
            }
        }

        /* NAVEGACIÓN */

        .barra {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            padding: 16px 7%;
            background: rgba(250, 248, 241, .96);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--linea);
        }

        .marca {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .marca-simbolo {
            display: grid;
            place-items: center;
            width: 43px;
            height: 43px;
            border: 1px solid #a9bd9d;
            border-radius: 50%;
            color: var(--verde);
            font-family: 'Playfair Display', serif;
            font-size: 24px;
        }

        .marca-texto {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            line-height: 1.1;
        }

        .marca-texto small {
            display: block;
            margin-top: 5px;
            color: var(--verde-medio);
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .menu {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 22px;
        }

        .menu a {
            position: relative;
            color: #3f5144;
            font-size: 11px;
            transition: color .3s;
        }

        .menu a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 1px;
            background: var(--verde);
            transition: width .3s;
        }

        .menu a:hover {
            color: var(--verde);
        }

        .menu a:hover::after {
            width: 100%;
        }

        /* BOTONES */

        .boton {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding: 14px 22px;
            border: 1px solid var(--verde);
            background: var(--verde);
            color: white;
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: .3s ease;
        }

        .boton:hover {
            background: #416d46;
            border-color: #416d46;
            transform: translateY(-3px);
        }

        .boton-borde {
            background: transparent;
            color: white;
            border-color: rgba(255,255,255,.6);
        }

        .boton-borde:hover {
            background: white;
            color: var(--verde-oscuro);
            border-color: white;
        }

        /* PORTADA CON FOTOGRAFÍA REAL DE LA ESCUELA */

        .portada {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 690px;
            padding: 85px 7%;
            overflow: hidden;
            background:
                linear-gradient(
                    90deg,
                    rgba(12, 37, 25, .94) 0%,
                    rgba(12, 37, 25, .78) 48%,
                    rgba(12, 37, 25, .30) 100%
                ),
                url("{{ asset('images/im14.jpeg') }}") center 48% / cover no-repeat,
                var(--verde-oscuro);
            color: white;
        }

        .portada::after {
            content: "";
            position: absolute;
            inset: 0;
            border-bottom: 5px solid var(--dorado);
            pointer-events: none;
        }

        .portada-contenido {
            position: relative;
            z-index: 2;
            max-width: 850px;
        }

        .sobrelinea {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 24px;
            color: #d4e3c9;
            font-size: 10px;
            letter-spacing: 3px;
            line-height: 1.8;
            text-transform: uppercase;
        }

        .sobrelinea::before {
            content: "";
            display: block;
            width: 35px;
            height: 1px;
            background: var(--dorado);
        }

        .portada h1 {
            max-width: 850px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(48px, 7.4vw, 91px);
            font-weight: 400;
            line-height: 1.04;
            letter-spacing: -2px;
        }

        .portada h1 em {
            color: #c7dda9;
            font-weight: 400;
        }

        .portada-descripcion {
            max-width: 590px;
            margin-top: 25px;
            color: #e0e8de;
            font-size: 14px;
            line-height: 2;
        }

        .portada-botones {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .portada .boton {
            background: #c7dda9;
            border-color: #c7dda9;
            color: var(--verde-oscuro);
        }

        .portada .boton:hover {
            background: white;
            border-color: white;
        }

        .portada .boton-borde {
            background: transparent;
            border-color: rgba(255,255,255,.65);
            color: white;
        }

        .portada .boton-borde:hover {
            background: white;
            color: var(--verde-oscuro);
        }

        .portada-pie {
            position: absolute;
            right: 7%;
            bottom: 30px;
            z-index: 2;
            color: rgba(255,255,255,.85);
            font-size: 9px;
            letter-spacing: 2px;
            text-align: right;
            text-transform: uppercase;
        }

        /* FRANJA INFORMATIVA */

        .franja {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            background: var(--verde-oscuro);
            color: white;
        }

        .franja-item {
            padding: 30px 25px;
            border-right: 1px solid rgba(255,255,255,.15);
            text-align: center;
        }

        .franja-item:last-child {
            border-right: none;
        }

        .franja-item strong {
            display: block;
            margin-bottom: 8px;
            color: #c7dda9;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 400;
        }

        .franja-item span {
            color: #d6e0d3;
            font-size: 11px;
            line-height: 1.8;
        }

        /* ESTILO GENERAL DE SECCIONES */

        .seccion {
            padding: 85px 7%;
        }

        .etiqueta {
            margin-bottom: 15px;
            color: var(--verde-medio);
            font-size: 10px;
            letter-spacing: 3px;
            line-height: 1.8;
            text-transform: uppercase;
        }

        .titulo-seccion {
            max-width: 750px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 400;
            line-height: 1.13;
        }

        .texto-intro {
            max-width: 650px;
            margin-top: 18px;
            color: var(--gris);
            font-size: 13px;
            line-height: 2;
        }

        .encabezado-seccion {
            display: flex;
            justify-content: space-between;
            align-items: end;
            gap: 35px;
            margin-bottom: 42px;
        }

        .encabezado-seccion .texto-intro {
            max-width: 390px;
            margin-top: 0;
        }

        /* SECCIÓN SOBRE LA ESCUELA */

        .escuela {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            background: var(--crema);
        }

        .escuela-foto {
            position: relative;
            min-height: 490px;
            overflow: hidden;
            background: #dce6d4;
        }

        .escuela-foto img {
            position: absolute;
            inset: 0;
            height: 100%;
            transition: transform .7s;
        }

        .escuela-foto:hover img {
            transform: scale(1.04);
        }

        .foto-etiqueta {
            position: absolute;
            right: 0;
            bottom: 0;
            padding: 15px 20px;
            background: var(--verde-oscuro);
            color: white;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .escuela-texto h2 {
            margin-bottom: 22px;
        }

        .escuela-texto p {
            margin-bottom: 17px;
            color: var(--gris);
            font-size: 13px;
            line-height: 2.1;
        }

        .frase-destacada {
            margin-top: 25px;
            padding: 20px 23px;
            border-left: 3px solid var(--verde-medio);
            background: #edf2e7;
            color: var(--verde-oscuro);
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            line-height: 1.5;
        }

        /* TARJETAS DE PLANTAS */

        .plantas {
            background: #eaf0e4;
        }

        .tarjetas-plantas {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
        }

        .tarjeta-planta {
            overflow: hidden;
            background: white;
            border: 1px solid rgba(40,91,59,.08);
            transition: transform .35s, box-shadow .35s;
        }

        .tarjeta-planta:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(30,70,40,.12);
        }

        .planta-imagen {
            position: relative;
            height: 240px;
            overflow: hidden;
            background: #d5e0cd;
        }

        .planta-imagen img {
            height: 100%;
            transition: transform .7s;
        }

        .tarjeta-planta:hover .planta-imagen img {
            transform: scale(1.06);
        }

        .planta-numero {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 11px;
            background: rgba(16,45,32,.91);
            color: white;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .planta-contenido {
            padding: 24px;
        }

        .planta-contenido h3 {
            margin-bottom: 7px;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 400;
        }

        .cientifico {
            margin-bottom: 17px;
            color: var(--verde-medio);
            font-size: 12px;
            font-style: italic;
        }

        .planta-contenido p {
            margin-bottom: 18px;
            color: var(--gris);
            font-size: 12px;
            line-height: 1.9;
        }

        .etiquetas-planta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .etiqueta-planta {
            padding: 6px 9px;
            background: #edf2e7;
            color: var(--verde);
            font-size: 9px;
        }

        .nota-especies {
            margin-top: 30px;
            padding: 22px 25px;
            border-left: 4px solid var(--verde);
            background: white;
            color: var(--gris);
            font-size: 12px;
            line-height: 2;
        }

        .nota-especies strong {
            color: var(--verde-oscuro);
        }

        /* FONDO FOTOGRÁFICO INTERMEDIO */

        .franja-fotografica {
            position: relative;
            display: flex;
            align-items: center;
            min-height: 430px;
            padding: 70px 7%;
            overflow: hidden;
            background:
                linear-gradient(
                    90deg,
                    rgba(16,45,32,.91),
                    rgba(16,45,32,.54)
                ),
                url("{{ asset('images/im2.jpg') }}") center 48% / cover no-repeat,
                var(--verde-oscuro);
            color: white;
            background-attachment: scroll;
        }

        .franja-fotografica-contenido {
            max-width: 750px;
        }

        .franja-fotografica h2 {
            margin-bottom: 22px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 5.5vw, 66px);
            font-weight: 400;
            line-height: 1.12;
        }

        .franja-fotografica p {
            max-width: 610px;
            color: #e0e8de;
            font-size: 13px;
            line-height: 2;
        }

        /* BENEFICIOS */

        .beneficios {
            background: white;
        }

        .rejilla-beneficios {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .beneficio {
            padding: 28px;
            border-top: 2px solid #a8bf99;
            background: #f6f7f1;
            transition: background .3s, transform .3s;
        }

        .beneficio:hover {
            background: #eaf0e4;
            transform: translateY(-4px);
        }

        .beneficio-numero {
            margin-bottom: 25px;
            color: #78956b;
            font-family: 'Playfair Display', serif;
            font-size: 33px;
        }

        .beneficio h3 {
            margin-bottom: 12px;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 400;
        }

        .beneficio p {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.9;
        }

        /* PLAN DE CUIDADO */

        .plan {
            background: var(--verde-oscuro);
            color: white;
        }

        .plan .etiqueta {
            color: #c7dda9;
        }

        .plan .texto-intro {
            color: #d6e0d3;
        }

        .pasos {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 25px;
            margin-top: 45px;
        }

        .paso {
            padding-top: 23px;
            border-top: 1px solid rgba(255,255,255,.35);
        }

        .paso-numero {
            margin-bottom: 22px;
            color: #c7dda9;
            font-family: 'Playfair Display', serif;
            font-size: 42px;
        }

        .paso h3 {
            margin-bottom: 12px;
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 400;
        }

        .paso p {
            color: #d6e0d3;
            font-size: 12px;
            line-height: 1.9;
        }

        .compromiso {
            margin-top: 48px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,.24);
            background: rgba(255,255,255,.045);
        }

        .compromiso h3 {
            margin-bottom: 13px;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 400;
        }

        .compromiso p {
            color: #d6e0d3;
            font-size: 13px;
            line-height: 2;
        }

        /* SEGUNDA FOTO DE LA ESCUELA */

        .galeria {
            background: var(--crema);
        }

        .galeria-grid {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 20px;
            margin-top: 38px;
        }

        .galeria-principal {
            position: relative;
            height: 440px;
            overflow: hidden;
            background: #d5e0cd;
        }

        .galeria-secundaria {
            position: relative;
            min-height: 440px;
            overflow: hidden;
            background: #d5e0cd;
        }

        .galeria-principal img,
        .galeria-secundaria img {
            height: 100%;
            transition: transform .7s;
        }

        .galeria-principal:hover img,
        .galeria-secundaria:hover img {
            transform: scale(1.04);
        }

        .galeria-rotulo {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: 20px;
            background: linear-gradient(transparent, rgba(10,30,19,.9));
            color: white;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* PARTICIPACIÓN */

        .participacion {
            background: #eaf0e4;
        }

        .lista-participacion {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 35px;
        }

        .participacion-item {
            padding: 25px;
            background: white;
            border: 1px solid var(--linea);
        }

        .participacion-item h3 {
            margin-bottom: 10px;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 400;
        }

        .participacion-item p {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.9;
        }

        /* CIERRE */

        .cierre {
            padding: 90px 7%;
            background:
                linear-gradient(
                    rgba(206,223,193,.94),
                    rgba(206,223,193,.94)
                ),
                url("{{ asset('images/im3.jpg') }}") center / cover no-repeat;
            text-align: center;
        }

        .cierre .etiqueta {
            color: var(--verde);
        }

        .cierre h2 {
            max-width: 900px;
            margin: 0 auto 22px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 6vw, 72px);
            font-weight: 400;
            line-height: 1.1;
        }

        .cierre p {
            max-width: 670px;
            margin: 0 auto 30px;
            color: #405943;
            font-size: 13px;
            line-height: 2;
        }

        /* PIE DE PÁGINA */

        footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 28px 7%;
            background: #0b2418;
            color: #d7e4d4;
            font-size: 10px;
        }

        .pie-marca {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .pie-marca small {
            display: block;
            margin-top: 5px;
            color: #b7c9ae;
            font-family: 'DM Sans', sans-serif;
            font-size: 9px;
            letter-spacing: 1px;
        }

        /* BOTÓN VOLVER ARRIBA */

        .volver-arriba {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 999;
            width: 46px;
            height: 46px;
            border: none;
            background: var(--verde);
            color: white;
            font-size: 23px;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: .3s;
        }

        .volver-arriba.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .volver-arriba:hover {
            background: var(--verde-medio);
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .barra {
                padding: 15px 5%;
            }

            .menu {
                gap: 14px;
            }

            .portada {
                padding-right: 5%;
                padding-left: 5%;
            }

            .seccion {
                padding-right: 5%;
                padding-left: 5%;
            }

            .tarjetas-plantas,
            .rejilla-beneficios {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pasos {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .barra {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .menu {
                justify-content: flex-start;
                gap: 12px 17px;
            }

            .menu a {
                font-size: 10px;
            }

            .portada {
                min-height: 640px;
                padding-top: 65px;
                padding-bottom: 80px;
                background-position: center;
            }

            .portada h1 {
                font-size: clamp(43px, 10vw, 64px);
                letter-spacing: -1px;
            }

            .portada-descripcion {
                font-size: 13px;
            }

            .portada-pie {
                right: 5%;
                bottom: 18px;
                font-size: 8px;
            }

            .franja {
                grid-template-columns: 1fr;
            }

            .franja-item {
                border-right: none;
                border-bottom: 1px solid rgba(255,255,255,.15);
            }

            .franja-item:last-child {
                border-bottom: none;
            }

            .seccion {
                padding-top: 60px;
                padding-bottom: 60px;
            }

            .encabezado-seccion {
                align-items: flex-start;
                flex-direction: column;
                gap: 18px;
            }

            .escuela {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .escuela-foto {
                min-height: 350px;
            }

            .tarjetas-plantas,
            .rejilla-beneficios {
                grid-template-columns: 1fr;
            }

            .planta-imagen {
                height: 250px;
            }

            .franja-fotografica {
                min-height: 390px;
                padding: 55px 5%;
            }

            .pasos {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .galeria-grid {
                grid-template-columns: 1fr;
            }

            .galeria-principal {
                height: 330px;
            }

            .galeria-secundaria {
                min-height: 330px;
            }

            .lista-participacion {
                grid-template-columns: 1fr;
            }

            .cierre {
                padding: 65px 5%;
            }

            footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 27px 5%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }

            .revelar {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- BARRA DE NAVEGACIÓN -->

    <header class="barra">

        <a href="#inicio" class="marca">
            <span class="marca-simbolo">C</span>

            <span class="marca-texto">
                CBTA 35
                <small>Leona Vicario · Medio ambiente</small>
            </span>
        </a>

        <nav class="menu">
            <a href="#inicio">Inicio</a>
            <a href="#escuela">La escuela</a>
            <a href="#plantas">Especies</a>
            <a href="#beneficios">Beneficios</a>
            <a href="#cuidados">Cuidados</a>
            <a href="#participacion">Participación</a>
        </nav>

    </header>

    <main>

        <!-- PORTADA -->

        <section class="portada" id="inicio">

            <div class="portada-contenido revelar">

                <div class="sobrelinea">
                    Proyecto de reforestación escolar
                </div>

                <h1>
                    Cuidar nuestras raíces,
                    <br>
                    <em>cultivar el futuro.</em>
                </h1>

                <p class="portada-descripcion">
                    Después de la reforestación del CBTA 35 Leona Vicario,
                    el compromiso continúa. Conocer las plantas de nuestra
                    región, elegir las especies apropiadas y cuidarlas
                    permitirá conservar y mejorar las áreas verdes
                    de nuestra escuela.
                </p>

                <div class="portada-botones">

                    <a href="#plantas" class="boton">
                        Descubrir las especies
                    </a>

                    <a href="#cuidados" class="boton boton-borde">
                        Plan de cuidados
                    </a>

                </div>

            </div>

            <div class="portada-pie">
                Naturaleza · Comunidad · Futuro
            </div>

        </section>

        <!-- FRANJA INFORMATIVA -->

        <section class="franja">

            <div class="franja-item">
                <strong>01</strong>
                <span>Conocer la vegetación de nuestra región</span>
            </div>

            <div class="franja-item">
                <strong>02</strong>
                <span>Sembrar especies apropiadas para el terreno</span>
            </div>

            <div class="franja-item">
                <strong>03</strong>
                <span>Cuidar y registrar el crecimiento de las plantas</span>
            </div>

        </section>

        <!-- SOBRE LA ESCUELA -->

        <section class="seccion escuela" id="escuela">

            <div class="escuela-foto revelar">

                <img
                    src="{{ asset('images/im4.jpg') }}"
                    alt="Jardines y árboles de la escuela CBTA 35 Leona Vicario"
                    loading="lazy"
                >

                <div class="foto-etiqueta">
                    Áreas verdes del plantel
                </div>

            </div>

            <div class="escuela-texto revelar demora-1">

                <div class="etiqueta">
                    Nuestro espacio, nuestra responsabilidad
                </div>

                <h2 class="titulo-seccion">
                    Una escuela que crece junto con la naturaleza.
                </h2>

                <p>
                    Los árboles y jardines forman parte del entorno
                    cotidiano del CBTA 35 Leona Vicario. Conservarlos
                    y mejorar sus condiciones es una oportunidad para
                    aprender sobre el ambiente y participar en acciones
                    de cuidado colectivo.
                </p>

                <p>
                    Después de una jornada de reforestación, es importante
                    revisar el estado de las plantas, conocer cuáles
                    especies se adaptan al lugar y organizar las actividades
                    necesarias para que puedan desarrollarse.
                </p>

                <p>
                    La propuesta consiste en dar seguimiento a las plantas
                    existentes y planear nuevas siembras de manera
                    responsable, tomando en cuenta el suelo, el espacio,
                    el agua disponible y la orientación de especialistas.
                </p>

                <div class="frase-destacada">
                    “Sembrar es el comienzo; cuidar es lo que permite crecer”.
                </div>

            </div>

        </section>

        <!-- PLANTAS Y ÁRBOLES -->

        <section class="seccion plantas" id="plantas">

            <div class="encabezado-seccion">

                <div>
                    <div class="etiqueta">Flora para investigar</div>

                    <h2 class="titulo-seccion">
                        ¿Qué árboles podemos considerar?
                    </h2>
                </div>

                <p class="texto-intro">
                    Estas especies son opciones para investigar con
                    viveros y especialistas de la región. Antes de
                    plantarlas, hay que confirmar que sean adecuadas
                    para el sitio y el clima de la escuela.
                </p>

            </div>

            <div class="tarjetas-plantas">

                <!-- RAMÓN -->

                <article class="tarjeta-planta">

                    <div class="planta-imagen">

                        <img
                            src="{{ asset('images/im6.jpg') }}"
                            alt="Árboles altos en las áreas verdes del plantel"
                            loading="lazy"
                        >

                        <span class="planta-numero">ESPECIE 01</span>

                    </div>

                    <div class="planta-contenido">

                        <h3>Ramón</h3>

                        <div class="cientifico">
                            Brosimum alicastrum
                        </div>

                        <p>
                            Es un árbol tropical nativo de la región
                            mesoamericana. Puede alcanzar gran tamaño
                            y contribuir a la formación de sombra.
                            Necesita un espacio amplio para desarrollar
                            su copa y sus raíces.
                        </p>

                        <div class="etiquetas-planta">
                            <span class="etiqueta-planta">Árbol tropical</span>
                            <span class="etiqueta-planta">Sombra</span>
                            <span class="etiqueta-planta">Fauna</span>
                        </div>

                    </div>

                </article>

                <!-- CHAKÁ -->

                <article class="tarjeta-planta">

                    <div class="planta-imagen">

                        <img
                            src="{{ asset('images/im7.jpg') }}"
                            alt="Vegetación de las áreas ajardinadas de la escuela"
                            loading="lazy"
                        >

                        <span class="planta-numero">ESPECIE 02</span>

                    </div>

                    <div class="planta-contenido">

                        <h3>Chaká</h3>

                        <div class="cientifico">
                            Bursera simaruba
                        </div>

                        <p>
                            Es un árbol conocido por su corteza rojiza
                            y su presencia en distintas zonas tropicales
                            de México. Puede investigarse como parte
                            de una propuesta de vegetación regional.
                        </p>

                        <div class="etiquetas-planta">
                            <span class="etiqueta-planta">Flora regional</span>
                            <span class="etiqueta-planta">Restauración</span>
                        </div>

                    </div>

                </article>

                <!-- MACULÍS -->

                <article class="tarjeta-planta">

                    <div class="planta-imagen">

                        <img
                            src="{{ asset('images/im8.jpg') }}"
                            alt="Zona verde del plantel con árboles y jardines"
                            loading="lazy"
                        >

                        <span class="planta-numero">ESPECIE 03</span>

                    </div>

                    <div class="planta-contenido">

                        <h3>Maculís</h3>

                        <div class="cientifico">
                            Tabebuia rosea
                        </div>

                        <p>
                            Es un árbol apreciado por sus flores rosadas.
                            Puede aportar valor ornamental a los espacios
                            escolares, siempre que se elija una ubicación
                            con espacio suficiente para su crecimiento.
                        </p>

                        <div class="etiquetas-planta">
                            <span class="etiqueta-planta">Floración</span>
                            <span class="etiqueta-planta">Jardines</span>
                        </div>

                    </div>

                </article>

            
                <!-- CIRICOTE -->

                <article class="tarjeta-planta">

                    <div class="planta-imagen">

                        <img
                            src="{{ asset('images/im9.jpg') }}"
                            alt="Palmeras y vegetación en el plantel"
                            loading="lazy"
                        >

                        <span class="planta-numero">ESPECIE 04</span>

                    </div>

                    <div class="planta-contenido">

                        <h3>Ciricote</h3>

                        <div class="cientifico">
                            Cordia dodecandra
                        </div>

                        <p>
                            Es un árbol nativo de la península de Yucatán.
                            Puede investigarse como una opción para
                            proyectos de vegetación regional, según
                            las condiciones del terreno y el mantenimiento.
                        </p>

                        <div class="etiquetas-planta">
                            <span class="etiqueta-planta">Árbol regional</span>
                            <span class="etiqueta-planta">Biodiversidad</span>
                        </div>

                    </div>

                </article>

                        <div class="etiquetas-planta">
                            <span class="etiqueta-planta">Flora nativa</span>
                            <span class="etiqueta-planta">Vegetación regional</span>
                        </div>

                    </div>

                </article>

            </div>

            <div class="nota-especies">
                <strong>Nota sobre las fotografías y las especies:</strong>
                las imágenes de las tarjetas muestran espacios verdes
                en como podrian quedar y son ilustrativas; no identifican
                científicamente los árboles mencionados. Antes de sembrar,
                consulten a un vivero de plantas nativas o a un especialista
                para verificar las especies apropiadas para el terreno.
            </div>

        </section>

        <!-- MENSAJE CON FONDO FOTOGRÁFICO -->

        <section class="franja-fotografica">

            <div class="franja-fotografica-contenido revelar">

                <div class="sobrelinea">
                    Un compromiso que continúa
                </div>

                <h2>
                    La reforestación no termina cuando se siembra el árbol.
                </h2>

                <p>
                    El verdadero trabajo consiste en ayudar a que las
                    plantas se establezcan y crezcan. Para conseguirlo,
                    es necesario organizar el riego, observar su estado,
                    protegerlas de daños y registrar sus avances.
                </p>

            </div>

        </section>

        <!-- BENEFICIOS -->

        <section class="seccion beneficios" id="beneficios">

            <div class="encabezado-seccion">

                <div>
                    <div class="etiqueta">El valor de las áreas verdes</div>

                    <h2 class="titulo-seccion">
                        ¿Por qué debemos cuidarlas?
                    </h2>
                </div>

                <p class="texto-intro">
                    Una reforestación acompañada de cuidados puede
                    favorecer el ambiente escolar y convertirse en
                    una oportunidad de aprendizaje para los estudiantes.
                </p>

            </div>

            <div class="rejilla-beneficios">

                <article class="beneficio">

                    <div class="beneficio-numero">01</div>

                    <h3>Más sombra</h3>

                    <p>
                        Los árboles apropiados pueden proporcionar
                        sombra conforme crecen y ayudar a mejorar
                        el confort de las áreas exteriores.
                    </p>

                </article>

                <article class="beneficio">

                    <div class="beneficio-numero">02</div>

                    <h3>Suelo protegido</h3>

                    <p>
                        La vegetación y sus raíces pueden contribuir
                        a mantener el suelo y disminuir la erosión
                        según las condiciones del terreno.
                    </p>

                </article>

                <article class="beneficio">

                    <div class="beneficio-numero">03</div>

                    <h3>Biodiversidad</h3>

                    <p>
                        Las especies adecuadas pueden ofrecer recursos
                        y refugio a distintos organismos de la región.
                    </p>

                </article>

                <article class="beneficio">

                    <div class="beneficio-numero">04</div>

                    <h3>Aprendizaje práctico</h3>

                    <p>
                        Los estudiantes pueden investigar especies,
                        registrar el crecimiento y comprender mejor
                        el cuidado del ambiente.
                    </p>

                </article>

                <article class="beneficio">

                    <div class="beneficio-numero">05</div>

                    <h3>Espacios agradables</h3>

                    <p>
                        Los jardines y árboles bien ubicados pueden
                        mejorar la apariencia del plantel y crear
                        espacios exteriores más agradables.
                    </p>

                </article>

                <article class="beneficio">

                    <div class="beneficio-numero">06</div>

                    <h3>Trabajo en equipo</h3>

                    <p>
                        La organización de jornadas ambientales
                        fomenta la participación y la responsabilidad
                        compartida dentro de la comunidad escolar.
                    </p>

                </article>

            </div>

        </section>

        <!-- PLAN DE CUIDADOS -->

        <section class="seccion plan" id="cuidados">

            <div class="etiqueta">
                Plan de seguimiento escolar
            </div>

            <h2 class="titulo-seccion">
                Cuatro pasos para cuidar lo que sembramos.
            </h2>

            <p class="texto-intro">
                Después de la reforestación, el plantel puede organizar
                actividades periódicas para revisar las plantas y
                detectar a tiempo las necesidades de mantenimiento.
            </p>

            <div class="pasos">

                <article class="paso">

                    <div class="paso-numero">01</div>

                    <h3>Revisar el terreno</h3>

                    <p>
                        Identificar la humedad, el drenaje, la exposición
                        al sol y el espacio disponible. Evitar sembrar
                        árboles grandes cerca de construcciones,
                        cables o tuberías.
                    </p>

                </article>

                <article class="paso">

                    <div class="paso-numero">02</div>

                    <h3>Organizar el riego</h3>

                    <p>
                        Regar de acuerdo con las necesidades de cada
                        especie, el clima y la humedad del suelo.
                        Evitar tanto la falta de agua como el
                        encharcamiento.
                    </p>

                </article>

                <article class="paso">

                    <div class="paso-numero">03</div>

                    <h3>Proteger las plantas</h3>

                    <p>
                        Evitar que sean pisadas o dañadas. Mantener
                        limpias las zonas de plantación y utilizar
                        protecciones apropiadas cuando sean necesarias.
                    </p>

                </article>

                <article class="paso">

                    <div class="paso-numero">04</div>

                    <h3>Registrar los avances</h3>

                    <p>
                        Anotar la fecha de siembra, el estado de
                        las plantas, los riegos y las observaciones
                        para conocer sus avances y necesidades.
                    </p>

                </article>

            </div>

            <div class="compromiso">

                <h3>Una responsabilidad compartida.</h3>

                <p>
                    Se propone formar equipos de estudiantes para
                    revisar las áreas reforestadas, informar sobre
                    plantas que necesiten atención y llevar un registro
                    de su desarrollo. Las actividades deberán realizarse
                    con autorización de la escuela y siguiendo las
                    indicaciones de las personas responsables.
                </p>

            </div>

        </section>

        <!-- GALERÍA DE LA ESCUELA -->

        <section class="seccion galeria" id="galeria">

            <div class="etiqueta">Nuestro entorno</div>

            <h2 class="titulo-seccion">
                La naturaleza también forma parte de nuestra escuela.
            </h2>

            <p class="texto-intro">
                Estas fotografías muestran áreas verdes del plantel
                que forman parte del entorno que queremos conservar
                y mejorar mediante el cuidado responsable de las plantas.
            </p>

            <div class="galeria-grid">

                <div class="galeria-principal">

                    <img
                        src="{{ asset('images/im11.jpeg') }}"
                        alt="Arbol y pasto plano"
                        loading="lazy"
                    >

                    <div class="galeria-rotulo">
                        Árboles y jardines del plantel
                    </div>

                </div>

                <div class="galeria-secundaria">

                    <img
                        src="{{ asset('images/im10.jpeg') }}"
                        alt="Árboles altos que forman parte del entorno escolar"
                        loading="lazy"
                    >

                    <div class="galeria-rotulo">
                        Cuidar la vegetación existente
                    </div>

                </div>

            </div>

        </section>

        <!-- PARTICIPACIÓN -->

        <section class="seccion participacion" id="participacion">

            <div class="etiqueta">Comunidad CBTA 35</div>

            <h2 class="titulo-seccion">
                ¿Cómo podemos participar?
            </h2>

            <p class="texto-intro">
                Cada integrante de la comunidad escolar puede colaborar
                en el cuidado de las áreas verdes mediante acciones
                sencillas, organizadas y constantes.
            </p>

            <div class="lista-participacion">

                <article class="participacion-item">

                    <h3>Organizar jornadas ambientales</h3>

                    <p>
                        Participar en actividades de limpieza,
                        mantenimiento y plantación con autorización
                        y supervisión de la escuela.
                    </p>

                </article>

                <article class="participacion-item">

                    <h3>Investigar plantas regionales</h3>

                    <p>
                        Consultar viveros y especialistas para elegir
                        especies apropiadas para las condiciones
                        del terreno y el clima local.
                    </p>

                </article>

                <article class="participacion-item">

                    <h3>Cuidar el agua</h3>

                    <p>
                        Organizar el riego de acuerdo con las
                        necesidades de las plantas y evitar
                        desperdiciar este recurso.
                    </p>

                </article>

                <article class="participacion-item">

                    <h3>Registrar el crecimiento</h3>

                    <p>
                        Llevar un registro de las plantas sembradas,
                        observar su estado y comunicar cuando
                        necesiten mantenimiento.
                    </p>

                </article>

            </div>

        </section>

        <!-- CIERRE -->

        <section class="cierre">

            <div class="etiqueta">
                CBTA 35 Leona Vicario · Proyecto ambiental
            </div>

            <h2>
                Sembrar es una acción. Cuidar es un compromiso.
            </h2>

            <p>
                Nuestra propuesta es continuar mejorando las áreas
                verdes de la escuela mediante la selección responsable
                de plantas, el mantenimiento y la participación
                de la comunidad. Cada planta que cuidamos representa
                una oportunidad para aprender y proteger nuestro entorno.
            </p>

            <a href="{{ url('/') }}" class="boton">
                Regresar a la página principal
            </a>

        </section>

    </main>

    <!-- PIE DE PÁGINA -->

    <footer>

        <div class="pie-marca">
            CBTA 35 Leona Vicario
            <small>Proyecto de reforestación escolar</small>
        </div>

        <div>
            Cuidado ambiental · Biodiversidad · Comunidad
        </div>

        <div>
            Conservemos y cuidemos nuestras áreas verdes.
        </div>

    </footer>

    <!-- BOTÓN PARA REGRESAR ARRIBA -->

    <button
        type="button"
        class="volver-arriba"
        id="volverArriba"
        aria-label="Volver al inicio"
        title="Volver al inicio"
    >
        ↑
    </button>

    

    <!-- JAVASCRIPT -->

    <script>
        const botonArriba = document.getElementById('volverArriba');

        function actualizarBoton() {
            if (window.scrollY > 350) {
                botonArriba.classList.add('visible');
            } else {
                botonArriba.classList.remove('visible');
            }
        }

        window.addEventListener('scroll', actualizarBoton);

        botonArriba.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        actualizarBoton();
    </script>

</body>
</html>



<br>
<a href="{{route('inicio')}}">Contenido</a><br>