<?php
require_once "../db_connection.php";

// ดึงปีจากฐานข้อมูล
$sql_years = "SELECT DISTINCT YEAR(sale_date) AS year FROM sales ORDER BY year DESC";
$stmt_years = $pdo->prepare($sql_years);
$stmt_years->execute();
$years = $stmt_years->fetchAll(PDO::FETCH_ASSOC);

$selected_month = $_POST['month'] ?? date('m');;
$selected_year = $_POST['year'] ?? date('Y');

if ($selected_month && $selected_year) {
    $sql = "SELECT 
            p.product_name, 
            MONTH(s.sale_date) AS sale_month, 
            SUM(s.quantity) AS total_quantity
        FROM sales s
        JOIN products p ON s.product_id = p.product_id
        WHERE YEAR(s.sale_date) = :year AND MONTH(s.sale_date) = :month
        GROUP BY p.product_name, sale_month
        ORDER BY sale_month";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['month' => $selected_month, 'year' => $selected_year]);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $data = []; // ไม่มีข้อมูลถ้าไม่ได้เลือกเดือนและปี
}

// เตรียมข้อมูลสำหรับ JavaScript
$labels = [];
$quantities = [];

foreach ($data as $row) {
    $labels[] = $row['product_name']; // เดือน
    $quantities[] = $row['total_quantity']; // จำนวนคำสั่งซื้อ
}

// แปลงข้อมูลเป็น JSON สำหรับส่งไปยัง JavaScript
$jsonLabels = json_encode($labels);
$jsonQuantities = json_encode($quantities);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยอกขายรายเดือน</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
            text-align: center;
        }

        .chart-container {
            max-width: 800px;
            margin: 0 auto;
        }

        h1 {
            color: #333;
        }

        canvas {
            background-color: #fff;
            border: 1px solid #ccc;
        }
        form select{
            padding: 3px;
        }
        form button{
            padding: 3px;
        }
    </style>
</head>
<body>
<form action="" method="POST">
        <!-- Dropdown สำหรับเลือกเดือน -->
        <label for="month">เลือกเดือน:</label>
        <select name="month" id="month">
            <option value="1">มกราคม</option>
            <option value="2">กุมภาพันธ์</option>
            <option value="3">มีนาคม</option>
            <option value="4">เมษายน</option>
            <option value="5">พฤษภาคม</option>
            <option value="6">มิถุนายน</option>
            <option value="7">กรกฎาคม</option>
            <option value="8">สิงหาคม</option>
            <option value="9">กันยายน</option>
            <option value="10">ตุลาคม</option>
            <option value="11">พฤศจิกายน</option>
            <option value="12">ธันวาคม</option>
        </select>

        <!-- Dropdown สำหรับเลือกปี -->
        <label for="year">เลือกปี:</label>
        <select name="year" id="year">
            <?php foreach ($years as $row): ?>
                <option value="<?= $row['year'] ?>"><?= $row['year'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">ค้นหา</button>
    </form>
    <h1>ยอดขายรายเดือน</h1>
    <div class="chart-container">
        <canvas id="orderChart"></canvas>
    </div>
    

    <script>
        // ดึงข้อมูลจาก PHP
        const labels = <?php echo $jsonLabels; ?>;
        const data = <?php echo $jsonQuantities; ?>;

        // กำหนดค่าให้กับ Chart.js
        const ctx = document.getElementById('orderChart').getContext('2d');
        const orderChart = new Chart(ctx, {
            type: 'bar', // ใช้กราฟแท่ง
            data: {
                labels: labels,
                datasets: [{
                    label: 'ยอดขายรายเดือน',
                    data: data,
                    backgroundColor: 'rgba(76, 199, 160, 0.2)',
                    borderColor: 'rgb(70, 200, 165)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'ชื่อสินค้า',
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'จำนวนที่ขายได้',
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
