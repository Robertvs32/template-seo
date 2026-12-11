<?php include('./componentes/features/features.php');?>
<?php include('./componentes/section/abrirSection.php');?>
<?php include('./componentes/section/fecharSection.php');?>
<?php include('./componentes/headerNav/headerNav.php');?>
<?php include('./componentes/hero/hero.php')?>
<?php include('./componentes/featureMax/featureMax.php')?>
<?php include('./componentes/whatsapp/whatsapp.php')?>
<?php include('./componentes/ctaFull/ctaFull.php')?>
<?php include('./componentes/depoimentos/depoimentos.php')?>
<?php include('./componentes/faq/faq.php')?>
<?php include('./componentes/footer/footer.php')?>
<?php include('./componentes/gridFotos/gridFotos.php')?>
<?php include('./componentes/gridIconText/gridIconText.php')?>
<?php include('./componentes/sliderIconText/sliderIconText.php')?>
<?php include('./componentes/titleSection/titleSection.php')?>
<?php include('./componentes/infosLocal/infosLocal.php')?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adriano - Pintor em Guarulhos e região</title> 
    <meta name="description" content="Pintor em Guarulhos com  mais de 20 anos de experiência, em pinturas, texturas projetadas, cimento queimado, mármore 3D, faça já um orçamento!">
    <link rel="icon" type="image/image/png" href="favicon.png"><link>
    <script src="./componentes/headerNav/headerNav.js" defer></script>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="./componentes/features/features.css">
    <link rel="stylesheet" href="./componentes/section/abrirSection.css">
    <link rel="stylesheet" href="./componentes/section/fecharSection.css">
    <link rel="stylesheet" href="./componentes/gridIconText/gridIconText.css">
    <link rel="stylesheet" href="./componentes/gridFotos/gridFotos.css">
    <link rel="stylesheet" href="./componentes/headerNav/headerNav.css">
    <link rel="stylesheet" href="./componentes/hero/hero.css">
    <link rel="stylesheet" href="./componentes/featureMax/featureMax.css">
    <link rel="stylesheet" href="./componentes/footer/footer.css">
    <link rel="stylesheet" href="./componentes/section/section.css">
    <link rel="stylesheet" href="./componentes/whatsapp/whatsapp.css">
    <link rel="stylesheet" href="./componentes/ctaFull/ctaFull.css">
    <link rel="stylesheet" href="./componentes/sliderIconText/sliderIconText.css">
    <link rel="stylesheet" href="./componentes/faq/faq.css">
    <link rel="stylesheet" href="./componentes/titleSection/titleSection.css">
    <link rel="stylesheet" href="./componentes/depoimentos/depoimentos.css">
    <link rel="stylesheet" href="./componentes/infosLocal/infosLocal.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

    <?php echo headerNav([
        'logo' => './assets/logo.png',
        'altLogo' => 'Logo Adriano Pintor',
        'navLinks' => [
            ['url' => '#sobre', 'nome' => 'Sobre nos'],
            ['url' => './#servico', 'nome' => 'Serviços'],
            ['url' => '#portfolio', 'nome' => 'Portfólio'],
            ['url' => './#contato', 'nome' => 'Contatos']
        ]
    ])?>

    <?php echo hero([
        'imgFundoHero' => './assets/fundo.png', 
        'tituloHero' => 'Pintor em Guarulhos e região.',
        'textoHero' => 'Mais de 20 anos de experiência no ramo da pintura, trabalhamos com diversos tipos de serviço, tanto residenciais, quanto comerciais.',
        'linkBtnHero' => '',
        'txtBtnHero' => 'Faça um orçamento!',
        'btn' => true
    ])?>

    <!-- SOBRE -->
    <?php echo abrirSection([
        'id' => 'sobre',
        'cor' => 'white'
    ])?>
        <?php echo titleSection([
            'title' => 'Sobre nós',
            'title-color' => 'black'
        ] )?>

        <?php echo featureMax([
            'img' => './assets/adriano.png',
            'alt' => 'awda',
            'title' => 'Sobre nós',
            'text' => 'Com mais de duas décadas de trajetória no mercado de reforma e acabamento, construímos uma história pautada pela excelência, precisão técnica e compromisso absoluto com a satisfação de cada cliente. Nossa vasta experiência nos permite dominar desde a preparação rigorosa de superfícies na pintura residencial e comercial até a execução das mais modernas tendências da arquitetura decorativa. Ao longo dos anos, aperfeiçoamos a aplicação de revestimentos de alta sofisticação, como o cimento queimado, o refinado efeito mármore 3D, a textura projetada e o grafiato de alta durabilidade, mas também trabalhamos com pinturas mais simples, sempre mantendo o mesmo padrão de excelência e capricho.',
            'subtitle' => 'Adriano',
            'stats' => [
                ['label' => 'Projetos finalizados', 'valor' => '+1000'],
                ['label' => 'Satisfação', 'valor' => '100%']
            ]
        ])?>
    <?php echo fecharSection()?>


    <!-- SERVICOS -->
    <?php echo abrirSection([
        'id' => 'servico',
        'cor' => 'rgb(223, 216, 255)'
    ])?>
        <?php echo titleSection([
            'title' => 'Serviços',
            'title-color' => 'black'
        ] )?>

        <?php echo feature([
            'titulo' => 'Pintura tradicional',
            'subtitulo' => 'Rolo e pincél',
            'texto' => 'Realizamos serviços de pinturas de cor sólida, com rolo e pincel, já incluso o lixamento e a proteção do ambiente para evitar respingos em móveis, pisos e portas.',
            'imagem' => './assets/pintura.png',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

        <?php echo feature([
            'titulo' => 'Pintura mecanizada (Airless)',
            'subtitulo' => 'wdawdawda',
            'texto' => 'A pintura mecanizada é ideal para economia de tempo, pois a pintura é feita através de uma máquina elétrica de alta pressão, onde a tinta é rapidamente espalhada por toda a superfície da parede, sem perder a qualidade da pintura convencional no rolo.',
            'imagem' => './assets/airless.jpg',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

        <?php echo feature([
            'titulo' => 'Cimento queimado',
            'subtitulo' => 'wdawdawda',
            'texto' => 'O cimento queimado trás um acabamento rústico e moderno, ideal para dar constraste com as outras paredes do ambiente, é feito através da aplicação da massa efeito cimento queimado, que embora o nome, não leva nada de fogo.',
            'imagem' => './assets/cimento-queimado.jpg',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

        <?php echo feature([
            'titulo' => 'Mármore 3D',
            'subtitulo' => 'wdawdawda',
            'texto' => 'O efeito mármore 3D, traś um acabamento moderno e elegante, com um visual que se assemelha a pedra de mármore, é feito aplicando uma massa efeito mármore da mesma cor da base em toda a parede, em seguida é aplicada a mesma massa, pigmentada nas cores que o cliente escolher, para trazer o efeito de cores do mármore, após finalizar a aplicação, é feito o polimento da parede, dando um efeito que se assemelha a pedra de mármore.',
            'imagem' => './assets/marmore3d.webp',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

        <?php echo feature([
            'titulo' => 'Grafiato',
            'subtitulo' => 'wdawdawda',
            'texto' => 'Grafiato é uma massa especial composta por cal, cimento, água e algumas pedras, é aplicada uma camada de primer, para o fundo ficar da mesma cor, em seguida é aplicada a massa na parede, para criar o efeito, é usada uma desempenadeira com movimentos retos ou circulares, para que as pedras se movam pela massa, criando a textura de profundidade do grafiato.',
            'imagem' => './assets/grafiato.webp',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

        <?php echo feature([
            'titulo' => 'Textura projetada',
            'subtitulo' => 'wdawdawda',
            'texto' => 'A pintura projetada é um efeito rústico muito usado em fachadas e ambientes externos, onde é aplicada massa de textura projetada acrílica ou efeito granulado, através de uma pistola conectada a um compressor de ar de alta pressão, jogando a massa na superfícies gerando o efeito de textura com um relevo.    ',
            'imagem' => './assets/textura-projetada.jpeg',
            'txtBotao' => 'Saiba mais',
            'path' => '',
            'inverter' => true,
            'btn' => false,
            'tag' => 'h3'
        ])?>

    <?php echo fecharSection()?>

    <!-- TRABALHOS REALIZADOS -->
    <?php echo abrirSection([
        'id' => 'portfolio',
        'cor' => 'rgb(187, 199, 235);'
    ])?>
        <?php echo titleSection([
            'title' => 'Trabalhos realizados',
            'title-color' => 'black'
        ] )?>

        <?php echo gridFotos([
            ['url' => './assets/pintura1.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura2.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura3.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura4.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura5.png', 'alt' => 'awdawd'],
            ['url' => './assets/pintura6.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura7.jpeg', 'alt' => 'awdawd'],
            ['url' => './assets/pintura8.png', 'alt' => 'awdawd'],

        ])?>
    <?php echo fecharSection()?>

    <?php echo infosLocal([
        'title' => 'Informações e contatos',
        'endereco' => 'Rua Raimundo Almeida de Araujo, 57 - Vila Flórida, Guarulhos/SP',
        'telefones' => [
            ['nome' => 'Adriano', 'telefone' => '(11) 98774-2371']
        ],
        'horario' => 'Seg à Sab: 08h às 22h | Dom: Fechado',
        'descBtn' => 'Agendar avaliação',
        'googleMapsLink' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3660.275414378227!2d-46.5149665!3d-23.450528000000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce8ab569a38b47%3A0x6b6d82ff2c7d05ea!2sR.%20Raimundo%20Almeida%20de%20Ara%C3%BAjo%2C%2057%20-%20Jardim%20Santa%20Edwirges%2C%20Guarulhos%20-%20SP%2C%2007122-000!5e0!3m2!1spt-BR!2sbr!4v1794265119539!5m2!1spt-BR!2sbr',
        'whatsapp' => '5511987742371',
        'texto' => 'Olá, vim através do site e gostaria de mais informações.'
    ])?>

    <?php echo footer([
        'nomeEmpresa' => "Adriano - Pintor",
        'textFooter' => "Mais de 20 anos de experiência no ramo da pintura, residencial e comercial, sempre com capricho e cuidado, faça já um orçamento!",
        'telefones' => [
            'Adriano - (11) 98774-2371'
        ],
        'email' => 'adrianopintor590@gmail.com',
        'endereco' => 'Rua Raimundo Almeida de Araujo, 57 - Vila Flórida, Guarulhos/SP',
        'navLinks' => [
            ['url' => '#sobre', 'nome' => 'Sobre nos'],
            ['url' => '#servico', 'nome' => 'Serviços'],
            ['url' => '#portfolio', 'nome' => 'Portfólio'],
            ['url' => '#contato', 'nome' => 'Contatos']
        ]
    ])?>
</html>