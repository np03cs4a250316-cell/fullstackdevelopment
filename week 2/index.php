<?php
// Load the functions from the other file (only once)
require_once 'functions.php';

// DATA: all courses are stored in ONE array.
// Each course is its own small array with the same key names.
$featuredCourses = [
  [
    "title" => "Web Development",
    "description" => "Build responsive websites with HTML, CSS and JavaScript.",
    "image" => "image/web-dev.svg",
    "alt" => "Browser window with a webpage layout",
    "category" => ["Level" => "Beginner", "Length" => "8 weeks"],
    "link" => "#tutorials",
    "linkText" => "View tutorials"
  ],
  [
    "title" => "Data Science",
    "description" => "Learn to collect, clean and visualise data.",
    "image" => "image/data-science.svg",
    "alt" => "Bar chart with a rising trend line",
    "category" => ["Level" => "Intermediate", "Length" => "10 weeks"],
    "link" => "https://www.kaggle.com/learn",
    "linkText" => "Open Kaggle Learn"
  ],
  [
    "title" => "Mathematics",
    "description" => "Algebra, calculus and statistics explained step by step.",
    "image" => "image/mathematics.svg",
    "alt" => "Mathematical symbols including sigma, pi and an integral",
    "category" => ["Level" => "Beginner", "Length" => "12 weeks"],
    "link" => "https://www.khanacademy.org/math",
    "linkText" => "Open Khan Academy"
  ]
];

