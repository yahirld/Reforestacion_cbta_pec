<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#dcefe0">
<title>EcoSuelo Inteligente | Naturaleza</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap" rel="stylesheet">

<style>
:root {
    --verde: #315d3a;
    --verde-profundo: #203f29;
    --rosa: #f5c7d8;
    --agua: rgba(238,255,242,.105);
    --agua-clara: rgba(255,255,255,.19);
    --borde-agua: rgba(255,255,255,.67);
    --brillo: rgba(255,255,255,.88);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 25px;
}

body {
    min-height: 100vh;
    overflow-x: hidden;
    font-family: 'DM Sans', sans-serif;
    color: #294731;
    background: #d9eadb;
}

img {
    display: block;
    width: 100%;
}

a {
    color: inherit;
    text-decoration: none;
}

button, a {
    -webkit-tap-highlight-color: transparent;
}

/* FONDO NATURAL */

.fondo {
    position: fixed;
    z-index: -10;
    inset: -3%;
    background:
        linear-gradient(135deg,rgba(208,237,216,.10),rgba(248,210,225,.10)),
        url("{{ asset('images/im5.jpg') }}") center / cover no-repeat;
    animation: fondoVivo 24s ease-in-out infinite alternate;
    transform: translateZ(0);
}

.fondo::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(219,239,221,.12);
}

@keyframes fondoVivo {
    from { transform: scale(1); }
    to { transform: scale(1.08); }
}

/* REFLEJOS */

.luz {
    position: fixed;
    z-index: -5;
    pointer-events: none;
    border-radius: 50%;
    filter: blur(14px);
    animation: lucesAgua 15s ease-in-out infinite alternate;
}

.luz-rosa {
    width: 380px;
    height: 380px;
    right: -120px;
    top: 5%;
    background: radial-gradient(circle,rgba(255,196,220,.48),rgba(255,196,220,0) 70%);
}

.luz-verde {
    width: 440px;
    height: 440px;
    left: -140px;
    bottom: 5%;
    background: radial-gradient(circle,rgba(159,224,164,.45),rgba(159,224,164,0) 70%);
    animation-delay: -6s;
}

.luz-azul {
    width: 330px;
    height: 330px;
    top: 40%;
    left: 45%;
    background: radial-gradient(circle,rgba(202,236,255,.28),rgba(202,236,255,0) 70%);
    animation-delay: -3s;
}

@keyframes lucesAgua {
    from { transform: translate3d(-10px,0,0); }
    to { transform: translate3d(35px,-30px,0); }
}

/* CRISTAL */

.cristal {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background: linear-gradient(
        135deg,
        rgba(255,255,255,.25) 0%,
        rgba(242,255,246,.105) 24%,
        rgba(204,237,213,.07) 52%,
        rgba(255,224,235,.12) 100%
    );
    border: 1px solid rgba(255,255,255,.65);
    box-shadow:
        inset 0 1.5px 1px rgba(255,255,255,.80),
        inset 1px 0 1px rgba(255,255,255,.27),
        inset 0 -1px 1px rgba(255,255,255,.20),
        0 18px 48px rgba(31,65,39,.12);
    backdrop-filter: blur(22px) saturate(175%);
    -webkit-backdrop-filter: blur(22px) saturate(175%);
}

.cristal::before {
    content: "";
    position: absolute;
    z-index: -1;
    inset: 0;
    pointer-events: none;
    border-radius: inherit;
    background: linear-gradient(
        125deg,
        rgba(255,255,255,.42) 0%,
        rgba(255,255,255,.11) 13%,
        transparent 32%,
        transparent 68%,
        rgba(255,255,255,.13) 86%,
        rgba(255,255,255,.26) 100%
    );
    opacity: .83;
}

.cristal::after {
    content: "";
    position: absolute;
    inset: 1px;
    z-index: -1;
    pointer-events: none;
    border-radius: inherit;
    border-top: 1px solid rgba(255,255,255,.44);
    border-left: 1px solid rgba(255,255,255,.20);
    background: linear-gradient(180deg,rgba(255,255,255,.075),transparent 24%);
}

/* CONTENEDOR PRINCIPAL */

