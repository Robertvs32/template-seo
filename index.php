<?php include('./componentes/header1/header1.php');?>
<?php include('./componentes/header2/header2.php');?>
<?php include('./componentes/hero/hero.php');?>
<?php include('./componentes/featureMax/featureMax.php');?>
<?php include('./componentes/titleSection/titleSection.php');?>
<?php include('./componentes/section/abrirSection.php');?>
<?php include('./componentes/section/fecharSection.php');?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inditial-scale=1.0">
    <title>Adriano - Pintor em Guarulhos e região</title> 
    <meta name="description" content="Pintor em Guarulhos com  mais de 20 anos de experiência, em pinturas, texturas projetadas, cimento queimado, mármore 3D, faça já um orçamento!">
    <link rel="icon" type="image/image/png" href="favicon.png"><link>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="./componentes/hero/hero.css">
    <link rel="stylesheet" href="./componentes/header1/header1.css">
    <link rel="stylesheet" href="./componentes/titleSection/titleSection.css">
    <link rel="stylesheet" href="./componentes/section/section.css">
    <link rel="stylesheet" href="./componentes/featureMax/featureMax.css">
    <link rel="stylesheet" href="./componentes/header2/header2.css">
    <script src="./componentes/header2/header2.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php echo header2([
        'logo' => './assets/logo2.png',
        'navLinks' => [
            ['url' => '#sobre', 'nome' => 'Sobre nos'],
            ['url' => './#servico', 'nome' => 'Serviços'],
            ['url' => '#portfolio', 'nome' => 'Portfólio'],
            ['url' => './#contato', 'nome' => 'Contatos'],
        ]
    ])?>

    <?php echo hero([
        'imgFundoHero' => './assets/banner.png', 
        'tituloHero' => 'Irineu em Guarulhos',
        'textoHero' => 'awdawdawdawdawd dawdawda wdawda wdawda wdawd awdawdawdawdawd dawdawda wdawda wdawda wdawd',
        'linkBtnHero' => '',
        'txtBtnHero' => 'Saiba mais',
        'btn' => true,
        'justify-content' => ''
    ])?>

    <?php echo abrirSection([
        'id' => 'awdawda',
        'cor' => 'white'
    ])?>
        <?php echo titleSection([
            'title' => 'Sobre nós',
            'desc' => 'awdadwadwdawd',
            'title-color' => '',
            'subtitle-color' => ''
        ])?>

        <?php echo featureMax([
            'img' => './assets/pintura8.png',
            'alt' => '',
            'text' => 'O SmartMip surgiu como uma oportunidade de tal tal e tarara sdw dawda',
            'subtitle' => 'Smart MIP',
            'stats' => [
                ['label' => 'Clientes atendidos', 'valor' => '+1000'],
                ['label' => 'Clientes atendidos', 'valor' => '+1000'],
                ['label' => 'Clientes atendidos', 'valor' => '+1000']
            ]
        ])?>
    <?php echo fecharSection()?>

    



</html>