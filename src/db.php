<?php
// Opens the PostgreSQL connection as $conn. Must not print anything,
// because pages start their session after including this file.
$databaseUrl = getenv("DATABASE_URL");
$conn = $databaseUrl ? @pg_connect($databaseUrl) : false;

if (!$conn) {
    error_log($databaseUrl
        ? "Database connection failed. Check DATABASE_URL."
        : "DATABASE_URL is not set.");
    http_response_code(503);
    exit("The site is temporarily unavailable. Please try again later.");
}