.pagina {
    width: min(1360px,calc(100% - 42px));
    margin: 22px auto;
    overflow: hidden;
    border-radius: 34px;
    background: rgba(235,249,237,.065);
    border: 1px solid rgba(255,255,255,.60);
    box-shadow:
        0 35px 100px rgba(23,52,29,.18),
        inset 0 1px 1px rgba(255,255,255,.78);
    backdrop-filter: blur(12px) saturate(145%);
    -webkit-backdrop-filter: blur(12px) saturate(145%);
}

/* NAVEGACIÓN */

.navegacion {
    position: relative;
    z-index: 10;
    min-height: 78px;
    padding: 15px 5%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    background: rgba(239,255,242,.115);
    border-bottom: 1px solid rgba(255,255,255,.48);
    backdrop-filter: blur(28px) saturate(180%);
    -webkit-backdrop-filter: blur(28px) saturate(180%);
}

.marca {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
    font-family: 'Playfair Display',serif;
    font-size: 22px;
    color: #294831;
}

/* LOGO PEQUEÑO: NO CAMBIA EL TAMAÑO DEL TEXTO */

.marca-logo {
    display: block;
    width: 24px;
    height: 24px;
    object-fit: contain;
    flex-shrink: 0;
}

.marca-nombre {
    display: inline-block;
    white-space: nowrap;
}

.menu {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: clamp(12px,2.5vw,29px);
}

.menu a {
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    transition: color .25s ease,transform .25s ease;
}

.menu a:hover {
    color: #a34e70;
    transform: translateY(-2px);
}

.menu .boton-menu {
    padding: 12px 21px;
    border-radius: 30px;
    color: white;
    background: linear-gradient(135deg,rgba(100,151,99,.80),rgba(35,76,43,.88));
    border: 1px solid rgba(255,255,255,.78);
    box-shadow:
        inset 0 1px 1px rgba(255,255,255,.68),
        0 7px 18px rgba(32,69,38,.17);
}

.menu .boton-menu:hover {
    color: white;
}

/* PORTADA: CONSERVA im15.png */

.portada {
    position: relative;
    min-height: 580px;
    padding: 70px 7%;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(
            90deg,
            rgba(219,242,224,.76) 0%,
            rgba(220,242,226,.48) 43%,
            rgba(220,242,226,.04) 100%
        ),
        url("{{ asset('images/im15.png') }}") center / cover no-repeat;
}

.portada::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
        radial-gradient(ellipse at 76% 18%,rgba(255,255,255,.38),transparent 38%),
        linear-gradient(0deg,rgba(221,241,222,.46),transparent 35%);
}

.portada-contenido {
    position: relative;
    z-index: 2;
    width: min(620px,100%);
    animation: entrada .9s ease both;
}

.etiqueta {
    display: inline-block;
    margin-bottom: 20px;
    color: #426b48;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.etiqueta::after {
    content: "";
    display: inline-block;
    width: 38px;
    height: 1px;
    margin: 0 0 3px 10px;
    background: #789a75;
}

h1, h2, h3 {
    font-family: 'Playfair Display',serif;
    font-weight: 500;
}

.portada h1 {
    font-size: clamp(48px,7vw,85px);
    line-height: .98;
    letter-spacing: -2px;
    color: #243d2a;
}

.portada h1 span {
    display: block;
    margin-top: 10px;
    color: #527d4d;
    font-style: italic;
}

.portada-descripcion {
    max-width: 430px;
    margin-top: 24px;
    color: #304b35;
    font-size: 13px;
    line-height: 1.95;
}

/* BOTONES */

.botones {
    margin-top: 28px;
}

.boton {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    max-width: 100%;
    min-height: 46px;
    padding: 13px 23px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
    transition: transform .3s ease,box-shadow .3s ease,background .3s ease;
}

.boton:hover {
    transform: translateY(-3px);
}

.boton-cristal {
    color: #294c32;
    background: linear-gradient(
        135deg,
        rgba(255,255,255,.45),
        rgba(233,255,239,.17) 35%,
        rgba(205,237,214,.10) 65%,
        rgba(255,221,235,.23)
    );
    border: 1px solid rgba(255,255,255,.84);
    box-shadow:
        inset 0 1.5px 1px rgba(255,255,255,.95),
        inset 0 -1px 1px rgba(255,255,255,.28),
        0 8px 23px rgba(39,72,43,.12);
    backdrop-filter: blur(25px) saturate(190%);
    -webkit-backdrop-filter: blur(25px) saturate(190%);
}

