<?php

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="success-box">
    <h2>Form Submitted Successfully 🎉</h2>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Message:</strong> <?php echo $message; ?></p>
</div>

</body>
</html>