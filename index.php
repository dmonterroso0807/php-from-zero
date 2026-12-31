<?php
// It begins with <?php
    // Variables are placed with $
    $name = "Diego";
    $hours = 2;
    $nota = random_int(1, 100); // random number

    // "echo" displays
    echo "Hello, my name is $name <br>";

    if ($hours > 1) {
        // <br> it must go inside the "echo"
        echo "Today I studied enough PHP. <br>";
    } else {
        echo "I need more practice. <br>";
    }

    if ($nota >= 61) {
        echo "Approved";
    } else {
        echo "Reproved";
    }
?>