<?php
setcookie("seen", "yes", ["expires" => time() + 3600]);

if (isset($_COOKIE["seen"])) {
    echo "Welcome back.";
} else {
    echo "First visit. Refresh the page.";
}
