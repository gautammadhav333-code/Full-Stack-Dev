<?php
require_once 'functions.php';
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and basic website development.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Computer and programming study",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Data Science",
        "description" => "Understand data analysis and basic statistics.",
        "image" => "https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600",
        "alt" => "Data analysis on a computer",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Computer Science",
        "description" => "Explore computer systems and programming concepts.",
        "image" => "https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=600",
        "alt" => "Student studying online",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "title" => "PHP Programming",
        "description" => "Learn server-side programming using PHP.",
        "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=600",
        "alt" => "Programming code on a computer screen",
        "category" => [
            "Level" => "Advanced",
            "Length" => "1 week"
        ]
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
    <title>EduHub - Student Learning Platform</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>

    <!-- Header -->
    <header>
        <h1>EduHub</h1>
        <p>Your Learning Journey Starts Here</p>
    </header>

    <!-- Navigation -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner Courses</a>
        <a href="#resources">Resources</a>
        <a href="#tutorials">Tutorials</a>
        <a href="#contact">Contact</a>
    </nav>

    <!-- Main Layout -->
    <main id="home">

        <div class="content">

            <!-- Welcome Section -->
            <section class="welcome">
                <h2>Welcome to EduHub</h2>
                <p>
                    EduHub is a student learning platform where students
                    can find courses, study materials, tutorials and
                    educational resources in one place.
                </p>
            </section>

            <!-- Courses Section -->
            <section id="courses">
                <h2>Popular Courses</h2>

                <div class="course-container">

                    <?php foreach ($featuredCourses as $course): ?>

                        <article class="course-card">
                            <figure>
                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >
                                <figcaption>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </figcaption>
                            </figure>

                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>Level: <?= htmlspecialchars($course["category"]["Level"]) ?></p>
                            <p>Duration: <?= htmlspecialchars($course["category"]["Length"]) ?></p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- Beginner Courses Section -->
            <section id="beginner">
                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">
                            <figure>
                                <img
                                    src="<?= htmlspecialchars($course["image"]) ?>"
                                    alt="<?= htmlspecialchars($course["alt"]) ?>"
                                >
                                <figcaption>
                                    <?= htmlspecialchars($course["title"]) ?>
                                </figcaption>
                            </figure>

                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <p>
                                Duration:
                                <?= formatDuration((int) $course["category"]["Length"]) ?>
                            </p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- Course at a Glance Section -->
            <section id="course-summary">
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <!-- Total Study Time Section -->
            <section id="total-study-time">
                <h2>Total Study Time</h2>
                <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
            </section>

            <!-- Resources Section -->
            <section id="resources">
                <h2>Study Resources</h2>

                <article>
                    <h3>Available Learning Materials</h3>
                    <ul>
                        <li>HTML and CSS Notes</li>
                        <li>Programming E-books</li>
                        <li>Computer Science PDFs</li>
                        <li>Online Practice Exercises</li>
                    </ul>
                </article>
            </section>

            <!-- Tutorials Section -->
            <section id="tutorials">
                <h2>Video Tutorial</h2>

                <article>
                    <p>Watch this video to learn the basics of HTML.</p>

                    <video controls width="100%">
                        <source src="https://www.w3schools.com/html/mov_bbb.mp4"
                                type="video/mp4">
                        Your browser does not support video.
                    </video>
                </article>

                <h2>Audio Learning</h2>

                <article>
                    <p>Listen to this sample audio lesson.</p>

                    <audio controls>
                        <source src="https://www.w3schools.com/html/horse.mp3"
                                type="audio/mpeg">
                        Your browser does not support audio.
                    </audio>
                </article>
            </section>

        </div>

        <!-- Sidebar -->
        <aside>
            <h2>Announcements</h2>
            <ul>
                <li>New HTML course is available.</li>
                <li>CSS practice materials added.</li>
                <li>Weekly study session every Friday.</li>
            </ul>

            <h2>Study Tips</h2>
            <ol>
                <li>Study every day.</li>
                <li>Practice coding regularly.</li>
                <li>Take short breaks.</li>
                <li>Revise your notes.</li>
            </ol>

            <h2>Useful Links</h2>
            <ul>
                <li>
                    <a href="https://www.w3schools.com/" target="_blank">
                        W3Schools
                    </a>
                </li>
                <li>
                    <a href="https://developer.mozilla.org/" target="_blank">
                        MDN Web Docs
                    </a>
                </li>
                <li>
                    <a href="https://www.freecodecamp.org/" target="_blank">
                        freeCodeCamp
                    </a>
                </li>
            </ul>
        </aside>

    </main>

    <!-- Footer -->
    <footer id="contact">
        <h3>EduHub - Student Learning Platform</h3>
        <p>Learn Today, Lead Tomorrow.</p>
        <p>Email: eduhub@example.com</p>
        <p>&copy; 2026 EduHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
