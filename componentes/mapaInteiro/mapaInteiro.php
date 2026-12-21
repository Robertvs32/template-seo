<!-- 
    $src = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3660.467592529162!2d-46.541964124673825!3d-23.443592178881044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94cef51eaf09ecbd%3A0x5f30af73346803ff!2sParque%20Shopping%20Maia!5e0!3m2!1spt-BR!2sbr!4v1797804925469!5m2!1spt-BR!2sbr"
-->


<?php 
    function mapaInteiro($src){
        ob_start();?>

        <div class="mapaInteiroContainer">
            <iframe 
                src="<?php echo $src?>" 
                width="100%" 
                height="500" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
            >
            </iframe>
        </div>

    <?php 
        return ob_get_clean();
    }
?>
