<?php

include "includes/db.php";


include 'includes/header.php';


$product_id = (int) $_GET['id'];

if( $product_id > 0 ) {

    $product = $pdo->query("SELECT * FROM producten WHERE id=".$product_id)->fetchAll();
    $product = $product[0];

}


?>


<!-- detail page. -->
<div class="detail">

    <img src="images/<?php echo $product['afbeelding']; ?>" alt="een fishy">
    <div class="detail-text">
        <h3><?php echo $product['naam']; ?></h3>

        <h4 class="price">&euro; <?=$product['prijs']?></h4>
        <a class="purchase" href="bestellen.php">BUY HERE!</a>
         <a class="back" href="index.php">&raquo; go back</a>

    </div>
   
</div>

<?php 

include 'includes/footer.php';