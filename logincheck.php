<?php
    // load the user data
    $users = require('userdata.php');

    if (isset($_POST["UID"]) && isset($_POST["PWD"])) {
        $UID = $_POST["UID"];
        $PWD = $_POST["PWD"];

        if (isset($users[$UID]) && $users[$UID] === $PWD) {
            header("Location: form.php");
            exit();
        } else {
            echo "Login FAIL. Invalid username or password. Returning to login page...";
            header("Refresh:3; url=login.php");
            exit();
        }
    } else {
        header("Location: login.php");
        exit();
    }
?>