// FUNCTION CALLS
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lumen Study Hub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="site-header">
    <div class="brand">
      <span class="brand-mark" aria-hidden="true">L</span>
      <div>
        <h1>Lumen Study Hub</h1>
        <p class="tagline">Free learning resources for every student</p>
      </div>
    </div>

    <!-- ===== NAVIGATION (Flexbox) ===== -->
    <nav class="main-nav" aria-label="Main navigation">
      <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
        <li><a href="#announcements">Announcements</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <!-- ===== HERO ===== -->
  <section class="hero" id="home">
    <div class="hero-text">
      <h2>Study smarter with one place for all your learning materials</h2>
      <p>Browse courses, watch lessons, listen to focus music and download study notes. Everything is free and organised by subject.</p>
      <a class="btn" href="#courses">Browse courses</a>
      <a class="btn btn-outline" href="#media">Watch a lesson</a>
    </div>
    <figure class="hero-figure">
      <img src="image/hero.svg" alt="A laptop on a desk showing HTML and CSS code">
      <figcaption>Start with the basics: HTML and CSS.</figcaption>
    </figure>
  </section>

  <!-- ===== PAGE LAYOUT (Grid: main + sidebar) ===== -->
  <div class="page-layout">

    <main>

      <!-- Courses -->
      <section id="courses" class="content-section">
        <h2>Featured courses</h2>
        <p>Pick a subject and start learning at your own pace.</p>

        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul class="meta">
                  <li><?= $course["category"]["Length"] ?></li>
                  <li><?= $course["category"]["Level"] ?></li>
                </ul>
                <?php if (str_starts_with($course["link"], "http")): ?>
                  <a href="<?= $course["link"] ?>" target="_blank" rel="noopener"><?= $course["linkText"] ?></a>
                <?php else: ?>
                  <a href="<?= $course["link"] ?>"><?= $course["linkText"] ?></a>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>

          <!-- Digital Library stays as normal HTML -->
          <article class="card card-wide">
            <img src="image/library.svg" alt="Colourful books lined up on a shelf">
            <div class="card-body">
              <h3>Digital Library</h3>
              <p>Free e-books, lecture notes and past papers. Search by subject and download what you need for revision.</p>
              <ul class="meta">
                <li>500+ resources</li>
                <li>PDF downloads</li>
              </ul>
              <a href="https://www.gutenberg.org" target="_blank" rel="noopener">Browse free e-books</a>
            </div>
          </article>
        </div>
      </section>

      <!-- Beginner courses (array_filter) -->
      <section id="beginner" class="content-section">
        <h2>Beginner courses</h2>
        <p>New to this? Start here.</p>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <ul class="meta">
                  <li><?= $course["category"]["Length"] ?></li>
                  <li><?= $course["category"]["Level"] ?></li>
                </ul>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Course at a glance (array_map) + total (array_reduce) -->
      <section id="glance" class="content-section">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $line): ?>
            <li><?= $line ?></li>
          <?php endforeach; ?>
        </ul>
        <p><strong>Total study time: <?= formatDuration($totalWeeks) ?></strong></p>
      </section>

      <!-- Media -->
      <section id="media" class="content-section">
        <h2>Watch and listen</h2>
        <p>Short lessons and audio to help you focus.</p>

        <figure class="media-block">
          <video controls width="640" poster="image/hero.svg">
            <source src="media/intro.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <figcaption>Video: Welcome to Lumen Study Hub, a 6-second platform intro.</figcaption>
        </figure>

        <div class="media-block">
          <h3>Focus tone</h3>
          <p>Play this calm tone while you read or revise.</p>
          <audio controls>
            <source src="media/study-tone.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
        </div>
      </section>

      <!-- Tutorials -->
      <section id="tutorials" class="content-section">
        <h2>Web development tutorials</h2>
        <article class="tutorial">
          <h3>Module 1: HTML basics</h3>
          <p>Learn how to structure a page with headings, paragraphs, lists, links and images.</p>
          <ol>
            <li>Create your first <code>index.html</code> file</li>
            <li>Add semantic elements like <code>header</code> and <code>main</code></li>
            <li>Insert images with meaningful alt text</li>
            <li>Embed video and audio</li>
          </ol>
          <a href="https://developer.mozilla.org/en-US/docs/Learn_web_development" target="_blank" rel="noopener">Read on MDN</a>
        </article>

        <article class="tutorial">
          <h3>Module 2: CSS layout</h3>
          <p>Use Flexbox for rows and columns, and Grid for full page layouts.</p>
          <ul>
            <li>Flexbox: <code>flex-direction</code>, <code>justify-content</code>, <code>align-items</code>, <code>gap</code>, <code>flex-wrap</code></li>
            <li>Grid: <code>grid-template-columns</code>, <code>gap</code>, <code>grid-column</code></li>
            <li>Media queries for mobile, tablet and desktop</li>
          </ul>
          <a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank" rel="noopener">Grid guide</a>
        </article>
      </section>

      <!-- Announcements -->
      <section id="announcements" class="content-section">
        <h2>Announcements</h2>
        <article class="announcement">
          <h3>Mid-term revision week</h3>
          <p>Extra study sessions run from Monday to Friday in the library.</p>
        </article>
        <article class="announcement">
          <h3>New course: Data Science</h3>
          <p>Enrolment is now open. Modules 1 to 3 are available today.</p>
        </article>
      </section>

    </main>

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar" aria-label="Secondary information">
      <section class="widget">
        <h2>Quick links</h2>
        <ul>
          <li><a href="#courses">All courses</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="https://www.w3schools.com" target="_blank" rel="noopener">W3Schools</a></li>
          <li><a href="https://developer.mozilla.org" target="_blank" rel="noopener">MDN Web Docs</a></li>
        </ul>
      </section>

      <section class="widget">
        <h2>Study tips</h2>
        <ul>
          <li>Study in 25-minute blocks</li>
          <li>Take a 5-minute break</li>
          <li>Review notes the same day</li>
          <li>Teach a friend what you learned</li>
        </ul>
      </section>

      <section class="widget">
        <h2>Study groups</h2>
        <figure>
          <img src="image/study-group.svg" alt="Five students sitting around a table">
          <figcaption>Join a weekly group session.</figcaption>
        </figure>
      </section>
    </aside>

  </div>

  <!-- ===== FOOTER (Grid) ===== -->
  <footer class="site-footer" id="contact">
    <section>
      <h2>Lumen Study Hub</h2>
      <p>Built for students, by students.</p>
    </section>
    <section>
      <h2>Explore</h2>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#media">Media</a></li>
        <li><a href="#tutorials">Tutorials</a></li>
      </ul>
    </section>
    <section>
      <h2>Contact</h2>
      <p>Email: <a href="mailto:hello@lumenstudy.example">hello@lumenstudy.example</a></p>
      <p>Kathmandu, Nepal</p>
    </section>
    <p class="copyright">&copy; 2026 Lumen Study Hub. Week 2 Workshop project.</p>
  </footer>

</body>
</html>
