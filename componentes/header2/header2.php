<!-- 
[
    'logo' => '',
    'navLinks' => [
        ['nome' => '', 'path' => '']
    ]
]
-->

<?php
    function header2($dados){
        ob_start();?>


        <header class="header">
            <img class="logo" src="<?php echo $dados['logo']?>" alt="Imagem logo">

            <nav id="nav" class="nav">
                <ul class="nav-ul">
                    <?php foreach($dados['navLinks'] as $item):?>
                        <li class="nav-ul-li">
                            <a class="nav-ul-li-a" href="<?php echo $item['path']?>"><?php echo $item['nome']?></a>
                        </li>
                    <?php endforeach?>

                    <button class="header-cta-ul">Agendar avaliação</button>
                </ul>
            </nav>

            <button class="header-cta">Agendar avaliação</button>

            <button id="btnHamb" class="btn-hamburguer">
                <span class="hamb-line"></span>
                <span class="hamb-line"></span>
                <span class="hamb-line"></span>
            </button>
        </header>

        <?php
        return ob_get_clean();
    }
?>