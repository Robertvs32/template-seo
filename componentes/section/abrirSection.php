<!-- [
    'id' => '',
    'cor' => ''
] -->

<?php
    function abrirSection($arraySection){
        ob_start()?>
        
        <section 
            class="section" 
            style="background-color: <?php echo $arraySection['cor']?>"
            id="<?php echo $arraySection['id']?>"
        >
    <?php
        return ob_get_clean();
    }
?>