
 <?php
    require_once "dbuser.php";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $confirm_password = htmlspecialchars($_POST['confirm_password']);
        $picSource = htmlspecialchars($_POST['propic']);

        if ($password !== $confirm_password) {
            header("location:signup.html?error=1");
        } else {
            $check_sql = "SELECT * FROM user_info WHERE email='$email'";
            $check_result = $conn->query($check_sql);
            
            if ($check_result->num_rows > 0) {
                     header("location:signup.html?error=2");
            } else {
                $insert_sql = "INSERT INTO user_info (email, password, aid, propic) VALUES ('$email', '$password','[]','$picSource')";
                if ($conn->query($insert_sql) === TRUE) {
                    header("location:userlog.html?success=1");
                } else {
                    echo "<p>Error: " . $insert_sql . "<br>" . $conn->error . "</p>";
                }
            }
        }
    }
    $conn->close();
    ?>