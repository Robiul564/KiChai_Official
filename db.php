<?php

function kichay_get_db_connection()
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    $host = getenv("DB_HOST") ?: "mysql-3e3e68fc-bscse-5a1b.c.aivencloud.com";
    $user = getenv("DB_USER") ?: "avnadmin";
    $pass = getenv("DB_PASS") ?: "";
    $name = getenv("DB_NAME") ?: "defaultdb";
    $port = (int) (getenv("DB_PORT") ?: "26270");
    $sslMode = strtoupper(getenv("DB_SSL_MODE") ?: "REQUIRED");
    $sslVerify = getenv("DB_SSL_VERIFY");
    $sslVerify = $sslVerify === false ? "1" : $sslVerify;

    $mysqli = mysqli_init();

    if ($mysqli === false) {
        die("Database initialization failed.");
    }

    $clientFlags = 0;

    if ($sslMode !== "DISABLED") {
        $caPath = getenv("DB_SSL_CA_PATH") ?: "";
        $caBase64 = getenv("DB_SSL_CA_BASE64") ?: "";

        if ($caPath === "" && $caBase64 !== "") {
            $decodedCa = base64_decode($caBase64, true);
            if ($decodedCa !== false && $decodedCa !== "") {
                $tmpCaPath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . "aiven-ca.pem";
                file_put_contents($tmpCaPath, $decodedCa);
                $caPath = $tmpCaPath;
            }
        }

        if ($caPath !== "") {
            mysqli_ssl_set($mysqli, null, null, $caPath, null, null);
        }

        $clientFlags = MYSQLI_CLIENT_SSL;

        if ($sslVerify === "0" && defined("MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT")) {
            $clientFlags |= MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT;
        }
    }

    $connected = mysqli_real_connect($mysqli, $host, $user, $pass, $name, $port, null, $clientFlags);

    if ($connected === false) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    mysqli_set_charset($mysqli, "utf8mb4");

    $conn = $mysqli;
    return $conn;
}
