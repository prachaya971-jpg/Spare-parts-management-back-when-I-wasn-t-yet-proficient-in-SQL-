<!DOCTYPE html>
<html lang="th">
<style>

body {
            background-color: #fffbd1!important;
            font-family: Arial, sans-serif;
        }
        .form-container {
            max-width: 500px;
            margin: auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .form-container button {
            margin: 20px auto;
            display: block;
        }
        .returnbut {
            flex-direction: column!important;
            align-items: center!important;
            display: flex!important;
            margin-top: 5px!important;
        }
        .btn-primary {
            background-color: #007bff;
        }
    
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <title>กรอกข้อมูลใบเสร็จ</title>
</head>
<body>

<div class="form-container">
    <h2>กรอกชื่อลูกค้า</h2>
    <form id="searchForm" method="POST" action="sale_slip_edit.php">
        <div class="mb-3">
            <label class="form-label">ชื่อลูกค้า:</label>
            <input type="text" id="customer_name" name="customer_name" class="form-control" required>
            <button type="submit" class="btn btn-dark mt-2 returnbut">ถัดไป</button>
        </div>
    </form>

    <a href="table_sellproduct.php" class="btn btn-primary returnbut">กลับไปหน้าหลัก</a>
</div>

<script src="script.js"></script>
</body>
</html>
<script>
document.getElementById("searchForm").addEventListener("submit", function(event) {
    event.preventDefault(); // ป้องกันการ submit แบบปกติ

    let customerName = document.getElementById("customer_name").value.trim(); // รับค่าจาก input
    if (customerName) {
        window.location.href = "sale_slip_edit.php?customer_name=" + encodeURIComponent(customerName);
    } else {
        alert("กรุณากรอกชื่อลูกค้า");
    }
});
</script>
