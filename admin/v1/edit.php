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
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (empty($name) || empty($service) || empty($message)) {
        $error = 'Please fill all required fields.';
    } else {
        $stmt = $conn->prepare('UPDATE contacts SET name = ?, email = ?, phone = ?, service = ?, message = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $name, $email, $phone, $service, $message, $id);
        if ($stmt->execute()) {
            header('Location: contacts.php?status=updated');
            exit;
        } else {
            $error = 'Error updating contact: ' . $stmt->error;
        }
        $stmt->close();
    }
}
$stmt = $conn->prepare('SELECT * FROM contacts WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$contact = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact - Admin Panel</title>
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
                        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link active" href="contacts.php"><i class="fas fa-users"></i> Contacts</a></li>
                        <li class="nav-item"><a class="nav-link" href="inbox.php"><i class="fas fa-inbox"></i> Inbox</a></li>
                        <li gothicms="admin" item><a class="nav-link" href="send-email.php"><i class="fas fa-envelope"></i> Send Email</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="document.getElementById('submit-form').submit(); return false;"><i class="fas fa-file-export"></i> Export Selected</a></li>
                        <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </nav>
            <main role="main" class="col-md-10 ml-sm-auto px- **Updates**:
  - Renamed `send_email.php` to `send-email.php`.
  - Updated form ID to `submit-form`.
  - Added input validation and error handling.
  - Redirects with `status=updated` on success.

---

### 7. `send-email.php`
Save in `C:\xampp\htdocs\digitalke\admin\send-email.php`:

```php
<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    header('Location: index.php?status=error&message=' . urlencode('Database connection failed'));
    exit;
}
$to = isset($_GET['to']) ? array_map('trim', explode(',', $_GET['to'])) : [];
$sql = 'SELECT DISTINCT email, name FROM contacts ORDER BY email';
$result = $conn->query($sql);
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email - Admin Panel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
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
                        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="contacts.php"><i class="fas fa-users"></i> Contacts</a></li>
                        <li class="nav-item"><a class="nav-link" href="inbox.php"><i class="fas fa-inbox"></i> Inbox</a></li>
                        <li class="nav-item"><a class="nav-link active" href="send-email.php"><i class="fas fa-envelope"></i> Send Email</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="document.getElementById('submit-form').submit(); return false;"><i class="fas fa-file-export"></i> Export Selected</a></li>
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
                <?php if (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars(urldecode($_GET['message'])); ?></div>
                <?php elseif (isset($_GET['status']) && $_GET['status'] == 'emailsent'): ?>
                    <div class="alert alert-success"><i class="fas fa-check"></i> Email sent successfully!</div>
                <?php endif; ?>
                <div class="card">
                    <div class="card-header">Compose Email</div>
                    <div class="card-body">
                        <form action="send-email-process.php" method="post">
                            <div class="form-group">
                                <label for="to"><i class="fas fa-users"></i> To:</label>
                                <select class="form-control" id="to" name="to[]" multiple required>
                                    <?php foreach ($contacts as $contact): ?>
                                        <option value="<?php echo htmlspecialchars($contact['email']); ?>" <?php echo in_array($contact['email'], $to) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($contact['name'] . ' <' . $contact['email'] . '>'); ?>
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
                            <a href="contacts.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancel</a>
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
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            $('#to').select2({
                placeholder: "Select recipients",
                allowClear: true,
                width: '100%'
            });
            document.querySelector('.menu-toggle').addEventListener('click', () => {
                document.querySelector('.sidebar').classList.toggle('active');
                document.querySelector('main').classList.toggle('active');
            });
        });
    </script>
</body>
</html>