.boton-cristal:hover {
    background: rgba(255,255,255,.40);
    box-shadow: inset 0 1px 2px white,0 13px 30px rgba(39,72,43,.20);
}

/* TARJETA FLOTANTE */

.nota-flotante {
    position: absolute;
    z-index: 3;
    right: 6%;
    bottom: 35px;
    width: 235px;
    padding: 22px;
    border-radius: 26px;
    background: linear-gradient(
        135deg,
        rgba(255,255,255,.34),
        rgba(234,255,239,.12) 45%,
        rgba(248,205,224,.20)
    );
    border: 1px solid rgba(255,255,255,.79);
    box-shadow:
        inset 0 1px 1px rgba(255,255,255,.96),
        inset 0 -1px 1px rgba(255,255,255,.22),
        0 17px 42px rgba(35,66,39,.15);
    backdrop-filter: blur(30px) saturate(190%);
    -webkit-backdrop-filter: blur(30px) saturate(190%);
    animation: flotar 6s ease-in-out infinite;
}

.nota-flotante small {
    display: block;
    margin-bottom: 9px;
    color: #4a7550;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.nota-flotante strong {
    font-family: 'Playfair Display',serif;
    font-size: 21px;
    line-height: 1.3;
    font-weight: 500;
    color: #294831;
}

/* INFORMACIÓN */

.sobre {
    position: relative;
    padding: 65px 7%;
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    align-items: center;
    gap: 55px;
    background: linear-gradient(
        135deg,
        rgba(231,255,236,.14),
        rgba(255,255,255,.075) 45%,
        rgba(248,215,228,.13)
    );
    border-top: 1px solid rgba(255,255,255,.54);
    border-bottom: 1px solid rgba(255,255,255,.40);
    backdrop-filter: blur(28px) saturate(180%);
    -webkit-backdrop-filter: blur(28px) saturate(180%);
}

.sobre-imagenes {
    position: relative;
    min-width: 0;
    min-height: 320px;
}

.imagen-grande {
    width: 88%;
    height: 290px;
    overflow: hidden;
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,.88);
    box-shadow: 0 18px 42px rgba(35,62,38,.17),inset 0 1px 1px rgba(255,255,255,.95);
}

.imagen-grande img,
.imagen-pequena img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .7s ease;
}

.imagen-grande:hover img,
.imagen-pequena:hover img {
    transform: scale(1.06);
}

.imagen-pequena {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 44%;
    height: 145px;
    padding: 6px;
    overflow: hidden;
    border-radius: 24px;
    background: rgba(239,255,243,.22);
    border: 1px solid rgba(255,255,255,.90);
    box-shadow: inset 0 1px 1px rgba(255,255,255,.95),0 15px 35px rgba(35,62,38,.19);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
}

.imagen-pequena img {
    border-radius: 18px;
}

.sobre-texto {
    min-width: 0;
}

.sobre-texto h2 {
    margin-bottom: 20px;
    font-size: clamp(34px,4vw,48px);
    line-height: 1.08;
    color: #294730;
}

.sobre-texto p {
    margin-bottom: 15px;
    color: #36573d;
    font-size: 12px;
    line-height: 2;
}

.enlace-texto {
    display: inline-block;
    margin-top: 7px;
    padding-bottom: 6px;
    border-bottom: 1px solid rgba(62,105,65,.65);
    font-size: 12px;
    font-weight: 700;
    color: #355d3a;
}

.enlace-texto:hover {
    color: #a64d70;
}

/* GALERÍA */

.destacados {
    padding: 48px 6% 58px;
    background: linear-gradient(
        140deg,
        rgba(229,255,234,.14),
        rgba(255,255,255,.08),
        rgba(248,215,228,.14)
    );
    border-bottom: 1px solid rgba(255,255,255,.40);
    backdrop-filter: blur(25px) saturate(175%);
    -webkit-backdrop-filter: blur(25px) saturate(175%);
}

