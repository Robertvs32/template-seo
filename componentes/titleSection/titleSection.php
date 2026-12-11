<!-- 
[
    'title' => '',
    'desc' => '',
    'title-color' => '',
    'subtitle-color' => ''
] 
-->

<?php 
    function titleSection($titleSection){
        ob_start();?>

        <div class="titleSection">
            <h2 class="titleSection-title" 
                style="
                    color: <?php echo $titleSection['title-color']?>; 
                    border-bottom: 1px solid <?php echo $titleSection['title-color']?>
                "
            >
                <?php echo $titleSection['title']?>
            </h2>
            <p class="titleSection-desc" style="color: <?php echo $titleSection['subtitle-color']?>"><?php echo $titleSection['desc']?></p>
        </div>

    <?php
        return ob_get_clean();
    }
?>

