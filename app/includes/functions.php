<?php

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function is_logged_in() {
    return isset($_SESSION["user_id"]);
}

function is_admin() {
    return isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin";
}

function is_employee() {
    return isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "employee";
}

function tgl_skrg_dt(string $timezone = 'Asia/Jakarta'): DateTime {
    $tz   = new DateTimeZone($timezone);
    $now  = new DateTime('now', $tz);

    // Clone untuk amankan objek asli saat diubah
    $result = clone $now;

    if ((int)$now->format('H') < 6) {
        // Kurangi 1 hari jika masih dini hari
        $result->modify('-1 day');
    }

    return $result; // Bisa diformat belakangan
}

?>

