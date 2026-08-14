<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>StockFlow | Ferreterías</title>

<link href="<?php echo base_url('assets/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet">
<link href="<?php echo base_url('assets/css/sb-admin-2.min.css'); ?>" rel="stylesheet">

<style>

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR */
.navbar {
    transition: 0.3s;
}

.navbar.scrolled {
    background: white !important;
}

/* 🔥 BOTONES MODO CLARO */
.navbar.scrolled .btn-outline-light {
    color: black !important;
    border-color: black !important;
}

.navbar.scrolled .btn-outline-light:hover {
    background: black !important;
    color: white !important;
}

/* TEXTO NAVBAR */
.navbar.scrolled a,
.navbar.scrolled .navbar-brand {
    color: black !important;
}

/* HERO */
.hero {
    background: url('<?php echo base_url("assets/img/hero.jpg"); ?>') center/cover no-repeat;
    min-height: 100vh;
    position: relative;
    color: white;
    display: flex;
    align-items: center;
}

.hero::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.65);
}

.hero-content {
    position: relative;
    z-index: 2;
}

/* BOTONES */
.btn-pro {
    border-radius: 30px;
    padding: 12px 28px;
    font-weight: bold;
}

/* SECCIONES */
.section {
    padding: 80px 0;
}

/* CARDS */
.card-pro {
    border-radius: 15px;
    transition: 0.3s;
}

.card-pro:hover {
    transform: translateY(-8px);
}

/* WHATSAPP */
.whatsapp {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: #25D366;
    color: white;
    font-size: 25px;
    padding: 14px;
    border-radius: 50%;
    z-index: 999;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav id="navbar" class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="#">StockFlow</a>

        <div>
            <button onclick="irSeccion('beneficios')" class="btn btn-outline-light btn-sm mr-2">
                Beneficios
            </button>

            <button onclick="irSeccion('sobre')" class="btn btn-outline-light btn-sm mr-2">
                Sobre
            </button>

            <a href="<?php echo site_url('login'); ?>" class="btn btn-light btn-sm">
                Ingresar
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container hero-content text-center">

        <h1 class="display-3 font-weight-bold mb-3">
            Controla tu ferretería como una empresa grande
        </h1>

        <p class="lead mb-4">
            Ventas, inventario y reportes en un solo sistema rápido, moderno y fácil de usar.
        </p>

        <a href="<?php echo site_url('login'); ?>" class="btn btn-light btn-pro mr-2">
            🚀 Probar sistema
        </a>

        <button onclick="irSeccion('beneficios')" class="btn btn-outline-light btn-pro">
            Ver más
        </button>

    </div>
</section>

<!-- BENEFICIOS -->
<section id="beneficios" class="section bg-light text-center">
<div class="container">

<h2 class="mb-5 font-weight-bold">¿Por qué usar StockFlow?</h2>

<div class="row">

<div class="col-md-4">
<div class="card card-pro shadow p-4">
<i class="fas fa-bolt fa-2x text-primary mb-3"></i>
<h5>Rápido</h5>
<p>Vende en segundos con un sistema optimizado.</p>
</div>
</div>

<div class="col-md-4">
<div class="card card-pro shadow p-4">
<i class="fas fa-shield-alt fa-2x text-success mb-3"></i>
<h5>Seguro</h5>
<p>Tus datos protegidos y organizados.</p>
</div>
</div>

<div class="col-md-4">
<div class="card card-pro shadow p-4">
<i class="fas fa-chart-line fa-2x text-warning mb-3"></i>
<h5>Inteligente</h5>
<p>Controla tu negocio con reportes claros.</p>
</div>
</div>

</div>
</div>
</section>

<!-- SOBRE -->
<section id="sobre" class="section bg-light">
<div class="container text-center">

<h2 class="mb-4 font-weight-bold">Sobre nosotros</h2>

<p>
StockFlow es un sistema POS diseñado para ferreterías que buscan profesionalizar su negocio.
</p>

<h5 class="mt-4">📞 Contacto</h5>
<p>+57 300 659 5447</p>
<p>+57 311 718 7254</p>

</div>
</section>

<!-- CTA -->
<section class="section text-center">
<div class="container">

<h2 class="mb-3">Empieza hoy mismo</h2>

<a href="<?php echo site_url('login'); ?>" class="btn btn-primary btn-pro">
    Entrar al sistema
</a>

</div>
</section>

<!-- WHATSAPP -->
<a href="https://wa.me/573117187254" class="whatsapp">
<i class="fab fa-whatsapp"></i>
</a>

<!-- JS -->
<script src="<?php echo base_url('assets/vendor/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

<script>

// NAVBAR CAMBIO COLOR
window.addEventListener('scroll', function () {
    let navbar = document.getElementById('navbar');

    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// SCROLL SIN #
function irSeccion(id) {
    let seccion = document.getElementById(id);

    if (seccion) {
        seccion.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });
    }
}

</script>

</body>
</html>