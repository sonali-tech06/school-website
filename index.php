<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Army Public School</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    

<header>
    <h1>Army Public School</h1>
    <nav>
        <a href="#about">About Us</a>
        <a href="#achievements">Achievements</a>
        <a href="#faculty">Faculty</a>
        <a href="#facilities">Facilities</a>
        <a href="#gallery">Gallery</a>

        <?php
        if (isset($_SESSION['user'])) {
            echo "<a href='logout.php'>Logout</a>";
        } else {
            echo "<a href='login.php'>Login</a>";
        }
        ?>
    </nav>
</header>

<section id="about">
    <h2>About Us</h2>
    <p>Army Public School focuses on discipline, education, and moral values.</p>
</section>
<div class="container">
    <div class="card">
        <h2>School Building</h2>
        <img src="https://t4.ftcdn.net/jpg/15/12/04/11/360_F_1512041110_c0NFJDcHLmUJiwfDowzcKUgsPALmbjdD.jpg"
             alt="School Building">
        <p>This is the main school building.</p>
    </div>


<section id="achievements">
    <h2>Achievements</h2>
    <ul>
        <li>100% Board Results</li>
        <li>Best School Award</li>
        <li>Sports Champions</li>
    </ul>
</section>

<section id="faculty">
    <h2>Our Faculty</h2>
    <p>Our teachers are highly qualified and experienced.</p>
</section>

<section id="facilities">
    <h2>Facilities</h2>
    <ul>
        <li>Smart Classrooms</li>
        <li>Science & Computer Labs</li>
        <li>Library</li>
        <li>Sports Ground</li>
    </ul>
</section>

<section id="gallery">
    <h2>Gallery</h2>
    <img src="https://t4.ftcdn.net/jpg/15/12/04/11/360_F_1512041110_c0NFJDcHLmUJiwfDowzcKUgsPALmbjdD.jpg" alt="School" width="250">
    <img src="images/classroom.jpg" alt="Classroom" width="250">
    <img src="images/playground.jpg" alt="Playground" width="250">
</section>

<script src="js/script.js"></script>
</body>
</html>
