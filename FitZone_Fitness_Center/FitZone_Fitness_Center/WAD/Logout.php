<?php
    session_start();
    session_destroy(); // stops the entire session
    header("Location: index.php");
?>