<?php
session_start();
include "db.php";

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];
            header("Location: index.html");
            exit();
        } else {
            // Wrong password
            echo '
            <div style="
                max-width: 600px;
                margin: 150px auto;
                padding: 35px;
                border-radius: 20px;
                background-color: #ffffff;
                color: #1b1818;
                font-weight: bold;
                font-size: 22px;
                text-align: center;
                box-shadow: 0 8px 20px rgba(0,0,0,0.25);
            ">
                 You Entered wrong Password!<br><br>
                <a href="login.html" style="
                    display: inline-block;
                    text-decoration: none;
                    padding: 12px 25px;
                    background-color: #7b838f;
                    color: white;
                    border-radius: 8px;
                    font-weight: bold;
                    font-size: 18px;
                ">Try Again</a>
            </div>';
        }
    } else {
        // User not found
        echo '
        <div style="
            max-width: 600px;
            margin: 150px auto;
            padding: 35px;
            border-radius: 20px;
            background-color: #ffffff;
            color: #110f0f;
            font-weight: bold;
            font-size: 22px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        ">
                User Not Found!<br><br>
                Please Enter a Valid Username <br><br><br>
            <a href="login.html" style="
                display: inline-block;
                text-decoration: none;
                padding: 12px 25px;
                background-color: #0c0c0c;
                color: white;
                border-radius: 8px;
                font-weight: bold;
                font-size: 18px;
            ">Try Again</a>
            <br><br>
            <a href="register.html" style="
                display: inline-block;
                text-decoration: none;
                padding: 12px 25px;
                background-color: #60616e;
                color: white;
                border-radius: 8px;
                font-weight: bold;
                font-size: 18px;
            ">Register  </a>
        </div>';
    }
} else {
    echo '
    <div style="
        max-width: 600px;
        margin: 150px auto;
        padding: 35px;
        border-radius: 20px;
        background-color: #ffffff;
        color: #0c0c0c;
        font-weight: bold;
        font-size: 22px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    ">
         Please Login first before place order!<br><br>
        <a href="login.html" style="
            display: inline-block;
            text-decoration: none;
            padding: 12px 25px;
            background-color: #727a81;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            font-size: 18px;
        ">Go Back</a>
    </div>';
}
?>