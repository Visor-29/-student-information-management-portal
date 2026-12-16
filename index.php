
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zenith University | Computer Science</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php include "includes/header.php"; ?>

    <section class="hero">
        <h1>Welcome to Zenith University</h1>

        <p>
            Department of Computer Science.
            Empowering students through innovation,
            technology and academic excellence.
        </p>

        <a href="register.php" class="button">Register as a Student</a>
        <a href="student_login.php" class="button">Student Login</a>
    </section>

    <section class="container" id="about">
        <h2 class="section-title">About Our Department</h2>

        <div class="about">
            <p>
                The Department of Computer Science at Zenith University
                is dedicated to providing quality education in computing,
                software development, information security and research.
            </p>
            <p>
                Our programmes prepare students with the knowledge
                and practical skills required to solve modern
                technological challenges.
            </p>
        </div>
    </section>

    <section class="container" id="programmes">
        <h2 class="section-title">Our Academic Programmes</h2>

        <div class="programme-grid">

            <div class="programme-card">
                <h3>PhD in Computer Science</h3>
                <p>Postgraduate Programme</p>
            </div>

            <div class="programme-card">
                <h3>MSc in Computer Science</h3>
                <p>Postgraduate Programme</p>
            </div>

            <div class="programme-card">
                <h3>BSc in Computer Science</h3>
                <p>Undergraduate Programme</p>
            </div>

            <div class="programme-card">
                <h3>BSc in Computer Security and Forensics</h3>
                <p>Undergraduate Programme</p>
            </div>

        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Zenith University</p>
        <p>Department of Computer Science</p>
    </footer>

</body>
</html>
