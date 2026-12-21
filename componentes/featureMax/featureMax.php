<!-- 
[
    'img' => '',
    'alt' => '',
    'title' => '',
    'text' => '',
    'subtitle' => '',
    'stats' => [
        ['label' => '', 'valor' => '']
    ],
    'cards' => [
        'card1',
        'card2'
    ]
] 
-->

<?php 
    function featureMax($featureMax){
        ob_start(); ?>

            <div class="featureMax-grid">
                <div class="featureMax-img-container">
                    <img src="<?php echo $featureMax['img']; ?>" alt="<?php $featureMax['alt']?>" class="featureMax-img">
                </div>

                <div class="featureMax-content">
                    <h3 class="featureMax-subtitle"><?php echo $featureMax['subtitle']; ?></h3>
                    <p class="featureMax-description"><?php echo $featureMax['text']; ?></p>

                    <div class="featureMax-stats">
                        <?php foreach($featureMax['stats'] as $item): ?>
                            <div class="stat-item">
                                <h4 class="stat-value"><?php echo $item['label']; ?></h4>
                                <p class="stat-label"><?php echo $item['valor']; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cards">
                        <?php foreach($featureMax['cards'] as $card):?>
                            <span><?php echo $card?></span>
                        <?php endforeach;?>

                    </div>

                </div>
            </div>

    <?php 
        return ob_get_clean();
    }
?>