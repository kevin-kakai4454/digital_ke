<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Please log in to send emails';
    header('Location: login.php');
    exit;
}

// Fetch contacts from database
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Database connection failed: ' . $conn->connect_error;
    header('Location: index.php');
    exit;
}

$to = isset($_GET['to']) ? explode(',', $_GET['to']) : [];
$sql = 'SELECT email, name FROM contacts ORDER BY created_at DESC';
$result = $conn->query($sql);
$contacts = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email - Digital Kenya Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        .alert {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .sidebar { transition: transform 0.3s ease; }
        .sidebar.active { transform: translateX(0); }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); position: fixed; z-index: 1000; height: 100%; }
            .sidebar.active { transform: translateX(0); }
            main.active { margin-left: 0 !important; }
        }
    </style>
</head>
<body>
    <button class="menu-toggle"><i class="fas fa-bars"></i></button>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 bg-light sidebar">
                <div class="sidebar-sticky">
                    <div class="logo">Digital <span>Kenya</span></div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="contacts.php"><i class="fas fa-users"></i> Contacts</a></li>
                        <li class="nav-item"><a class="nav-link active" href="send-email.php"><i class="fas fa-envelope"></i> Send Email</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="document.getElementById('export-form').submit();"><i class="fas fa-file-export"></i> Export Selected</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </nav>
            <main role="main" class="col-md-10 ml-sm-auto px-4">
                <div class="profile-card">
                    <img src="images/admin-profile.jpg" alt="Admin Profile">
                    <div>
                        <h4>Welcome, Jackson</h4>
                        <p>CEO, Digital Kenya</p>
                    </div>
                </div>
                <h1><i class="fas fa-envelope"></i> Send Email</h1>
                <?php if (isset($_SESSION['form_status'])): ?>
                    <div class="alert alert-<?php echo $_SESSION['form_status']; ?>">
                        <i class="fas fa-<?php echo $_SESSION['form_status'] == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <?php echo htmlspecialchars($_SESSION['form_message']); ?>
                    </div>
                    <?php unset($_SESSION['form_status'], $_SESSION['form_message']); ?>
                <?php endif; ?>
                <div class="card">
                    <div class="card-header">Compose Email</div>
                    <div class="card-body">
                        <form action="send_email_process.php" method="post">
                            <div class="form-group">
                                <label for="to"><i class="fas fa-users"></i> To:</label>
                                <select class="form-control" id="to" name="to[]" multiple>
                                    <?php foreach ($contacts as $contact): ?>
                                        <option value="<?php echo htmlspecialchars($contact['email']); ?>" <?php echo in_array($contact['email'], $to) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($contact['name'] . ' (' . $contact['email'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="subject"><i class="fas fa-heading"></i> Subject:</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="form-group">
                                <label for="message"><i class="fas fa-comment"></i> Message:</label>
                                <textarea class="form-control" id="message" name="message" rows="10" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send Email</button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        $(document).ready(function() {
            $('#to').select2({
                placeholder: "Select recipients",
                allowClear: true,
                width: '100%'
            });
        });
        document.querySelector('.menu-toggle').addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('main').classList.toggle('active');
        });
        <?php if (isset($_SESSION['form_status'])): ?>
            Toastify({
                text: "<?php echo htmlspecialchars($_SESSION['form_message']); ?>",
                duration: 3000,
                gravity: "top",
                position: "center",
                backgroundColor: "<?php echo $_SESSION['form_status'] == 'success' ? '#d4edda' : '#f8d7da'; ?>",
                className: "alert-<?php echo $_SESSION['form_status']; ?>"
            }).showToast();
        <?php endif; ?>
    </script>
</body>
</html>