<?php
require("connection.php");

if (isset($_GET['email']) && isset($_GET['v_code'])) {

    $email  = $_GET['email'];
    $v_code = $_GET['v_code'];

    // Check if user exists with matching verification code
    $query = "SELECT * FROM registered_user 
              WHERE email = '$email' 
              AND verification_code = '$v_code' 
              AND is_verified = 0";

    $result = mysqli_query($con, $query);

    if ($result) {

        if (mysqli_num_rows($result) == 1) {

            // update verification status
            $update = "UPDATE registered_user 
                       SET is_verified = 1 
                       WHERE email = '$email'";

            if (mysqli_query($con, $update)) {

                echo "
                <script>
                alert('Email verified successfully! You can now login.');
                window.location.href='login.php';
                </script>
                ";

            } else {
                echo "
                <script>
                alert('Error updating verification status.');
                window.location.href='login.php';
                </script>
                ";
            }

        } else {
            echo "
            <script>
            alert('Invalid or already verified verification link.');
            window.location.href='login.php';
            </script>
            ";
        }

    } else {
        echo "
        <script>
        alert('Cannot run verification query.');
        window.location.href='login.php';
        </script>
        ";
    }

} else {
    echo "
    <script>
    alert('Invalid approach. No verification data found.');
    window.location.href='login.php';
    </script>
    ";
}
?>
