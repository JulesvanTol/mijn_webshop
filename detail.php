<?php

include "includes/db.php";


include 'includes/header.php';


$id = (int) $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if( $product === false ): ?>

<p> Product niet gevonden :&lt; </p>

<? else: ?>

<!-- detail page. -->
<div class="detail">

    <img src="images/<?php echo $product['afbeelding']; ?>" alt="een fishy">
    <div class="detail-text">
        <h3><?php echo $product['naam']; ?></h3>

        <h4 class="price">&euro; <?=$product['prijs']?></h4>
         <p><?php echo $product['omschrijving']?></p>
        <a class="purchase" href="bestellen.php?id=<?php echo $product['id']; ?>">BUY HERE!</a>
         <a class="back" href="index.php">&raquo; go back</a>

    </div>
   
</div>

<?php 
endif;

include 'includes/footer.php';