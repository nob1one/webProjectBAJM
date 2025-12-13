<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get all resellers data
$sql = "SELECT * FROM resellers ORDER BY tanggal_daftar DESC";
$result = $conn->query($sql);
$total_resellers = $result->num_rows;

// Statistics
$pending = $conn->query("SELECT COUNT(*) as count FROM resellers WHERE status = 'pending'")->fetch_assoc()['count'];
$approved = $conn->query("SELECT COUNT(*) as count FROM resellers WHERE status = 'approved'")->fetch_assoc()['count'];
$rejected = $conn->query("SELECT COUNT(*) as count FROM resellers WHERE status = 'rejected'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BAJM Reseller System</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../img/logo only.png">
    <style>
        /* Admin dashboard styles with navy-gold theme */
        :root {
            --navy-color: #00032B;
            --gold-color: #DFC1A5;
            --cream-color: #FEFAF6;
            --beige-color: #EADBC8;
            --light-navy: #1a1d4a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--cream-color);
            color: var(--navy-color);
        }

        .admin-header {
            background: var(--navy-color);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 3, 43, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-logo img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .admin-logo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            color: var(--gold-color);
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background: var(--gold-color);
            color: var(--navy-color);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c9a784;
            transform: translateY(-2px);
        }

        .admin-container {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            width: 250px;
            background: var(--light-navy);
            color: white;
            padding: 2rem 0;
        }

        .sidebar-menu {
            list-style: none;
        }

        .menu-item {
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(223, 193, 165, 0.1);
            border-left-color: var(--gold-color);
            color: var(--gold-color);
        }

        .menu-item i {
            font-size: 1.2rem;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        .dashboard-title {
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 2rem;
            color: var(--navy-color);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 3, 43, 0.08);
            border: 1px solid var(--beige-color);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-total {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--navy-color);
        }

        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }

        /* Data Table Styles */
        .data-table {
            width: 100%;
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 3, 43, 0.08);
            margin-top: 2rem;
        }

        .table-header {
            background: var(--navy-color);
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.2rem;
        }

        .table-actions {
            display: flex;
            gap: 1rem;
        }

        .action-btn {
            background: var(--gold-color);
            color: var(--navy-color);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background: #c9a784;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--beige-color);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: var(--navy-color);
            border-bottom: 2px solid var(--gold-color);
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--beige-color);
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .action-icons {
            display: flex;
            gap: 0.5rem;
        }

        .icon-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .view-btn {
            color: var(--navy-color);
        }

        .whatsapp-btn {
            color: #25D366;
        }

        .edit-btn {
            color: var(--gold-color);
        }

        .icon-btn:hover {
            background: rgba(0, 3, 43, 0.1);
            transform: scale(1.1);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 3, 43, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal-content {
            background: white;
            border-radius: 1rem;
            width: 100%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalSlide 0.3s ease;
        }

        @keyframes modalSlide {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 1rem 0;
            }

            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 0 1rem;
            }

            .menu-item {
                white-space: nowrap;
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .admin-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding: 1rem;
            }

            .table-actions {
                flex-direction: column;
                width: 100%;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="admin-logo">
            <img src="../img/logo only.png" alt="BAJM Logo">
            <h1>Admin BAJM</h1>
        </div>
        <div class="admin-info">
            <span>Welcome, <?php echo $_SESSION['admin_name']; ?></span>
            <a href="logout.php" class="logout-btn">
                <i class='bx bx-log-out'></i> Logout
            </a>
        </div>
    </header>

    <div class="admin-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <ul class="sidebar-menu">
                <li class="menu-item active">
                    <i class='bx bxs-dashboard'></i>
                    <span>Dashboard</span>
                </li>
                <li class="menu-item">
                    <i class='bx bxs-user-badge'></i>
                    <span>Resellers</span>
                </li>
                <li class="menu-item">
                    <i class='bx bxs-bar-chart-alt-2'></i>
                    <span>Reports</span>
                </li>
                <li class="menu-item">
                    <i class='bx bxs-cog'></i>
                    <span>Settings</span>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <h1 class="dashboard-title">
                <i class='bx bxs-dashboard'></i> Dashboard Reseller
            </h1>

            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: rgba(223, 193, 165, 0.2); color: var(--gold-color);">
                            <i class='bx bxs-user-plus'></i>
                        </div>
                        <div class="stat-total"><?php echo $total_resellers; ?></div>
                    </div>
                    <div class="stat-label">Total Pendaftar</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: rgba(255, 193, 7, 0.2); color: #ffc107;">
                            <i class='bx bxs-time-five'></i>
                        </div>
                        <div class="stat-total"><?php echo $pending; ?></div>
                    </div>
                    <div class="stat-label">Menunggu Review</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: rgba(40, 167, 69, 0.2); color: #28a745;">
                            <i class='bx bxs-check-circle'></i>
                        </div>
                        <div class="stat-total"><?php echo $approved; ?></div>
                    </div>
                    <div class="stat-label">Disetujui</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: rgba(220, 53, 69, 0.2); color: #dc3545;">
                            <i class='bx bxs-x-circle'></i>
                        </div>
                        <div class="stat-total"><?php echo $rejected; ?></div>
                    </div>
                    <div class="stat-label">Ditolak</div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="data-table">
                <div class="table-header">
                    <h3 class="table-title">Data Calon Reseller</h3>
                    <div class="table-actions">
                        <button class="action-btn" onclick="exportToExcel()">
                            <i class='bx bx-download'></i> Export Excel
                        </button>
                        <button class="action-btn" onclick="refreshData()">
                            <i class='bx bx-refresh'></i> Refresh
                        </button>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Jenis Usaha</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#BAJM-<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td>
                                    <a href="https://wa.me/<?php echo $row['whatsapp']; ?>" target="_blank" style="color: #25D366;">
                                        <?php echo $row['whatsapp']; ?>
                                    </a>
                                </td>
                                <td>
                                    <?php
                                    $jenis_usaha = [
                                        'toko_sparepart' => 'Toko Sparepart',
                                        'bengkel' => 'Bengkel',
                                        'online_shop' => 'Online Shop',
                                        'lainnya' => 'Lainnya'
                                    ];
                                    echo $jenis_usaha[$row['jenis_usaha']] ?? $row['jenis_usaha'];
                                    ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_daftar'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $row['status']; ?>">
                                        <?php
                                        $status_text = [
                                            'pending' => 'Menunggu',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak'
                                        ];
                                        echo $status_text[$row['status']] ?? $row['status'];
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-icons">
                                        <button class="icon-btn view-btn" onclick="viewReseller(<?php echo $row['id']; ?>)">
                                            <i class='bx bxs-show'></i>
                                        </button>
                                        <a href="https://wa.me/<?php echo $row['whatsapp']; ?>" target="_blank" class="icon-btn whatsapp-btn">
                                            <i class='bx bxl-whatsapp'></i>
                                        </a>
                                        <button class="icon-btn edit-btn" onclick="editReseller(<?php echo $row['id']; ?>)">
                                            <i class='bx bxs-edit'></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal for View Details -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <!-- Modal content will be loaded via AJAX -->
        </div>
    </div>

    <script>
        function viewReseller(id) {
            // AJAX to load reseller details
            fetch(`view_reseller.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('viewModal').style.display = 'flex';
                    document.getElementById('viewModal').querySelector('.modal-content').innerHTML = data;
                });
        }

        function editReseller(id) {
            // AJAX to load edit form
            fetch(`edit_reseller.php?id=${id}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('viewModal').style.display = 'flex';
                    document.getElementById('viewModal').querySelector('.modal-content').innerHTML = data;
                });
        }

        function exportToExcel() {
            window.location.href = 'export_excel.php';
        }

        function refreshData() {
            window.location.reload();
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('viewModal');
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Logout after 30 minutes of inactivity
        let timeout;

        function resetTimer() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                window.location.href = 'logout.php?timeout=true';
            }, 30 * 60 * 1000); // 30 minutes
        }

        document.addEventListener('mousemove', resetTimer);
        document.addEventListener('keypress', resetTimer);
        resetTimer();
    </script>
</body>

</html>