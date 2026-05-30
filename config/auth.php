<?php
session_start();

function cekLogin() {

    if(!isset($_SESSION['login'])) {

        header("Location: ../auth/login.php");
        exit;

    }
}

function cekLevel($level) {

    if($_SESSION['id_level'] != $level) {

        echo "
        <script>
            alert('Akses ditolak!');
            window.location='../auth/login.php';
        </script>
        ";

        exit;
    }
}
?>