<?php

include "includes/db.php";


include 'includes/header.php';

$id = (int) $_GET['id'] ?? 0;

if( $id > 0 ) {

    $stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

}

?>
<div> 
    <h2>Bestellen: <?=$product['naam']?> </h2>

    <form action="bedankt.php" method="post" class="formulier">
        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <div class="veld">
        <label for="voornaam">Voornaam</label>
        <input type="text" id="voornaam" name="voornaam" required>
    </div>

    <div class="veld">
        <label for="achternaam">Achternaam</label>
        <input type="text" id="achternaam" name="achternaam" required>
    </div>

    <div class="veld">
    <label for="email">E-mailadres</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="veld">
    <label for="aantal">Aantal</label>
        <input type="number" id="aantal" name="aantal" min="1" max="10" value="1" required>
    </div>

        <div class="veld">
    <input type="checkbox" id="voorwaarden" name="voorwaarden" required>
        <label for="voorwaarden">Ik ga akkoord met de voorwaarden</label>

        </div>
        
    <div class="veld">
        <input type="submit" value="Confirm purchase">
    </div>
        
        
    </form>

</div>
<?php 

include 'includes/footer.php';