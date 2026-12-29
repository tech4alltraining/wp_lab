<?php
if (isset($_COOKIE["short"])) {
    echo "The cookie is still here.";
} else {
    setcookie("short", "yes", ["expires" => time() + 10]);
    echo "No cookie. A new one was sent, and it lasts 10 seconds.";
}
