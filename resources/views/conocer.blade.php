 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conocer el proyecto | Reforestación CBTA 35</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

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
            font-family: 'Montserrat', sans-serif;
            background: #f5f6f0;
            color: #25352b;
            line-height: 1.8;
        }

        .portada {
            min-height: 540px;
            position: relative;
            display: flex;
            align-items: center;
             background:
        linear-gradient(
            90deg,
            rgba(8, 31, 20, 0.82),
            rgba(8, 31, 20, 0.35)
        ),
        url("{{ asset('images/im18.jpeg') }}")
        center center / cover no-repeat;

    color: white;
    padding: 75px 8%;
        }

        .navegacion {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid rgba(255,255,255,.2);
        }

        .logo {
            font-weight: 800;
            font-size: 19px;
            letter-spacing: 1px;
        }

        .logo span {
            color: #a9dc8b;
        }

        .enlace-inicio {
            color: white;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,.65);
            padding: 9px 18px;
            border-radius: 30px;
            font-size: 13px;
            transition: .3s;
        }

        .enlace-inicio:hover {
            background: white;
            color: #183d28;
        }

        .portada-contenido {
            max-width: 790px;
            animation: aparecer 1s ease;
        }

        .etiqueta {
            display: inline-block;
            color: #c5e8a8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        h1, h2 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            font-size: clamp(42px, 6vw, 76px);
            line-height: 1.12;
            margin-bottom: 25px;
        }

        .portada p {
            max-width: 650px;
            color: #e3e9e2;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .boton {
            display: inline-block;
            background: #b9df97;
            color: #183b27;
            padding: 13px 25px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: .3s;
        }

        .boton:hover {
            background: white;
            transform: translateY(-3px);
        }

        .seccion {
            padding: 85px 8%;
        }

        .contenedor {
            max-width: 1200px;
            margin: auto;
        }

        .sobre-proyecto {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 55px;
            align-items: center;
        }

        .sobre-proyecto img {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 5px;
            box-shadow: 18px 18px 0 #dce8d3;
        }

        .subtitulo {
            color: #668a4e;
            font-size: 12px;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 800;
            display: block;
            margin-bottom: 13px;
        }

        h2 {
            color: #21452f;
            font-size: clamp(31px, 4vw, 45px);
            line-height: 1.25;
            margin-bottom: 23px;
        }

        .texto p {
            color: #657067;
            margin-bottom: 17px;
            font-size: 14px;
        }

        .franja {
            background: #1d422c;
            color: white;
            padding: 65px 8%;
            text-align: center;
        }

        .franja h2 {
            color: white;
            margin-bottom: 15px;
        }

        .franja p {
            max-width: 760px;
            margin: auto;
            color: #d7e3d8;
            font-size: 14px;
        }

        .titulo-centro {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 45px;
        }

        .titulo-centro p {
            color: #68756a;
            font-size: 14px;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .tarjeta {
            background: white;
            padding: 32px 27px;
            border: 1px solid #e4e9df;
            border-radius: 6px;
            transition: .3s;
        }

        .tarjeta:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(32, 65, 43, .1);
        }

        .numero {
            color: #7b9c61;
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .tarjeta h3 {
            color: #23452f;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .tarjeta p {
            color: #6b766c;
            font-size: 13px;
        }

        .beneficios {
            background: #e9eee3;
        }

        .beneficios-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px 45px;
        }

        .beneficio {
            display: flex;
            gap: 17px;
            align-items: flex-start;
        }

        .marca {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border: 1px solid #789b64;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #456c38;
            font-weight: 800;
        }

        .beneficio h3 {
            font-size: 15px;
            color: #294a31;
            margin-bottom: 5px;
        }

        .beneficio p {
            font-size: 13px;
            color: #677269;
        }

        .cierre {
            min-height: 320px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 65px 8%;
            color: white;
            background:
                linear-gradient(
            90deg,
            rgba(8, 31, 20, 0.82),
            rgba(8, 31, 20, 0.35)
        ),
        url("{{ asset('images/im17.jpeg') }}")
        center center / cover no-repeat;

    color: white;
    padding: 75px 8%;
        }

        .cierre h2 {
            color: white;
        }

        .cierre p {
            max-width: 690px;
            color: #e1e9df;
            margin: 0 auto 25px;
            font-size: 14px;
        }

        footer {
            background: #12271a;
            color: #c9d5ca;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            font-size: 12px;
        }

        footer a {
            color: #c5e8a8;
            text-decoration: none;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 800px) {
            .sobre-proyecto {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .sobre-proyecto img {
                height: 310px;
            }

            .tarjetas {
                grid-template-columns: 1fr;
            }

            .beneficios-grid {
                grid-template-columns: 1fr;
            }

            .portada {
                min-height: 600px;
                padding-top: 120px;
            }

            .seccion {
                padding: 60px 7%;
            }

            footer {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <header class="portada">
        <nav class="navegacion">
            <div class="logo">CBTA <span>35</span></div>
            <a href="{{ url('/') }}" class="enlace-inicio">Volver al inicio</a>
        </nav>

        <div class="portada-contenido">
            <span class="etiqueta">Proyecto ambiental escolar</span>
            <h1>Conocer el proyecto de reforestación</h1>
            <p>
                Una iniciativa para recuperar y cuidar las áreas verdes de nuestra
                comunidad escolar, fomentar la conciencia ambiental y construir
                un entorno más saludable para las futuras generaciones.
            </p>
            <a href="#proyecto" class="boton">Descubrir el proyecto</a>
        </div>
    </header>

    <main>
        <section class="seccion" id="proyecto">
            <div class="contenedor sobre-proyecto">
                <div>
                    <img
                        src="{{ asset('images/escuela1.jpg') }}"
                        alt="Área de la escuela destinada al proyecto de reforestación"
                        onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1200&q=80';"
                    >
                </div>

                <div class="texto">
                    <span class="subtitulo">Nuestra iniciativa</span>
                    <h2>Un proyecto que comienza con una planta</h2>

                    <p>
                        El proyecto de reforestación del CBTA 35 Leona Vicario
                        busca promover el cuidado de la naturaleza mediante la
                        recuperación y conservación de los espacios verdes de
                        la comunidad escolar.
                    </p>

                    <p>
                        La reforestación consiste en establecer árboles y otras
                        plantas en zonas que necesitan recuperar su vegetación.
                        Para realizarla correctamente, es importante elegir
                        especies adecuadas al clima, al suelo y al espacio disponible.
                    </p>

                    <p>
                        Además de sembrar, el proyecto promueve la responsabilidad
                        de dar seguimiento a las plantas, regarlas cuando sea
                        necesario y protegerlas para favorecer su crecimiento.
                    </p>
                </div>
            </div>
        </section>

        <section class="franja">
            <div class="contenedor">
                <span class="etiqueta">Nuestra visión</span>
                <h2>Sembrar hoy para cuidar el mañana</h2>
                <p>
                    La transformación de nuestro entorno depende de la participación
                    de estudiantes y de toda la comunidad escolar. Cada acción de
                    cuidado puede contribuir a mantener espacios más verdes,
                    agradables y saludables.
                </p>
            </div>
        </section>

        <section class="seccion">
            <div class="contenedor">
                <div class="titulo-centro">
                    <span class="subtitulo">Plan de trabajo</span>
                    <h2>¿Qué busca lograr el proyecto?</h2>
                    <p>
                        Estas son las principales líneas de acción que orientan
                        una iniciativa escolar de reforestación.
                    </p>
                </div>

                <div class="tarjetas">
                    <article class="tarjeta">
                        <div class="numero">01</div>
                        <h3>Recuperar las áreas verdes</h3>
                        <p>
                            Identificar espacios adecuados para incorporar vegetación
                            y mejorar el entorno de la escuela.
                        </p>
                    </article>

                    <article class="tarjeta">
                        <div class="numero">02</div>
                        <h3>Promover la educación ambiental</h3>
                        <p>
                            Motivar a los estudiantes a conocer la importancia de
                            los árboles, las plantas y el equilibrio ecológico.
                        </p>
                    </article>

                    <article class="tarjeta">
                        <div class="numero">03</div>
                        <h3>Dar seguimiento a las plantas</h3>
                        <p>
                            Fomentar el riego responsable, la protección de las
                            plantas y la observación de su desarrollo.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="seccion beneficios">
            <div class="contenedor">
                <div class="titulo-centro">
                    <span class="subtitulo">Impacto ambiental</span>
                    <h2>¿Por qué es importante reforestar?</h2>
                    <p>
                        Cuando se seleccionan especies apropiadas y se cuidan
                        correctamente, los árboles y las plantas aportan beneficios
                        a los espacios naturales y escolares.
                    </p>
                </div>

                <div class="beneficios-grid">
                    <div class="beneficio">
                        <div class="marca">✓</div>
                        <div>
                            <h3>Mejora del entorno</h3>
                            <p>
                                La vegetación ayuda a crear espacios más agradables
                                y puede proporcionar sombra.
                            </p>
                        </div>
                    </div>

                    <div class="beneficio">
                        <div class="marca">✓</div>
                        <div>
                            <h3>Apoyo a la biodiversidad</h3>
                            <p>
                                Las especies adecuadas pueden ofrecer alimento
                                y refugio a diferentes organismos.
                            </p>
                        </div>
                    </div>

                    <div class="beneficio">
                        <div class="marca">✓</div>
                        <div>
                            <h3>Cuidado del suelo</h3>
                            <p>
                                Las raíces ayudan a mantener el suelo y, según
                                las condiciones, a reducir la erosión.
                            </p>
                        </div>
                    </div>

                    <div class="beneficio">
                        <div class="marca">✓</div>
                        <div>
                            <h3>Aprendizaje y responsabilidad</h3>
                            <p>
                                Participar en el cuidado de las plantas fortalece
                                los hábitos de protección ambiental.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="seccion">
            <div class="contenedor sobre-proyecto">
                <div class="texto">
                    <span class="subtitulo">Compromiso continuo</span>
                    <h2>La reforestación no termina al sembrar</h2>
                    <p>
                        Para que una planta pueda establecerse, necesita cuidados
                        posteriores. Es importante considerar el clima, la época
                        de siembra, las características del terreno y las
                        necesidades de cada especie.
                    </p>
                    <p>
                        También es fundamental observar el crecimiento, evitar
                        daños y organizar actividades de mantenimiento. El éxito
                        del proyecto depende de la continuidad y de la participación
                        responsable de quienes colaboran.
                    </p>
                </div>

                <div>
                    <img
                        src="{{ asset('images/im16.jpeg') }}"
                        alt="Espacio escolar relacionado con el cuidado de las plantas"
                        
                    >
                </div>
            </div>


        </section>

        <section class="cierre">
            <div class="contenedor">
                <span class="etiqueta">El cambio empieza aquí</span>
                <h2>Una comunidad que cuida su entorno</h2>
                <p>
                    La reforestación representa una oportunidad para aprender,
                    colaborar y asumir compromisos con la naturaleza. Cuidar
                    cada planta es contribuir al futuro de nuestra escuela
                    y del medio ambiente.
                </p>
                <a href="{{ url('/') }}" class="boton">Regresar a la página principal</a>
            </div>
        </section>
    </main>

    <footer>
        <p>CBTA 35 Leona Vicario · Proyecto de reforestación</p>
        <a href="{{ url('/') }}">Página principal</a>
    </footer>

</body>
</html>




