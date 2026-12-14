<?php 
$pageTitle = "Contact - My PHP Website";
$feedback = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST["name"] ?? ""));
    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $message = htmlspecialchars(trim($_POST["message"] ?? ""));

    if ($name && $email && $message) {
        $feedback = "Thank you, $name! Your message has been received.";
    } else {
        $feedback = "Please fill in all fields.";
    }
}

include 'header.php'; 
?>

<h1>Contact Us</h1>

<?php if ($feedback): ?>
    <div class="alert"><?php echo $feedback; ?></div>
<?php endif; ?>

<form method="POST" action="contact.php" class="contact-form">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="4" required></textarea>

    <button type="submit" class="btn">Send Message</button>
</form>

<?php include 'footer.php'; ?>
