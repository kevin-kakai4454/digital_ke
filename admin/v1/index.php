<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$contacts_count = $conn->query("SELECT COUNT(*) FROM contacts")->fetch_row()[0];
$unread_count = $conn->query("SELECT COUNT(*) FROM contacts WHERE is_read = 0")->fetch_row()[0];
$recent_contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <button class="menu-toggle"><i class="fas fa-bars"></i></button>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md sidebar">
                <div class="sidebar-sticky">
                    <div class="logo">Digital <span>Kenya</span></div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="contacts.php"><i class="fas fa-users"></i> Contacts</a></li>
                        <!-- <li class="nav-item"><a class="nav-link" href="inbox.php"><i class="fas fa-inbox"></i> Inbox <?php if ($unread_count > 0): ?><span class="badge-unread"><?php echo $unread_count; ?></span><?php endif; ?></a></li> -->
                        <li class="nav-item"><a class="nav-link" href="send-email.php"><i class="fas fa-envelope"></i> Send Email</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="document.getElementById('submit-form').submit();"><i class="fas fa-file-export"></i> Export Selected</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </nav>
            <main role="main" class="col-md-10 ml-sm-auto px-4">
                <div class="profile-card">
                    <img src="/images/admin-profile.jpg" alt="Admin Profile">
                    <div>
                        <h4>Welcome, Jackson</h4>
                        <p>CEO, Digital Kenya</p>
                    </div>
                </div>
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card">
                            <div class="card-header"><i class="fas fa-users"></i> Total Contacts</div>
                            <div class="card-body">
                                <h3><?php echo $contacts_count; ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card">
                            <div class="card-header"><i class="fas fa-envelope"></i> Emails Sent</div>
                            <div class="card-body">
                                <h3>0</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="card">
                            <div class="card-header"><i class="fas fa-file-export"></i> Exports</div>
                            <div class="card-body">
                                <h3>0</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="quick-actions mt-4">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    <div class="row">
                        <div class="col-6 col-sm-3"><a href="send-email.php" class="btn btn-primary"><i class="fas fa-envelope"></i> Send Email</a></div>
                        <div class="col-6 col-sm-3"><a href="contacts.php" class="btn btn-primary"><i class="fas fa-users"></i> View Contacts</a></div>
                        <div class="col-6 col-sm-3"><a href="inbox.php" class="btn btn-primary"><i class="fas fa-inbox"></i> View Inbox</a></div>
                        <div class="col-6 col-sm-3"><a href="logout.php" class="btn btn-primary"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
                    </div>
                </div>
                <div class="recent-contacts mt-4">
                    <div class="card">
                        <div class="card-header"><i class="fas fa-clock"></i> Recent Contacts</div>
                        <div class="card-body table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Service</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($recent_contacts->num_rows > 0): ?>
                                        <?php while ($row = $recent_contacts->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                <td><?php echo htmlspecialchars($row['service'] ?? ''); ?></td>
                                                <td><?php echo $row['created_at']; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4">No recent contacts.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="notifications.js"></script>
    <script>
        document.querySelector('.menu-toggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });
    </script>
</body>
</html>