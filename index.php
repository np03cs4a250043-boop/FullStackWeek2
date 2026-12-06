    <?php

        // function formatDuration($weeks) {
        //   return $weeks === 1 ? "1 week" : $weeks . " weeks";
        // }

        // function getCoursesByLevel($courses, $level) {
        //   return array_filter($courses, fn($course) => $course["category"]["level"] === $level);
        // }

        // function getCourseSummaries($courses) {
        //   return array_map(
        //     fn($course) => $course["title"] . " (" . formatDuration($course["category"]["length"]) . ")",
        //     $courses
        //   );
        // }

        // function getTotalWeeks($courses) {
        //   return array_reduce(
        //     $courses,
        //     fn($total, $course) => $total + (int) $course["category"]["length"],
        //     0
        //   );
        // }

        require_once 'functions.php';
        require_once 'functions.php';


        $resources = [
            [
                "title" => "Study Materials",
                "description" => "Access useful notes, textbooks and learning guides.",
                "image" => "https://images.pexels.com/photos/256541/pexels-photo-256541.jpeg",
                "alt" => "materials",
                "category" => ["level" => "Beginner",
                "length" => 4],

            ],
            [
                "title" => "Online Courses",
                "description" => "Learn new skills through online educational courses.",
                "image" => "https://images.pexels.com/photos/4145190/pexels-photo-4145190.jpeg",
                "alt" =>"online course",
                "category" =>["level" => "Intermidate",
                "length" => 6],
            ],
            [
                "title" => "Programming",
                "description" => "Improve your coding skills and explore technology.",
                "image" => "https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg",
                "alt" =>"coding",
                "category" =>["level" => "Advanced",
                "length" => 8],
            ]
            ];

            // $beginnerCourses = array_filter(
            //     $resources,
            //     fn($course) => $course["category"]["level"] === "Beginner"
            // );

            // $intermeddiate_Courses = array_filter(
            //     $resources,
            //     fn($course) => $course["category"]["level"] === "Intermidate"
            // );


            // $courseSummaries = array_map(
            //   fn($course) => $course["title"] . " (" . $course["category"]["length"] . " Weeks" . ")",
            //   $resources
            // );

            // $totalWeeks = array_reduce(
            //   $resources,
            //   fn($total, $course) => $total + (int) $course["category"]["length"],
            //   0
            // );

            $beginnerCourses = getCoursesByLevel($resources, "Beginner");
            $intermeddiate_Courses = getCoursesByLevel($resources, "Intermidate");
            $courseSummaries = getCourseSummaries($resources);
            $totalWeeks = getTotalWeeks($resources);


    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="index.css">
        <title>Student learning Platform</title>
    </head>
    <body>
        <header>
            <h1>5AM StudyHub Group</h1>
        </header>

        <nav class="nav">
            <div class="nav-logo">
                <img src="https://images.pexels.com/photos/38941226/pexels-photo-38941226.jpeg" alt="logo" height="100px" >
            </div>
            <div class = "nav-bar">
                <a href="#Home">Home</a>
                <a href="#Course">Course</a>
                <a href="#Contacts">Contacts</a>
                <a href="#About">About</a>
            </div>
        </nav>

        <main>
            <section id="Home">
                <article class="hero-main">
                    <h2>
                    Hello Everyone,<br>This is 5AM StudyHub
                    </h2>
                    <article class="hero-text">
                        and in this study group all we do is study. <br>
                        While they're are out partying btw <br>
                        Huss Huss Huss
                    </article>
                    <button class="apply-online-button">Apply Online</button>
                </article>
                <div class="Img-Hero">
                    <img src="https://images.pexels.com/photos/11792276/pexels-photo-11792276.jpeg" height="200px">
                </div>
            </section>

            <section id="Course">
                <img src="https://images.pexels.com/photos/5912280/pexels-photo-5912280.jpeg" alt="Course"
                height="100px">
                <div class="course-text">
                    <article class="course-title">Course</article>
                    <div class="course-list">
                        <ul>
                            <li>Science</li>
                            <li>Maths</li>
                            <li>Management</li>
                        </ul>
                    </div>
                </div>
            </section>

            <section id="Contacts">
            <h2>Contacts</h2>
            <p>Get in touch with 5AM StudyHub.</p>
            <p>Email: 5amstudyhub@gmail.com</p>
            <p>Phone: +977-0147690</p>
        </section>

        <section id="About">
            <h2>About Us</h2>
            <p>
                Welcome to 5AM StudyHub Group!
                We are a student learning community where
                students come together to learn, share knowledge
                and help each other grow.
            </p>
            <p>Study together, grow together!</p>
        </section>

<section id="Resources" class="resources-section">

    <h2>Learning Resources</h2>
    <p>Explore useful materials to improve your knowledge and skills.</p>

    <div class="learning-layout">

        <div class="resource-main">

            <div class="resource-grid">

                <?php foreach ($beginnerCourses as $resource): ?>
                      <article class="resource-card">
                        <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
                        <h3><?= $resource["title"] ?></h3>
                        <p><?= $resource["description"] ?></p>
                      </article>
                    <?php endforeach; ?>

<!--                     <?php foreach ($intermeddiate_Courses as $resource): ?>
                      <article class="resource-card">
                        <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
                        <h3><?= $resource["title"] ?></h3>
                        <p><?= $resource["description"] ?></p>
                      </article>
                    <?php endforeach; ?> -->

                    <!-- 3.2 -->

                    <h2>Course at a Glance</h2>
                        <ul>
                            <?php foreach ($courseSummaries as $summary): ?>
                                <li><?= $summary ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <h2>Total Study Time</h2>

                    <!-- 3.3 -->
                        <p>Total study time: <?= $totalWeeks ?> weeks</p>
            </div>

        </div>

        <aside class="study-sidebar">

            <h3>Study Tips</h3>

            <ul>
                <li>Wake up early.</li>
                <li>Make a daily study plan.</li>
                <li>Avoid distractions.</li>
                <li>Take regular breaks.</li>
                <li>Practice every day.</li>
            </ul>

            <h3>Announcements</h3>
            <p>Welcome to our 5AM StudyHub learning community!</p>

            <h3>Useful Websites</h3>
            <ul>
                <li><a>W3Schools</a></li>
                <li><a>GeeksforGeeks</a></li>
                <li><a>Khan Academy</a></li>
            </ul>

        </aside>

    </div>

</section>

<section id="Multimedia" class="multimedia-section">

    <h2>Multimedia Learning</h2>
    <p>Learn through videos and audio resources.</p>

    <div class="media-container">

        <article class="media-card">

            <h3>Learning Video</h3>

            <video controls width="100%">
                <source src="Videos/study-video.mp4" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>

            <p>Watch educational videos to improve your understanding.</p>

        </article>


        <article class="media-card">

            <h3>Learning Audio</h3>

            <audio controls>
                <source src="Audio/study-audio.mp3" type="audio/mpeg">
                Your browser does not support HTML5 audio.
            </audio>

            <p>Listen to educational audio while studying.</p>

        </article>

    </div>

</section>

        </main>

        <footer>
            5AM STUDY GROUP
        </footer>
    </body>
    </html>