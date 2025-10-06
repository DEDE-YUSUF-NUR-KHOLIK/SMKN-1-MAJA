<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title -->
    <title>Sidebar</title>

    <!-- bootstrap css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Link Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sidebar {
            height: 100vh;
            width: 220px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            padding-top: 20px;
        }

        .sidebar a {
            color: #ddd;
            padding: 10px 15px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
            border-radius: 4px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>
<body>
    
    <!-- Dashboard -->
    <div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" 
         style="width: 200px; height: 150vh;">
    
        <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-5 ms-3 fw-bold">Admin Panel<i class="fa fa-user ms-1"></i></span>
        </a>
        <hr>

        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="index.php" class="nav-link text-white">📊 Dashboard</a>
            </li>
            <li>
                <a href="guru.php" class="nav-link text-white">👨‍🏫 Data Guru</a>
            </li>
            <li>
                <a href="siswa.php" class="nav-link text-white">🎓 Data Siswa</a>
            </li>
            <li>
                <a href="admin.php" class="nav-link text-white">🛠️ Data Admin</a>
            </li>
            <li>
                <a href="logout.php" class="nav-link text-white">🚪 Logout</a>
            </li>
            <li>
                <a href="../index.php" class="nav-link text-white"><< Beranda</a>
            </li>
        </ul>
    </div>

</body>
</html>
