**create_التقارير.php**

<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/db.php';
require_once '../functions/functions.php';

$mod_slug = 'التقارير';

if (isset($_POST['submit'])) {
    $data = [
        'field1' => $_POST['field1'],
        'field2' => $_POST['field2'],
        'field3' => $_POST['field3'],
        // Add more fields as needed
    ];

    $errors = validateData($data);
    if (empty($errors)) {
        $result = insertData($data);
        if ($result) {
            redirectBackToList($mod_slug);
        } else {
            $errors[] = 'Error inserting data';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة تقرير جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .submit-btn {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>إضافة تقرير جديد</h2>
        </div>
        <form id="create-form" method="post">
            <div class="form-group">
                <label for="field1">Field 1:</label>
                <input type="text" id="field1" name="field1" required>
            </div>
            <div class="form-group">
                <label for="field2">Field 2:</label>
                <input type="text" id="field2" name="field2" required>
            </div>
            <div class="form-group">
                <label for="field3">Field 3:</label>
                <input type="text" id="field3" name="field3" required>
            </div>
            <!-- Add more fields as needed -->
            <button type="submit" class="submit-btn" name="submit">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/التقارير.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                        } else {
                            alert('Error creating record');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error creating record: ' + error);
                    }
                });
            });
        });
    </script>
</body>
</html>

Note: You'll need to replace `field1`, `field2`, `field3`, etc. with the actual field names for your module. Also, you'll need to create the `backend/التقارير.php` file to handle the form submission and insert the data into the database.