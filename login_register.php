<?php
require('connection.php');

session_start();


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendmail($email, $v_code) {

    // Load PHPMailer files
    require("PHPMailer/PHPMailer.php");
    require("PHPMailer/SMTP.php");
    require("PHPMailer/Exception.php");

    $mail = new PHPMailer(true);

    try {

        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // IMPORTANT: Use Gmail APP PASSWORD here, NOT gmail password
        $mail->Username   = 'jkrobstar@gmail.com';
        $mail->Password   = 'rtdx gthl kadk xpir';  

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;  
        $mail->Port       = 587;

        // Enable debugging if needed
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;

        // Recipients
        $mail->setFrom('jkrobstar@gmail.com', 'Pradeep (Verification Bot)');
        $mail->addAddress($email);

        // Email Body
        $mail->isHTML(true);
        $mail->Subject = 'Verify your email - Registration Portal';
        $mail->Body = "
            <h2>Welcome to our Registration Portal!</h2>
            <p>Click the button below to verify your email.</p>

            <a href='http://localhost/registration_portal/verify.php?email=$email&v_code=$v_code'
               style='padding:10px 15px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;'>
               Verify Email
            </a>

            <p>If the button doesn’t work, open this link:</p>
            <p>http://localhost/registration_portal/verify.php?email=$email&v_code=$v_code</p>
        ";

        // Send
        return $mail->send();

    } catch (Exception $e) {

        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}

//login section--------------------------------------------------


if (isset($_POST['login'])) {

    $query = "SELECT * FROM registered_user
              WHERE email = '{$_POST['email_username']}'
              OR username = '{$_POST['email_username']}'";

    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) == 1) {

        $result_fetch = mysqli_fetch_assoc($result);

        if (password_verify($_POST["password"], $result_fetch["password"])) {

            // SET SESSION
            $_SESSION['logged_in'] = true;
            $_SESSION['username']  = $result_fetch['username'];

            // REDIRECT TO USER PORTAL
            header("Location: login.php");
            exit();
        }else{
          
            echo "
            <script>
            alert('Password incorrect');
            window.location.href='login.php';
            </script>
            ";
            exit();
        }
    }else{
        echo "
        <script>
        alert('User not found');
        window.location.href='login.php';
        </script>
        ";
        exit();
    }
}

// REGISTRATION CODE------------------------------------------------
if (isset($_POST["register"])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    
    $user_exist_query = "SELECT * FROM registered_user WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($con, $user_exist_query);

    // If any user has already taken username or email
    if (mysqli_num_rows($result) > 0) {
        $result_fetch = mysqli_fetch_assoc($result);

        if ($result_fetch["username"] == $_POST["username"]) {
            echo "<script>
                alert('{$result_fetch['username']} - username already exists'); 
                window.location.href='login.php';
            </script>";
        } else { 
            echo "<script>
                alert('{$result_fetch['email']} - email already exists'); 
                window.location.href='login.php';
            </script>";
        }
    } else {
        // Hash password
        $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

  // Generate verification code
        $v_code = bin2hex(random_bytes(16));

        $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
        
      

        // Insert new user
        $query = "INSERT INTO registered_user
          (full_name, username, email, password, verification_code, is_verified)
          VALUES
          ('$full_name', '$username', '$email', '$password', '$v_code', 0)";
            
      

       
       if(mysqli_query($con,$query) && sendmail($_POST['email'],$v_code) ) {
            echo "
            <script>
            alert('Registration successful');
            window.location.href='login.php';
            </script>
            ";
            
        }

        else {

            echo "
            <script>
            alert('server down');
            window.location.href='login.php';
            </script>
            ";
            exit();
        }
    }
}
?>