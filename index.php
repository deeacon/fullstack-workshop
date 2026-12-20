<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT c.CourseID, c.CourseName, c.Description,
            cat.CategoryName, c.ThumbnailFile
     FROM Course c
     INNER JOIN Category cat ON c.CategoryID = cat.CategoryID
     ORDER BY c.CourseID DESC'
);
$stmt->execute();
$courses = $stmt->fetchAll();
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
        <a href="#home">Home</a>
        <a href="#instruments">Instruments</a>
        <a href="#how">How it works</a>
        <a href="#contact">Contact</a>
      </nav>
    </header>
 
    <main>
      <div class="main-container" id="home">
        <div class="video-box">
          <video src="instrumental.mp4" controls></video>
        </div>
 
        <div class="text1">
          <h1>Learn an instrument at your own pace.</h1>
          <p>
            Diggaj has short lessons in rosin for piano, guitar, violin and drums. Pick
            one, practice ten minutes a day, and play your first song this week.
          </p>
        </div>
      </div>
 
      <section class="section" id="instruments">
        <h2>Courses</h2>
        <p class="sub">Pick one to start with.</p>

        <?php if (!$courses): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="cards">
          <?php foreach ($courses as $row): ?>
            <article class="card">
              <?php if (!empty($row['ThumbnailFile'])): ?>
                <img src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                     alt="<?= htmlspecialchars($row['CourseName']) ?>" class="card-img">
              <?php else: ?>
                <img src="images/placeholder.jpg" alt="" class="card-img">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['CourseName']) ?></h3>
              <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>
              <span class="tag"><?= htmlspecialchars($row['CategoryName']) ?></span>
              <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
 
      <section class="section" id="sample">
        <h2>Hear a sample</h2>
        <p class="sub">This is what you will be playing after your first week.</p>
 
        <div class="audio-box">
          <audio src="piano.mp3" controls></audio>
        </div>
      </section>
 
      <section class="section dark" id="how">
        <h2>How it works</h2>
        <p class="sub">Every lesson has three parts.</p>
 
        <div class="cards">
          <div class="card2">
            <h3>1. Watch</h3>
            <p>A short video shows one new thing.</p>
          </div>
          <div class="card2">
            <h3>2. Play</h3>
            <p>Practice it slowly on your instrument.</p>
          </div>
          <div class="card2">
            <h3>3. Check</h3>
            <p>Record and see what to fix.</p>
          </div>
        </div>
      </section>
    </main>
 
    <footer class="footer" id="contact">
      <div class="logo">rosin.</div>
      <p>contact@rosin.com</p>
      <p class="copyright">&copy;Rosin</p>
    </footer>
  </body>
</html>