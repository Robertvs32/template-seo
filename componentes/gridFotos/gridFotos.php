<!-- 
 
    [
        ['url' => '', 'alt' => ''],
        ['url' => '', 'alt' => ''],
        ['url' => '', 'alt' => '']
    ]

-->

<?php 

    function gridFotos($fotos){
        ob_start()?>

            <div class="grid-fotos-container">
                    <?php foreach ($fotos as $foto): ?>
                        <img 
                            src="<?php echo $foto['url']; ?>" 
                            alt="<?php echo $foto['alt']; ?>" 
                            loading="lazy"
                        >
                    <?php endforeach; ?>
            </div>


    <?php 
        return ob_get_clean();
    }
?>