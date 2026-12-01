<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GuilhermeBrandaoCars | Só Carro Velho</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            font-family: Arial, Helvetica, sans-serif;

            background:
                linear-gradient(
                    rgba(20, 17, 14, .92),
                    rgba(20, 17, 14, .96)
                ),
                repeating-linear-gradient(
                    0deg,
                    #29231e 0px,
                    #29231e 2px,
                    #211d19 2px,
                    #211d19 5px
                );

            color: #eee;
        }

        .navbar-custom {
            background: #111;
            border-bottom: 5px solid #a84b19;

            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            color: #ff7027;
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .logo span {
            color: #ddd;
        }

        .navbar-custom .nav-link {
            color: #ddd;
            font-weight: bold;
            margin-left: 25px;
        }

        .navbar-custom .nav-link:hover {
            color: #ff7027;
        }

        .hero {
            min-height: 75vh;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;

            padding: 60px 20px;

            background:
                linear-gradient(
                    rgba(0, 0, 0, .55),
                    rgba(0, 0, 0, .85)
                ),
                url("https://commons.wikimedia.org/wiki/Special:Redirect/file/Fiat%20Uno%2045.jpg")
                center / cover;
        }

        .hero-content {
            max-width: 850px;
        }

        .badge-custom {
            display: inline-block;

            background: #a84b19;
            color: white;

            padding: 8px 18px;

            font-weight: bold;

            transform: rotate(-2deg);

            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: clamp(45px, 8vw, 90px);

            text-transform: uppercase;

            line-height: .9;

            text-shadow: 5px 5px 0 #000;
        }

        .hero h1 span {
            color: #ff7027;
        }

        .hero p {
            margin: 25px auto;

            max-width: 650px;

            font-size: 20px;

            color: #ccc;
        }

        .btn-custom {
            display: inline-block;

            background: #ff7027;
            color: #111;

            padding: 15px 30px;

            text-decoration: none;

            font-weight: 900;

            border: 3px solid #111;

            box-shadow: 5px 5px 0 #000;

            transition: .2s;
        }

        .btn-custom:hover {
            background: #ff7027;
            color: #111;

            transform: translate(3px, 3px);

            box-shadow: 2px 2px 0 #000;
        }

        .section-title {
            text-align: center;
        }

        .section-title h2 {
            font-size: 42px;

            text-transform: uppercase;

            color: #ff7027;
        }

        .section-title p {
            color: #aaa;
        }

        .car-card {
            background: #24201c;

            border: 2px solid #51483f;

            border-radius: 0;

            overflow: hidden;

            box-shadow: 8px 8px 0 #0c0c0c;

            transition: .25s;

            height: 100%;
        }

        .car-card:hover {
            transform: translateY(-7px) rotate(-1deg);

            border-color: #ff7027;
        }

        .car-card img {
            width: 100%;
            height: 230px;

            object-fit: cover;

            display: block;

            filter: saturate(.8);
        }

        .car-card .card-body {
            padding: 22px;
        }

        .car-card h3 {
            font-size: 25px;
        }

        .car-card p {
            color: #aaa;

            line-height: 1.5;
        }

        .price {
            color: #ff7027 !important;

            font-size: 25px;

            font-weight: bold;
        }

        .tag {
            display: inline-block;

            background: #111;

            color: #ff7027;

            padding: 5px 10px;

            font-size: 12px;

            font-weight: bold;
        }

        .about {
            background: #151310;

            border-top: 2px solid #39312a;

            border-bottom: 2px solid #39312a;
        }

        .about-content {
            max-width: 900px;
        }

        .about-content p {
            font-size: 20px;

            line-height: 1.8;

            color: #bbb;
        }

        .warning {
            background: #33251c;

            border: 2px dashed #ff7027;

            color: #ffb28a;

            font-weight: bold;
        }

        .contact-box {
            max-width: 650px;

            background: #24201c;

            border: 2px solid #51483f;

            box-shadow: 8px 8px 0 #000;
        }

        .contact-box h3 {
            font-size: 30px;
        }

        footer {
            background: #090909;

            color: #777;

            border-top: 4px solid #a84b19;
        }

        footer strong {
            color: #ff7027;
        }

        @media (max-width: 991px) {

            .navbar-custom .nav-link {
                margin-left: 0;
            }

        }

        @media (max-width: 576px) {

            .hero {
                min-height: 65vh;
            }

            .hero h1 {
                font-size: 50px;
            }

        }
    </style>
</head>


<body>

<header class="navbar navbar-expand-lg navbar-custom">

    <div class="container">

        <a
            href="<?= base_url('/') ?>"
            class="navbar-brand logo"
        >
            Guilherme<span>Brandao</span>Cars
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal"
            aria-expanded="false"
            aria-label="Abrir menu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <nav
            id="menuPrincipal"
            class="collapse navbar-collapse justify-content-end"
        >

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="<?= base_url('/') ?>"
                    >
                        Início
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="<?= base_url('sobre') ?>"
                    >
                        Sobre
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="<?= base_url('contato') ?>"
                    >
                        Contato
                    </a>
                </li>

            </ul>

        </nav>

    </div>

</header>

<section class="hero">

    <div class="hero-content">

        <div class="badge-custom">
            🚧 ESTOQUE 100% ATUALIZADO 🚧
        </div>


        <h1>

            Só vendemos<br>

            <span>
                carro velho.
            </span>

        </h1>


        <p>

            Bem-vindo à GuilhermeBrandaoCars:
            Quilometragem é alta, a pintura é opcional,
            e sempre há algum problema extra no carro.
            Carros de 3a mão em diante, não fazemos reembolso.

        </p>


        <a
            href="#estoque"
            class="btn-custom"
        >
            VER AS MARAVILHAS AUTOMOBILÍSTICAS
        </a>

    </div>

</section>

<section
    id="estoque"
    class="py-5"
>

    <div class="container py-4">

        <div class="section-title mb-5">

            <h2>
                Estoque da Semana
            </h2>

            <p class="mt-3">
                Não espere encontrar um carro com menos de 20 anos.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-12 col-md-6 col-lg-4">

                <article class="card car-card">

                    <img
                        src="https://commons.wikimedia.org/wiki/Special:Redirect/file/Fiat_Uno_45.jpg"
                        class="card-img-top"
                        alt="Fiat Uno antigo"
                    >


                    <div class="card-body">

                        <h3 class="card-title">
                            Fiat Uno 45
                        </h3>


                        <p class="card-text">

                            Relíquia italiana.
                            Econômico, quadrado e
                            provavelmente mais velho que o comprador.
                            *Motor não incluso.

                        </p>


                        <p class="price mt-3 mb-3">
                            R$ 8.900
                        </p>


                        <span class="tag">
                            ÚLTIMA CHANCE
                        </span>

                    </div>

                </article>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <article class="card car-card">

                    <img
                        src="https://commons.wikimedia.org/wiki/Special:Redirect/file/Fiat_Uno_MK2.jpg"
                        class="card-img-top"
                        alt="Fiat Uno segunda geração"
                    >


                    <div class="card-body">

                        <h3 class="card-title">
                            Fiat Uno MK2
                        </h3>


                        <p class="card-text">

                            Mais quadrado que o anterior,
                            e o motor liga somente com fé 🙏.
                            *Carro de enchente

                        </p>


                        <p class="price mt-3 mb-3">
                            R$ 11.500
                        </p>


                        <span class="tag">
                            MOTOR CONFIÁVEL
                        </span>

                    </div>

                </article>

            </div>

            <div class="col-12 col-md-6 col-lg-4">

                <article class="card car-card">

                    <img
                        src="https://commons.wikimedia.org/wiki/Special:Redirect/file/1990%20Fiat%20Uno%201.4%20Turbo%20ie.jpg"
                        class="card-img-top"
                        alt="Fiat Uno Turbo antigo"
                    >


                    <div class="card-body">

                        <h3 class="card-title">
                            Uno Turbo 1990
                        </h3>


                        <p class="card-text">

                            Turbo, antigo e barulhento.
                            Três características que deveriam
                            preocupar você.
                            *Carro de enchente

                        </p>


                        <p class="price mt-3 mb-3">
                            R$ 20.900
                        </p>


                        <span class="tag">
                            NÃO É PARA INICIANTES
                        </span>

                    </div>

                </article>

            </div>


        </div>

    </div>

</section>

<section
    class="about py-5"
    id="sobre"
>

    <div class="container py-4">

        <div class="about-content mx-auto text-center">


            <div class="section-title mb-5">

                <h2>
                    Quem somos?
                </h2>

            </div>


            <p>
                A <strong>GuilhermeBrandaoCars</strong>
                nasceu de uma paixão inexplicável por carros
                que deveriam estar descansando em um ferro-velho.
            </p>


            <p class="mt-4">

                Aqui você encontra Uno, Mille, carros quadrados,
                carros enferrujados e aquela máquina que o dono jurava
                que "só precisa fazer uma coisinha".

            </p>

            <div class="warning p-4 mt-4">

                ⚠️ ATENÇÃO:

                NÃO VENDEMOS CARROS NOVOS.

                SE O CARRO TEM CHEIRO DE CONCESSIONÁRIA,
                ELE NÃO ENTRA NO ESTOQUE.

            </div>

        </div>

    </div>

</section>

<section
    class="py-5"
    id="contato"
>

    <div class="container py-4">


        <div class="section-title mb-5">

            <h2>
                Quer comprar uma relíquia?
            </h2>

            <p class="mt-3">

                Entre em contato antes que
                a fiscalização bata na nossa porta.

            </p>

        </div>


        <div class="contact-box mx-auto p-4 p-md-5 text-center">

            <h3>
                Chame no zap! GuilhermeBrandaoCars
            </h3>


            <p class="mt-3">

                WhatsApp:
                <strong>
                    (27) 99875-6873
                </strong>

            </p>


            <p class="mt-4">

                📍 Localização:

                Av. Civit 144 -
                Parque Res. Laranjeiras.

            </p>


            <a
                class="btn-custom mt-3"
                href="https://wa.me/5527998756873"
            >
                CHAMAR NO WHATSAPP
            </a>

        </div>

    </div>

</section>

<footer class="text-center py-4">

    <p class="mb-0">

        © 2026

        <strong>
            GuilhermeBrandaoCars
        </strong>

        — Carros velhos desde sempre.

    </p>


    <p class="mt-2 mb-0">

        Fotos de referência:
        Wikimedia Commons.

    </p>

</footer>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
></script>


</body>
</html>
