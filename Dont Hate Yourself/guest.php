<?php
session_start();

if (!isset($_SESSION["guest_id"])) {
    $_SESSION["guest_id"] = bin2hex(random_bytes(16));
    $_SESSION["is_guest"] = true;
}
