<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Coast City Computers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Include the shared header -->
    <?php include "ccc_header.php"; ?>

    <main class="container main-content">
        <p class="eyebrow">Get in touch</p>
        <h1>Contact Us Today!</h1>
        <p>Have a question? Enter your details below.</p>
        <section class="panel contact-panel" aria-label="Contact demonstration">
            <form>
                <label for="cust_name">Please tell us your name:</label>
                <input type="text" id="cust_name" name="cust_name" placeholder="First and last name" autocomplete="name">
                <label for="cust_email">What is your email?</label>
                <input type="email" id="cust_email" name="cust_email" placeholder="you@example.com" autocomplete="email">
                <!-- Demonstration only: no submission or PHP processing. -->
                <button type="button">Submit Now!</button>
                <p class="form-note">Demo only. Your information will not be submitted.</p>
            </form>
        </section>
    </main>

    <!-- Include the shared footer -->
    <?php include "ccc_footer.php"; ?>
</body>
</html>
