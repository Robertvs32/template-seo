<!-- 
    [
        'texto' => '',
        'textoBtn' => ''
    ]
-->

<?php 
    function ctaFull($dados){
        ob_start();?>

        <div class="ctaFull">
            <span><?php echo $dados['texto']?></span>

            <button><?php echo $dados['textoBtn']?></button>
        </div>

    <?php 
        return ob_get_clean();
    }
?>