.titulo-seccion {
    margin-bottom: 31px;
    text-align: center;
}

.titulo-seccion span {
    display: block;
    margin-bottom: 11px;
    color: #527856;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.titulo-seccion h2 {
    color: #294630;
    font-size: clamp(30px,4vw,42px);
}

.galeria {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 17px;
}

.galeria-tarjeta {
    position: relative;
    height: 185px;
    min-width: 0;
    overflow: hidden;
    border-radius: 22px;
    border: 1px solid rgba(255,255,255,.88);
    box-shadow: inset 0 1px 1px rgba(255,255,255,.95),0 10px 26px rgba(36,64,39,.13);
    transition: transform .35s ease,box-shadow .35s ease;
}

.galeria-tarjeta img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .65s ease;
}

.galeria-tarjeta:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 38px rgba(36,64,39,.22);
}

.galeria-tarjeta:hover img {
    transform: scale(1.08);
}

/* PANEL PANORÁMICO */

.banda {
    position: relative;
    min-height: 270px;
    padding: 45px 7%;
    display: flex;
    align-items: center;
    background:
        linear-gradient(90deg,rgba(213,241,219,.60),rgba(221,246,226,.25),rgba(248,215,229,.14)),
        url("{{ asset('images/im11.jpeg') }}") center / cover no-repeat;
    border-top: 1px solid rgba(255,255,255,.60);
}

.banda-contenido {
    width: min(600px,100%);
    padding: 26px 30px;
    border-radius: 27px;
    background: linear-gradient(135deg,rgba(255,255,255,.30),rgba(235,255,240,.105),rgba(247,215,228,.17));
    border: 1px solid rgba(255,255,255,.80);
    box-shadow: inset 0 1px 1px rgba(255,255,255,.95),0 15px 40px rgba(35,65,40,.12);
    backdrop-filter: blur(30px) saturate(185%);
    -webkit-backdrop-filter: blur(30px) saturate(185%);
}

.banda h2 {
    color: #28472f;
    font-size: clamp(30px,4vw,43px);
    line-height: 1.08;
    font-style: italic;
}

.banda p {
    max-width: 440px;
    margin-top: 13px;
    color: #38543d;
    font-size: 12px;
    line-height: 1.9;
}

/* PIE DE PÁGINA */

.pie {
    padding: 34px 6%;
    display: grid;
    grid-template-columns: 1.2fr 1fr 1fr;
    gap: 30px;
    background: rgba(232,252,235,.13);
    border-top: 1px solid rgba(255,255,255,.58);
    backdrop-filter: blur(30px) saturate(175%);
    -webkit-backdrop-filter: blur(30px) saturate(175%);
}

.pie h3 {
    margin-bottom: 12px;
    color: #2c4c32;
    font-family: 'DM Sans',sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.pie p,
.pie a {
    color: #3e5c43;
    font-size: 11px;
    line-height: 2;
}

.pie a:hover {
    color: #a64d70;
}

.paleta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 15px;
}

.color {
    width: 30px;
    height: 30px;
    border: 1px solid rgba(255,255,255,.85);
    border-radius: 11px;
    box-shadow: inset 0 1px 1px rgba(255,255,255,.7);
}

