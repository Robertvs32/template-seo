<?php include('./componentes/header1/header1.php');?>
<?php include('./componentes/header2/header2.php');?>
<?php include('./componentes/hero/hero.php');?>
<?php include('./componentes/featureMax/featureMax.php');?>
<?php include('./componentes/titleSection/titleSection.php');?>
<?php include('./componentes/depoimentos/depoimentos.php');?>
<?php include('./componentes/section/abrirSection.php');?>
<?php include('./componentes/section/fecharSection.php');?>
<?php include('./componentes/mapaInteiro/mapaInteiro.php');?>
<?php include('./componentes/ctaFull/ctaFull.php');?>
<?php include('./componentes/faq/faq.php');?>
<?php include('./componentes/features/features.php');?>
<?php include('./componentes/gridFotos/gridFotos.php');?>
<?php include('./componentes/sliderFotos/sliderFotos.php');?>
<?php include('./componentes/gridIconText/gridIconText.php');?>
<?php include('./componentes/whatsapp/whatsapp.php');?>
<?php include('./componentes/infosLocal/infosLocal.php');?>
<?php include('./componentes/footer/footer.php');?>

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
    <link rel="stylesheet" href="./componentes/ctaFull/ctaFull.css">
    <link rel="stylesheet" href="./componentes/sliderFotos/sliderFotos.css">
    <link rel="stylesheet" href="./componentes/infosLocal/infosLocal.css">
    <link rel="stylesheet" href="./componentes/header1/header1.css">
    <link rel="stylesheet" href="./componentes/titleSection/titleSection.css">
    <link rel="stylesheet" href="./componentes/gridFotos/gridFotos.css">
    <link rel="stylesheet" href="./componentes/faq/faq.css">
    <link rel="stylesheet" href="./componentes/depoimentos/depoimentos.css">
    <link rel="stylesheet" href="./componentes/gridIconText/gridIconText.css">
    <link rel="stylesheet" href="./componentes/section/section.css">
    <link rel="stylesheet" href="./componentes/featureMax/featureMax.css">
    <link rel="stylesheet" href="./componentes/features/features.css">
    <link rel="stylesheet" href="./componentes/header2/header2.css">
    <link rel="stylesheet" href="./componentes/footer/footer.css">
    <link rel="stylesheet" href="./componentes/whatsapp/whatsapp.css">
    <link rel="stylesheet" href="./componentes/mapaInteiro/mapaInteiro.css">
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
            'desc' => '',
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
            ],
            'cards' => [
                'USP',
                'Emagrecimento',
                'Hipertrofia',
                'USP',
                'Emagrecimento',
                'Hipertrofia'
            ]
        ])?>
    <?php echo fecharSection()?>

    <?php echo mapaInteiro("https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3660.467592529162!2d-46.541964124673825!3d-23.443592178881044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94cef51eaf09ecbd%3A0x5f30af73346803ff!2sParque%20Shopping%20Maia!5e0!3m2!1spt-BR!2sbr!4v1797804925469!5m2!1spt-BR!2sbr")?>

    <?php echo ctaFull([
        'texto' => 'Precisando de ajuda para estruturar o seu treino? <strong>Deixa comigo!</strong>',
        'textoBtn' => 'Quero resultados!'
    ])?>

    <?php echo depoimentos([
        [
            'estrelas' => '5',
            'texto' => 'adawd',
            'foto' => './assets/pintura1.jpeg',
            'alt' => 'awdaw',
            'nome' => 'awdawda',
        ],
        [
            'estrelas' => '5',
            'texto' => 'adawd',
            'foto' => './assets/pintura1.jpeg',
            'alt' => 'awdaw',
            'nome' => 'awdawda',
        ],
        [
            'estrelas' => '5',
            'texto' => 'adawd',
            'foto' => './assets/pintura1.jpeg',
            'alt' => 'awdaw',
            'nome' => 'awdawda',
        ],
        [
            'estrelas' => '5',
            'texto' => 'adawd',
            'foto' => './assets/pintura1.jpeg',
            'alt' => 'awdaw',
            'nome' => 'awdawda',
        ]
    ])?>

    <?php echo faq([
        [
            'pergunta' => 'Como saber o valor real para vender ou alugar meu imóvel?',
            'resposta' => 'O valor é definido por uma análise de mercado que considera a localização, metragem, estado de conservação e o preço médio de imóveis similares na mesma região. O ideal é realizar uma avaliação profissional para não perder oportunidades por preço fora da realidade.'
        ],
        [
            'pergunta' => 'Quais documentos são obrigatórios para a venda?',
            'resposta' => 'Os documentos essenciais incluem a Matrícula Atualizada do Imóvel (que comprova a propriedade e a ausência de ônus), Certidões Negativas de Débitos de IPTU e Condomínio, além dos documentos pessoais (RG, CPF e comprovante de estado civil) dos proprietários.'
        ],
        [
            'pergunta' => 'Quais as garantias comuns para locação?',
            'resposta' => 'As principais garantias são o Fiador (pessoa com imóvel próprio que garante a dívida), o Seguro Fiança (contratado junto a uma seguradora) e a Caução (depósito de até três meses de aluguel, devolvido ao final do contrato).'
        ],
        [
            'pergunta' => 'Quem deve pagar o IPTU e o Condomínio no aluguel?',
            'resposta' => 'Pela Lei do Inquilinato, o proprietário é o responsável original, mas o contrato de locação pode repassar o pagamento do IPTU e das taxas ordinárias de condomínio ao inquilino. Taxas extraordinárias (reformas estruturais e fundo de reserva) são sempre responsabilidade do dono.'
        ],
        [
            'pergunta' => 'Como garantir que o imóvel seja devolvido em bom estado?',
            'resposta' => 'A melhor ferramenta é o Laudo de Vistoria. Ele deve ser realizado antes da entrega das chaves, contendo fotos e descrições detalhadas de todo o imóvel, servindo como prova comparativa no momento da desocupação.'
        ],
        [
            'pergunta' => 'Preciso de exclusividade para anunciar com uma imobiliária?',
            'resposta' => 'Não é obrigatório, mas a exclusividade garante que a imobiliária invista mais em marketing e fotos profissionais, além de centralizar o atendimento, evitando informações conflitantes em diferentes anúncios.'
        ]
    ])?>

    <?php echo feature([
        'titulo' => 'Consultoria Online',
        'texto' => 'awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa',
        'imagem' => './assets/pintura1.jpeg',
        'txtBotao' => 'Ir para o servico',
        'path' => '',
        'inverter' => false,
        'btn' => true,
        'tag' => 'h2'
    ])?>

    <?php echo feature([
        'titulo' => 'Consultoria Online',
        'texto' => 'awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa',
        'imagem' => './assets/pintura1.jpeg',
        'txtBotao' => 'Ir para o servico',
        'path' => '',
        'inverter' => true,
        'btn' => true,
        'tag' => 'h2'
    ])?>

    <?php echo feature([
        'titulo' => 'Consultoria Online',
        'texto' => 'awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa awdawd awdawd drsgdrg drgdrdawd dawdwa',
        'imagem' => './assets/pintura1.jpeg',
        'txtBotao' => 'Ir para o servico',
        'path' => '',
        'inverter' => false,
        'btn' => true,
        'tag' => 'h2'
    ])?>

    <?php echo gridFotos([
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => ''],
        ['url' => './assets/pintura2.jpeg', 'alt' => '']
    ])?>

    <?php echo sliderFotos([
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => ''],
        ['img' => './assets/pintura3.jpeg', 'alt' => '']
    ])?>

    <?php echo gridIconText([
        [
            'id' => '1',
            'icone' => './assets/pintura4.jpeg',
            'alt' => '',
            'titulo' => 'awdadad',
            'desc' => 'adad wdawda adad awdawd adad wdawda adad awdawd',
        ],
        [
            'id' => '1',
            'icone' => './assets/pintura4.jpeg',
            'alt' => '',
            'titulo' => 'awdadad',
            'desc' => 'adad wdawda adad awdawd adad wdawda adad awdawd',
        ],
        [
            'id' => '1',
            'icone' => './assets/pintura4.jpeg',
            'alt' => '',
            'titulo' => 'Avaliacao postural',
            'desc' => 'adad wdawda adad awdawd adad wdawda adad awdawd',
        ],
        [
            'id' => '1',
            'icone' => './assets/pintura4.jpeg',
            'alt' => '',
            'titulo' => 'Consultoria online',
            'desc' => 'adad wdawda adad awdawd adad wdawda adad awdawd adawd awdad adawd',
        ]
    ])?>

    <?php echo infosLocal([
        'title' => 'Informacoes e contatos',
        'desc' => 'awdadadad awdawd awd awdawda wdaw dawd a adawda wdawda wda wdawdawda awd awd awdawd awd awdawda',
        'endereco' => 'awdawdawdad',
        'telefones' => [
            ['nome' => 'awdad', 'telefone' => '11 (94554-8223)']
        ],
        'horario' => 'Seg à Sex: 09h às 18h | Sáb: 09h às 15h | Dom: 09h às 12:00',
        'descBtn' => 'awdadadwa',
        'googleMapsLink' => '',
        'texto' => 'awdadwawd awdada dawd awdawdaw dawd aw dadawd awd awd ',
        'whatsapp' => ''
    ])?>

    <?php echo footer([
        'nomeEmpresa' => "Irineu imóveis",
        'textFooter' => "awad awdawda awdawd",
        'telefones' => [
            'Alex - (11) 94332-1122',
            'Adriano - (11) 94432-2233'
        ],
        'email' => 'adwdawd@gmail.com',
        'endereco' => 'awdawd n345',
        'cnpj' => '001.223.232-23',
        'navLinks' => [
            ['nome' => 'awdawd', 'url' => ''],
            ['nome' => 'beegerg', 'url' => ''],
            ['nome' => 'ewfwg', 'url' => '']
        ]
    ])?>

    <?php echo whatsapp([
        'numero' => '11945835448',
        'texto' => 'awdawd awdadw' 
    ])?>

</body>
</html>