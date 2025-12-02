<?php
require_once '../../config.php';
require_once '../../model/reclamation.php';
require_once '../../controller/Controller.php';

$db = Database::connect(); // single connection
$controller = new ReclamationController($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->store($_POST);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send a Reclamation</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
            width: 400px;
            max-width: 90%;
            animation: fadeIn 1s ease;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        input, textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            outline: none;
            font-size: 16px;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #9b59b6;
            box-shadow: 0 0 8px rgba(155,89,182,0.3);
        }

        textarea {
            resize: none;
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #9b59b6;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #8e44ad;
        }

        .success {
            margin-top: 20px;
            padding: 10px;
            background: #2ecc71;
            color: #fff;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Send a Reclamation</h2>

    <form method="POST" action="">
        <div class="form-group">
            <input type="text" name="nom" placeholder="Your Name" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" required>
        </div>
        <div class="form-group">
            <textarea name="message" placeholder="Your Message" required></textarea>
        </div>
        <button type="submit">Send</button>
    </form>

    <?php if(isset($_GET['success'])): ?>
        <div class="success">Reclamation sent successfully ✅</div>
    <?php endif; ?>
</div>

<script>
    // Optional: simple client-side validation
    const form = document.querySelector('form');
    form.addEventListener('submit', e => {
        const name = form.nom.value.trim();
        const email = form.email.value.trim();
        const message = form.message.value.trim();

        if(name === '' || email === '' || message === '') {
            e.preventDefault();
            alert('Please fill in all fields.');
        }
    });
</script>

</body>
</html>
