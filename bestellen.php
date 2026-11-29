<?php

include "includes/db.php";


include 'includes/header.php';



?>
<div> 
    <h2>Bestellen: Clownfish </h2>

    <form class="formulier">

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