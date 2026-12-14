<?php 
$pageTitle = "Home - My PHP Website";
include 'header.php'; 
?>

<section class="hero">
    <h1>Welcome to Your PHP Website</h1>
    <p>Current server time: <strong><?php echo date("h:i A"); ?></strong></p>
    <a href="contact.php" class="btn">Get in Touch</a>
</section>

<section class="cards">
    <div class="card">
        <h3>Dynamic Content</h3>
        <p>PHP generates HTML on the server before sending it to the browser.</p>
    </div>
    <div class="card">
        <h3>Reusable Layouts</h3>
        <p>Header and footer files are shared across pages with one line of code.</p>
    </div>
</section>

<?php include 'footer.php'; ?>
