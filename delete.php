<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// 1. Get the course id from the link (delete.php?id=5)
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// 2. Load the course so we can show its name
$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, ThumbnailFile FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
    exit('Record not found.');
}

// 3. Only delete when the "Yes, delete" button is pressed (POST)
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Course WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted. It may still be in use.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rosin</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header class="nav">
      <div class="logo">rosin.</div>
      <nav class="nav-item">
        <a href="index.php">Home</a>
        <a href="index.php#instruments">Courses</a>
        <a href="add.php">Add course</a>
        <a href="index.php#how">How it works</a>
      </nav>
    </header>

    <main>
      <section class="section">
        <h2>Delete course</h2>

        <?php if ($error): ?>
          <p class="errors"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
          <strong><?= htmlspecialchars($course['CourseName']) ?></strong>?</p>

        <form method="post">
          <button type="submit">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>

    <footer class="footer" id="contact">
      <div class="logo">rosin.</div>
      <p>contact@rosin.com</p>
      <p class="copyright">&copy;Rosin</p>
    </footer>
  </body>
</html>