<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sobre | GuilhermeBrandaoCars</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background:
                linear-gradient(rgba(20, 17, 14, .92), rgba(20, 17, 14, .96)),
                repeating-linear-gradient(
                    0deg,
                    #29231e 0px,
                    #29231e 2px,
                    #211d19 2px,
                    #211d19 5px
                );
            color: #eee;
            min-height: 100vh;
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
            padding: 90px 20px 70px;
            text-align: center;
            background:
                linear-gradient(rgba(0, 0, 0, .65), rgba(0, 0, 0, .9)),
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
            font-size: clamp(45px, 8vw, 80px);
            text-transform: uppercase;
            line-height: .9;
            text-shadow: 5px 5px 0 #000;
        }

        .hero h1 span {
            color: #ff7027;
        }

        .hero p {
            max-width: 700px;
            margin: 25px auto 0;
            font-size: 20px;
            color: #ccc;
            line-height: 1.6;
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

        .content {
            max-width: 900px;
        }

        .box {
            background: #24201c;
            border: 2px solid #51483f;
            padding: 35px;
            margin-bottom: 30px;
            box-shadow: 8px 8px 0 #000;
        }

        .box h3 {
            color: #ff7027;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .box p {
            color: #bbb;
            line-height: 1.8;
            font-size: 18px;
        }

        .warning {
            background: #33251c;
            border: 2px dashed #ff7027;
            color: #ffb28a;
            font-weight: bold;
            line-height: 1.6;
            text-align: center;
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
                padding: 70px 20px 60px;
            }

            .hero h1 {
                font-size: 50px;
            }

            .box {
                padding: 25px;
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

    <div class="hero-content mx-auto">

        <div class="badge-custom">
            🚗 DESDE QUANDO CARRO VELHO EXISTE
        </div>

        <h1>
            Sobre<br>
            <span>Nós.</span>
        </h1>

        <p>
            Conheça a empresa responsável por tirar do aposento
            (e de enchentes) verdadeiras relíquias automotivas
            e coloca-las novamente nas ruas.
        </p>

    </div>

</section>


<section class="py-5">

    <div class="container py-4">

        <div class="content mx-auto">

            <div class="section-title mb-5">

                <h2>
                    Quem somos?
                </h2>

                <p class="mt-2">
                    Uma empresa movida a ferrugem, óleo e nostalgia.
                </p>

            </div>


            <div class="box">

                <h3>
                    🏁 Nossa história
                </h3>

                <p>
                    A <strong>GuilhermeBrandaoCars</strong> nasceu de uma
                    paixão inexplicável por carros de enchente, antigos,
                    quadrados, barulhentos e que fazem mais barulho
                    do que deveriam.
                </p>

                <p class="mt-4">
                    Enquanto outras lojas procuram veículos modernos,
                    nós seguimos no caminho certo e procuramos valorizar
                    o que já temos.
                </p>

                <p class="mt-4">
                    Nosso objetivo é simples:
                    encontrar latarias e tentar convencer alguém de que
                    elas são uma oportunidade única e endividá-lo com juros
                    exorbitantes e parcelas infindas.
                </p>

            </div>


            <div class="box">

                <h3>
                    🔧 O que vendemos?
                </h3>

                <p>
                    Vendemos carros antigos, peças de história e,
                    em alguns casos, verdadeiros desafios mecânicos.
                </p>

                <p class="mt-4">
                    Temos preferência por carros que possuem:
                </p>

                <p class="mt-4 mb-0">
                    🚗 Mais de 20 anos de idade<br>
                    🔩 Ferrugem estrategicamente posicionada<br>
                    🛞 Pneus lisos<br>
                    🔊 Barulhos que não sabemos explicar<br>
                    📜 Histórias que o antigo dono prefere esquecer
                </p>

            </div>


            <div class="warning p-4">

                ⚠️ IMPORTANTE:

                A GUILHERMEBRANDAO CARS NÃO SE RESPONSABILIZA
                POR BARULHOS ESTRANHOS, FUMAÇA, VAZAMENTOS OU PEÇAS
                QUE SOBREM APÓS A COMPRA.

            </div>


            <div class="text-center mt-5">

                <a
                    href="<?= base_url('contato') ?>"
                    class="btn-custom"
                >
                    QUERO FALAR COM A LOJA
                </a>

            </div>

        </div>

    </div>

</section>


<footer class="text-center py-4">

    <p class="mb-0">
        © 2026
        <strong>GuilhermeBrandaoCars</strong>
        — Carros velhos desde sempre.
    </p>

    <p class="mt-2 mb-0">
        Fotos de referência: Wikimedia Commons.
    </p>

</footer>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
></script>

</body>
</html>