.color-1 { background: #355b3c; }
.color-2 { background: #9fbd91; }
.color-3 { background: #dcebcf; }
.color-4 { background: #f2c5d5; }
.color-5 { background: #d8edf5; }

.creditos {
    padding: 18px 15px;
    text-align: center;
    font-size: 10px;
    line-height: 1.8;
    color: #49634b;
    background: rgba(231,251,234,.16);
    border-top: 1px solid rgba(255,255,255,.50);
}

/* BOTÓN VOLVER ARRIBA */

.volver-arriba {
    position: fixed;
    right: max(20px,env(safe-area-inset-right));
    bottom: max(20px,env(safe-area-inset-bottom));
    z-index: 100;
    width: 49px;
    height: 49px;
    display: grid;
    place-items: center;
    border-radius: 19px;
    border: 1px solid rgba(255,255,255,.86);
    color: white;
    font-size: 21px;
    cursor: pointer;
    background: linear-gradient(140deg,rgba(125,174,121,.72),rgba(42,82,48,.82));
    box-shadow: inset 0 1px 1px rgba(255,255,255,.85),0 10px 28px rgba(32,64,36,.20);
    backdrop-filter: blur(25px) saturate(180%);
    -webkit-backdrop-filter: blur(25px) saturate(180%);
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: .3s ease;
}

.volver-arriba.visible {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

/* ANIMACIONES */

.revelar {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity .75s ease,transform .75s ease;
}

.revelar.visible {
    opacity: 1;
    transform: translateY(0);
}

@keyframes entrada {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes flotar {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-9px); }
}

/* TABLET */

@media (max-width: 900px) {
    .pagina {
        width: calc(100% - 24px);
        margin: 12px auto;
        border-radius: 27px;
    }

    .navegacion {
        padding: 15px 4%;
        gap: 15px;
    }

    .marca {
        font-size: 15px;
    }

    .menu {
        gap: 14px;
    }

    .menu a {
        font-size: 11px;
    }

    .menu .boton-menu {
        padding: 11px 16px;
    }

    .portada {
        min-height: 520px;
        padding: 55px 6%;
        background-position: center;
    }

    .sobre {
        gap: 30px;
        padding: 48px 5%;
    }

    .imagen-grande {
        height: 245px;
    }

    .galeria {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .pie {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

/* CELULARES */

@media (max-width: 600px) {
    body {
        font-size: 14px;
    }

    .pagina {
        width: calc(100% - 12px);
        margin: 6px auto;
        border-radius: 22px;
    }

    .navegacion {
        min-height: auto;
        padding: 15px 12px;
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }

    .marca {
        justify-content: center;
        font-size: 21px;
    }

    .menu {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 9px;
        justify-content: stretch;
    }

    .menu a {
        min-width: 0;
        min-height: 39px;
        padding: 10px 7px;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        white-space: normal;
        font-size: 11px;
        border-radius: 22px;
    }

    .menu .boton-menu {
        padding: 10px 8px;
    }

    .portada {
        min-height: 570px;
        padding: 40px 7% 125px;
        align-items: flex-start;
        background-position: 57% center;
    }

    .portada::before {
        background: linear-gradient(
            90deg,
            rgba(217,240,223,.86),
            rgba(218,241,224,.67) 62%,
            rgba(218,241,224,.20)
        );
    }

    .portada-contenido {
        width: 100%;
    }

    .etiqueta {
        font-size: 9px;
        letter-spacing: 2px;
        line-height: 1.8;
    }

    .portada h1 {
        font-size: clamp(43px,12vw,62px);
        letter-spacing: -1.5px;
        overflow-wrap: break-word;
    }

    .portada-descripcion {
        max-width: 100%;
        font-size: 12px;
        line-height: 1.85;
    }

    .botones {
        margin-top: 23px;
    }

    .boton {
        min-height: 44px;
        padding: 12px 19px;
        font-size: 12px;
    }

    .nota-flotante {
        right: 13px;
        bottom: 13px;
        width: min(225px,calc(100% - 26px));
        padding: 15px 18px;
        border-radius: 22px;
    }

    .nota-flotante strong {
        font-size: 19px;
    }

    .sobre {
        grid-template-columns: minmax(0,1fr);
        gap: 30px;
        padding: 35px 6%;
    }

    .sobre-imagenes {
        min-height: 250px;
        width: 100%;
    }

    .imagen-grande {
        width: 91%;
        height: 230px;
        border-radius: 21px;
    }

    .imagen-pequena {
        width: 44%;
        height: 112px;
        border-radius: 19px;
    }

    .sobre-texto h2 {
        font-size: clamp(33px,9vw,42px);
        overflow-wrap: break-word;
    }

    .sobre-texto p {
        font-size: 12px;
        line-height: 1.9;
    }

    .destacados {
        padding: 36px 5% 40px;
    }

    .titulo-seccion {
        margin-bottom: 24px;
    }

    .titulo-seccion span {
        font-size: 8px;
        letter-spacing: 2px;
    }

    .titulo-seccion h2 {
        font-size: clamp(28px,8vw,36px);
    }

    .galeria {
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 10px;
    }

    .galeria-tarjeta {
        height: clamp(115px,35vw,165px);
        border-radius: 16px;
    }

    .banda {
        min-height: 290px;
        padding: 27px 5%;
        background-position: center;
    }

    .banda-contenido {
        padding: 22px 19px;
        border-radius: 23px;
    }

    .banda h2 {
        font-size: clamp(29px,8vw,37px);
    }

    .banda p {
        font-size: 12px;
        line-height: 1.85;
    }

    .pie {
        grid-template-columns: minmax(0,1fr);
        gap: 23px;
        padding: 30px 7%;
    }

    .pie h3 {
        font-size: 10px;
    }

    .pie p,
    .pie a {
        font-size: 12px;
    }

    .creditos {
        padding: 17px 12px;
        font-size: 10px;
    }

    .volver-arriba {
        width: 45px;
        height: 45px;
        right: max(14px,env(safe-area-inset-right));
        bottom: max(14px,env(safe-area-inset-bottom));
        border-radius: 17px;
    }
}

/* CELULARES MUY ESTRECHOS */

@media (max-width: 360px) {
    .pagina {
        width: calc(100% - 8px);
        margin: 4px auto;
        border-radius: 18px;
    }

    .portada {
        padding-left: 6%;
        padding-right: 6%;
    }

    .portada h1 {
        font-size: 41px;
    }

    .menu {
        gap: 6px;
    }

    .menu a {
        font-size: 10px;
    }

    .galeria {
        gap: 8px;
    }

    .galeria-tarjeta {
        height: 112px;
    }

    .sobre-imagenes {
        min-height: 220px;
    }

    .imagen-grande {
        height: 205px;
    }

    .imagen-pequena {
        height: 98px;
    }
}

/* ACCESIBILIDAD */

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}
</style>
</head>

<body>

<div class="fondo"></div>
<div class="luz luz-rosa"></div>
<div class="luz luz-verde"></div>
<div class="luz luz-azul"></div>

<div class="pagina">

    <nav class="navegacion">

        <a href="{{ route('welcome') }}" class="marca">
            <img
                src="{{ asset('images/im19.png') }}"
                alt="Logo de YILVERY"
                class="marca-logo"
            >
            <span class="marca-nombre">YILVERY</span>
        </a>

        <div class="menu">
            <a href="{{ route('welcome') }}">Contenido</a>
            <a href="{{ route('conocer') }}">El proyecto</a>
            <a href="#trabajos">Galería</a>
            <a href="{{ route('informacion') }}" class="boton-menu">Juegos ↗</a>
        </div>

    </nav>

    <!-- PORTADA: SE MANTIENE LA IMAGEN ORIGINAL -->

    <header class="portada">

        <div class="portada-contenido">
            <div class="etiqueta">Naturaleza y reforestación</div>

            <h1>
                Historias
                <span>de la naturaleza.</span>
            </h1>

            <p class="portada-descripcion">
                Descubre la belleza de las plantas, la riqueza de nuestros
                paisajes y la importancia de cuidar el suelo para construir
                un futuro más verde en nuestra comunidad.
            </p>

            <div class="botones">
                <a href="#trabajos" class="boton boton-cristal">
                    Explorar galería <span>→</span>
                </a>
            </div>
        </div>

        <div class="nota-flotante">
            <small>NUESTRO PROPÓSITO</small>
            <strong>Cuidar la tierra, sembrar vida.</strong>
        </div>

    </header>

    <!-- INFORMACIÓN DEL PROYECTO -->

    <section class="sobre revelar">

        <div class="sobre-imagenes">
            <div class="imagen-grande">
                <img
                    src="{{ asset('images/im5.jpg') }}"
                    alt="Vegetación del proyecto"
                    loading="lazy"
                >
            </div>

            <div class="imagen-pequena">
                <img
                    src="{{ asset('images/im15.png') }}"
                    alt="Imagen original de la portada"
                    loading="lazy"
                >
            </div>
        </div>

        <div class="sobre-texto">
            <div class="etiqueta">Sobre el proyecto</div>

            <h2>Volver a conectar con la naturaleza.</h2>

            <p>
                La reforestación ayuda a recuperar áreas verdes, proteger
                el suelo y favorecer la biodiversidad. Elegir plantas
                adecuadas para nuestro entorno contribuye al bienestar
                de nuestra comunidad.
            </p>

            <p>
                Este proyecto promueve el aprendizaje ambiental mediante
                información, fotografías y actividades educativas.
            </p>

            <a href="{{ route('conocer') }}" class="enlace-texto">
                Conocer más sobre el proyecto →
            </a>
        </div>

    </section>

    <!-- GALERÍA -->

    <section class="destacados revelar" id="trabajos">

        <div class="titulo-seccion">
            <span>Explora nuestro entorno</span>
            <h2>Un mundo lleno de vida</h2>
        </div>

        <div class="galeria">

            <div class="galeria-tarjeta">
                <img
                    src="{{ asset('images/im11.jpeg') }}"
                    alt="Paisaje natural"
                    loading="lazy"
                >
            </div>

            <div class="galeria-tarjeta">
                <img
                    src="{{ asset('images/im10.jpeg') }}"
                    alt="Plantas y naturaleza"
                    loading="lazy"
                >
            </div>

            <div class="galeria-tarjeta">
                <img
                    src="{{ asset('images/im5.jpg') }}"
                    alt="Vegetación del entorno"
                    loading="lazy"
                >
            </div>

            <div class="galeria-tarjeta">
                <img
                    src="{{ asset('images/im15.png') }}"
                    alt="Imagen original del proyecto"
                    loading="lazy"
                >
            </div>

        </div>

    </section>

    <!-- CIERRE VISUAL -->

    <section class="banda revelar">

        <div class="banda-contenido">
            <div class="etiqueta">Un futuro sostenible</div>

            <h2>Donde la naturaleza inspira cada acción.</h2>

            <p>
                Conocer, cuidar y plantar: pequeñas acciones que ayudan
                a construir un entorno más verde para las próximas
                generaciones.
            </p>
        </div>

    </section>

    <!-- PIE DE PÁGINA -->

    <footer class="pie">

        <div>
            <h3>EcoSuelo Inteligente</h3>

            <p>
                Proyecto de reforestación y educación ambiental
                del CBTA 35 Leona Vicario.
            </p>

            <div class="paleta">
                <span class="color color-1"></span>
                <span class="color color-2"></span>
                <span class="color color-3"></span>
                <span class="color color-4"></span>
                <span class="color color-5"></span>
            </div>
        </div>

        <div>
            <h3>Explorar</h3>
            <p><a href="{{ route('welcome') }}">Contenido</a></p>
            <p><a href="{{ route('conocer') }}">El proyecto</a></p>
            <p><a href="{{ route('informacion') }}">Juegos educativos</a></p>
        </div>

        <div>
            <h3>Nuestro objetivo</h3>
            <p>
                Promover el cuidado de las plantas, el suelo y los
                espacios verdes mediante el aprendizaje.
            </p>
        </div>

    </footer>

    <div class="creditos">
        EcoSuelo Inteligente · CBTA 35 Leona Vicario
        <br>
        Sembrar hoy para cuidar el mañana.
    </div>

</div>

<button
    type="button"
    class="volver-arriba"
    id="volverArriba"
    aria-label="Volver al inicio"
    title="Volver arriba"
>↑</button>

<script>
    // Animación de entrada de las secciones.
    const secciones = document.querySelectorAll('.revelar');

    if ('IntersectionObserver' in window) {
        const observador = new IntersectionObserver((entradas) => {
            entradas.forEach((entrada) => {
                if (entrada.isIntersecting) {
                    entrada.target.classList.add('visible');
                    observador.unobserve(entrada.target);
                }
            });
        }, { threshold: 0.10 });

        secciones.forEach((seccion) => observador.observe(seccion));
    } else {
        secciones.forEach((seccion) => seccion.classList.add('visible'));
    }

    // Botón de volver arriba.
    const botonArriba = document.getElementById('volverArriba');

    window.addEventListener('scroll', () => {
        botonArriba.classList.toggle('visible', window.scrollY > 300);
    }, { passive: true });

    botonArriba.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>

</body>
</html>