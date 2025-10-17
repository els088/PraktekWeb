<?php
session_start();
$username_valid = "elsaa";
$password_valid = "1244";

if (!isset($_POST['username']) || !isset($_POST['password'])){
    header("Location: index.html");
    exit;
}

$username = $_POST["username"];
$password = $_POST["password"];

if (($username == $username_valid) && ($password == $password_valid)){
    if(!isset($_SESSION['login_history'])){
        $_SESSION['login_history'] = [];
    }

    $_SESSION["login"]=[
        "username" => $username,
        "password" => $password,
        "login_at" => date("Y-m-d H:i:s")
    ];

    $_SESSION['login_history'][]=$_SESSION["login"];

    $login_count = count($_SESSION['login_history']);

    //jika benar
    echo "Selamat Datang : ". $username . ", anda sudah login sebanyak: " . $login_count . " kali";

    echo '<br>';

    echo "<a href='logout.php'>Logout</a>";

    echo '<pre>';
    foreach ($_SESSION['login_history'] as $entry) {
        var_dump($entry);
        echo '<br>';
    }
}else{
    //jika salah
    echo "username atau password salahh";
}


// <?php
// session_start();
// $username_valid = "elsaa";
// $password_valid = "1244";

// if (!isset($_POST['username']) || !isset($_POST['password'])){
//     header("Location: index.html");
//     exit;
// }

// $username = $_POST["username"];
// $password = $_POST["password"];

// if (($username == $username_valid) && ($password == $password_valid)){
//     $_SESSION["login"]=[
//         "username" => $username,
//         "password" => $password,
//         "login_at" => date("Y-m-d H:i:s")
//     ];

//     //jika benar
//     echo "Selamat Datang : ". $username . ", anda sudah login sebanyak: " . count($_SESSION["login"]) . " kali";
//     echo '<br>';

//     echo "<a href='logout.php'>Logout</a>";

//     echo '<pre>';
//     var_dump($_SESSION['login']);
// }else{

//     //jika salah
//     echo "username atau password salahh";
// }