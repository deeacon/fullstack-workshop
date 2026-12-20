<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors        = [];
$code          = '';
$name          = '';
$description   = '';
$categoryId    = false;
$instructorId  = false;
$thumbnailFile = null; // Part 2 will set this when an image is uploaded

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Read what the user typed
    $code         = trim($_POST['code'] ?? '');
    $name         = trim($_POST['name'] ?? '');
    $description  = trim($_POST['description'] ?? '');
    $categoryId   = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
    $instructorId = filter_var($_POST['instructor_id'] ?? '', FILTER_VALIDATE_INT);

    // 2. Check it (validation)
    if ($code === '' || mb_strlen($code) > 20) {
        $errors[] = 'Course code is required (maximum 20 characters).';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Course WHERE CourseCode = :code');
        $check->execute(['code' => $code]);
        if ($check->fetchColumn()) {
            $errors[] = 'This course code is already used.';
        }
    }

    if ($name === '' || mb_strlen($name) > 150) {
        $errors[] = 'Course name is required (maximum 150 characters).';
    }

    if ($categoryId === false || $categoryId < 1) {
        $errors[] = 'Please choose a valid category.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Category WHERE CategoryID = :id');
        $check->execute(['id' => $categoryId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing category.';
        }
    }

    if ($instructorId === false || $instructorId < 1) {
        $errors[] = 'Please choose a valid instructor.';
    } else {
        $check = $pdo->prepare('SELECT COUNT(*) FROM Instructor WHERE InstructorID = :id');
        $check->execute(['id' => $instructorId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing instructor.';
        }
    }

    // 3. If there are no errors, save it and go back to the list
    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO Course (CourseCode, CourseName, Description, CategoryID, InstructorID, ThumbnailFile)
             VALUES (:code, :name, :description, :category, :instructor, :thumbnail)'
        );
        $stmt->execute([
            'code'        => $code,
            'name'        => $name,
            'description' => $description,
            'category'    => $categoryId,
            'instructor'  => $instructorId,
            'thumbnail'   => $thumbnailFile,
        ]);
        header('Location: index.php');
        exit;
    }
}

// The lists for the two dropdowns
$categories  = $pdo->query('SELECT CategoryID, CategoryName FROM Category ORDER BY CategoryName')->fetchAll();
$instructors = $pdo->query('SELECT InstructorID, FullName FROM Instructor ORDER BY FullName')->fetchAll();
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
        <h2>Add course</h2>

        <?php if ($errors): ?>
          <ul class="errors">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <form method="post" class="form">
          <label for="code">Course code</label>
          <input type="text" id="code" name="code" value="<?= htmlspecialchars($code) ?>">

          <label for="name">Course name</label>
          <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">

          <label for="description">Description</label>
          <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

          <label for="category_id">Category</label>
          <select id="category_id" name="category_id">
            <option value="">-- Choose a category --</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= (int) $c['CategoryID'] ?>"
                <?= (int) $c['CategoryID'] === $categoryId ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['CategoryName']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <label for="instructor_id">Instructor</label>
          <select id="instructor_id" name="instructor_id">
            <option value="">-- Choose an instructor --</option>
            <?php foreach ($instructors as $i): ?>
              <option value="<?= (int) $i['InstructorID'] ?>"
                <?= (int) $i['InstructorID'] === $instructorId ? 'selected' : '' ?>>
                <?= htmlspecialchars($i['FullName']) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button type="submit">Add course</button>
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