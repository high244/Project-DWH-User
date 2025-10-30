<?php
require_once 'db_connection.php';

$announcementId = $_GET['id'] ?? null;
$announcement = null;
$successMessage = null;

if ($announcementId) {
    try {
        $query = "SELECT * FROM announcements WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $announcementId, PDO::PARAM_INT);
        $stmt->execute();
        $announcement = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $text = $_POST['text'] ?? '';

    try {
        $query = "UPDATE announcements SET title = :title, text = :text WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':text', $text, PDO::PARAM_STR);
        $stmt->bindParam(':id', $announcementId, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: manage_information.php?success=edit");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Announcement</h2>
        <?php if ($announcement): ?>
            <form action="edit_announcement.php?id=<?php echo $announcement['id']; ?>" method="POST">
                <div class="mb-3">
                    <label for="announcementTitle" class="form-label">Announcement Title</label>
                    <input type="text" class="form-control" id="announcementTitle" name="title"
                        value="<?php echo htmlspecialchars($announcement['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="announcementText" class="form-label">Announcement Text</label>
                    <textarea class="form-control" id="announcementText" name="text" rows="5"
                        required><?php echo htmlspecialchars($announcement['text']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">
                <p>Announcement not found. Please try again.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>