<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <h1>Contact Us</h1>
        <form action="submit_contact.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </main>

   <footer>
    <div class="footer-content">
        &copy; <?php echo date('Y'); ?> Pejuang Code Camp. All rights reserved.
    </div>
</footer>
</body>
</html>