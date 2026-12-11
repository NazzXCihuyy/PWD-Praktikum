<?php
function getConnection()
{
    $host = "localhost";
    $db   = "perpustakaan";
    $user = "root";
    $pass = "";

    function __construct()
        {
            $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            if ($this->mysqli->connect_errno) {
                echo "Failed to connect to MySQL: " . $this->mysqli->connect_error;
            }
        }
}
