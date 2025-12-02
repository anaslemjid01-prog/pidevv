<?php
require_once '../../config.php';
require_once '../../model/reclamation.php';
require_once '../../controller/Controller.php';

// Single DB connection
$db = Database::connect();
$controller = new ReclamationController($db);

// Fetch all reclamations
$data = $controller->index();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List of Reclamations</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: #f5f6fa;
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background: #9b59b6;
            color: #fff;
            font-weight: 500;
        }

        tr:nth-child(even) {
            background: #f0f0f0;
        }

        tr:hover {
            background: #dcdde1;
            cursor: pointer;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(0,0,0,0.6);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            max-width: 90%;
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .close {
            color: #aaa;
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #e74c3c;
        }

        @keyframes fadeIn {
            from {opacity: 0;}
            to {opacity: 1;}
        }
    </style>
</head>
<body>

<h2>All Reclamations</h2>

<?php if(!empty($data)): ?>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data as $rec): ?>
            <tr data-message="<?= htmlspecialchars($rec['message']); ?>">
                <td><?= htmlspecialchars($rec['id']); ?></td>
                <td><?= htmlspecialchars($rec['nom']); ?></td>
                <td><?= htmlspecialchars($rec['email']); ?></td>
                <td><?= htmlspecialchars($rec['created_at']); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p>No reclamations found.</p>
<?php endif; ?>

<!-- Modal -->
<div id="messageModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Reclamation Message</h3>
        <p id="modalText"></p>
    </div>
</div>

<script>
    const modal = document.getElementById('messageModal');
    const modalText = document.getElementById('modalText');
    const closeBtn = document.querySelector('.close');

    // Show modal on row click
    document.querySelectorAll('tbody tr').forEach(row => {
        row.addEventListener('click', () => {
            modalText.textContent = row.getAttribute('data-message');
            modal.style.display = 'block';
        });
    });

    // Close modal
    closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = e => {
        if(e.target === modal) modal.style.display = 'none';
    };
</script>

</body>
</html>
