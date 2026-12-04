<?php
include "includes/db.php";

// Gegevens uit het formulier
$voornaam = htmlspecialchars($_POST['voornaam'] ?? '');
$aantal = (int) ($_POST['aantal'] ?? 1); // (int) maakt er altijd een heel getal van

// Zoek het bestelde product op in de database
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$_POST['product_id'] ?? 0]);
$product = $stmt->fetch();

$totaal = (int) $aantal * $product['prijs'];
?>
<?php include "includes/header.php"; ?>

<div class="bedankt-text">
    <h2>Thank you, <?php echo $voornaam; ?>!</h2>
    <p>Your order of <?=htmlspecialchars($aantal)?> <strong><?php echo $product['naam']; ?></strong> has been recieved for $<?=$totaal?>.</p>
</div>
<?php include "includes/footer.php"; ?>