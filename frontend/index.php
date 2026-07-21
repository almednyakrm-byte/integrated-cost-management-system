<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة التكاليف المتكامل</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900">
        <h1 class="text-3xl text-white">نظام إدارة التكاليف المتكامل</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white font-bold mb-4">مرحباً</h2>
            <p class="text-lg text-white">هذا هو نظام إدارة التكاليف المتكامل.</p>
        </div>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white font-bold mb-4">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">التكاليف</h3>
                    <p class="text-lg" id="costs"></p>
                </div>
                <div class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">التقارير</h3>
                    <p class="text-lg" id="reports"></p>
                </div>
                <div class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded">
                    <h3 class="text-lg font-bold mb-2">التتبع</h3>
                    <p class="text-lg" id="tracking"></p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 md:w-1/3 lg:w-1/4 xl:w-1/5 p-4">
            <h2 class="text-2xl text-white font-bold mb-4">الروابط السريعة</h2>
            <ul class="list-none p-0">
                <li class="mb-4">
                    <a href="costs.php" class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded block">التكاليف</a>
                </li>
                <li class="mb-4">
                    <a href="reports.php" class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded block">التقارير</a>
                </li>
                <li class="mb-4">
                    <a href="tracking.php" class="bg-slate-900 hover:bg-slate-800 text-white p-4 rounded block">التتبع</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('costs').innerHTML = data.costs;
                document.getElementById('reports').innerHTML = data.reports;
                document.getElementById('tracking').innerHTML = data.tracking;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: You need to create a backend file `api/stats.php` to fetch the stats data. This file should return a JSON object with the stats data.


<?php
// api/stats.php
header('Content-Type: application/json');

// Fetch stats data from database or other data source
$stats = array(
    'costs' => 1000,
    'reports' => 50,
    'tracking' => 200
);

echo json_encode($stats);
?>


This is a basic example and you should adjust it according to your needs.