<?php
// Report MySQLi errors as exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        $stmt->execute();

        echo "<script>
                alert('Signup successful!');
                window.location.href = 'login.html';
              </script>";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {
            // Duplicate email error
            echo "<script>
                    alert('Email already exists. Please login or use another email.');
                    window.location.href = 'signup.html';
                  </script>";
        } else {
            // Other SQL error
            echo "<script>
                    alert('Error: " . $e->getMessage() . "');
                    window.location.href = 'signup.html';
                  </script>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>
