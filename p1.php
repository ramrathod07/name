<?php
// Check if 'num' is passed in the URL
if (isset($_GET['num'])) {
    $number = $_GET['num'];

    // Store number in cookie (valid for 1 hour)
    setcookie("myNumber", $number, time() + 3600, "/");

    echo "Number stored in cookie successfully!<br>";
    echo "Value: " . htmlspecialchars($number);
} else {
    echo "Please provide a number in the link. Example: ?num=25";
}

// Check if cookie already exists
if (isset($_COOKIE['myNumber'])) {
    echo "<br>Stored cookie value: " . htmlspecialchars($_COOKIE['myNumber']);
}
?>