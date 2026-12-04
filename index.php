<?php

include "includes/db.php";
$producten = $pdo->query("SELECT * FROM producten")->fetchAll();


include 'includes/header.php';



if( count($producten) > 0 ) :
    foreach( $producten as $product ) : ?>

    <!-- clownfish -->
    <div class="product">
        <img src="images/<?php echo $product['afbeelding']; ?>" alt="een fishy">
        <h3><?php echo $product['naam']; ?></h3>
        <span class="grootte grootte-<?=$product['grootte']?>"><?=$product['grootte']?></span>
        <p>&euro; <?=$product['prijs']?></p>
        <a href="detail.php?id=<?php echo $product['id']; ?>">&raquo; view here</a>
    </div>

<?php
    endforeach; 
else: ?>
<p>Geen producten gevonden</p>
<?php endif;

include 'includes/footer.php';
