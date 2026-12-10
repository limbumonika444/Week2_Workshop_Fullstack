<?php
require_once 'functions.php';
$featuredCourses = [
  [
    "title" => "HTML Basics",
    "description" => "Page structure and tags.",
    "image" => "Images/Coding.png",
    "alt" => "HTML code on a screen",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "CSS Layout",
    "description" => "Flexbox, Grid, and mobile view.",
    "image" => "Images/Library.jpg",
    "alt" => "Bookshelves in a library",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
  ],
  [
    "title" => "Study Skills",
    "description" => "Learn how to plan and revise well.",
    "image" => "Images/Student.jpg",
    "alt" => "Student studying",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ],
  [
    "title" => "Responsive Design",
    "description" => "Make pages work on every screen.",
    "image" => "Images/Coding.png",
    "alt" => "Code for a responsive page",
    "category" => ["Level" => "Advanced", "Length" => "4 weeks"]
  ]
];


$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Learning Hub</title>
  <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

  <header>
    <h1>Student Learning Hub</h1>
    <nav>
      <ul>
        <li><a href="#modules">Modules</a></li>
        <li><a href="#beginner">Beginner</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#tips">Tips</a></li>
      </ul>
    </nav>
  </header>

  <div class="layout">
    <main>

      <section id="modules">
        <h2>Learning Modules</h2>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?> | <?= $course["category"]["Length"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
       <p>Total study time: <?= $totalWeeks ?> weeks</p>
      </section>

      <section id="media">
        <h2>Media Examples</h2>
        <figure>
          <img src="Images/Student.jpg" alt="Student studying">
          <figcaption>Figure 1: A student studying.</figcaption>
        </figure>

        <video controls width="280">
          <source src="Media/1395943-hd_1920_1080_30fps.mp4" type="video/mp4">
          Your browser does not support video.
        </video>

        <audio controls>
          <source src="Media/study_audio.mp3" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
      </section>

      <section id="tips">
        <h2>Study Checklist</h2>
        <ul>
          <li>Save files with Ctrl + S</li>
          <li>Check page in browser</li>
        </ul>
      </section>

    </main>

    <aside>
      <h2>Notice</h2>
      <p>Week 2 workshop: PHP arrays and functions.</p>
      <a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Reference</a>
    </aside>
  </div>

  <footer>
    <p>Student Learning Hub</p>
  </footer>

</body>
</html>