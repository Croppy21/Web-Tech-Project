<?php
    session_start();
    include 'settings.php';

    function clean_input($data, $conn) {
		$data = trim($data);
        $data = mysqli_real_escape_string($conn, $data);
    return $data;
    }

    $error = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $conn = mysqli_connect($host, $user, $pwd, $sql_db);
        if(!$conn){
            error_log("Database connection failed: " . mysqli_connect_error());
            die("Something went wrong! Try again later.");
        }

        unset($_SESSION['manager_id']);
        $email = clean_input($_POST['email'], $conn);
		$password = $_POST['password'];

		$stmt = $conn->prepare("SELECT * FROM managers WHERE email = ?");
		$stmt->bind_param("s", $email);
		$stmt->execute();
		$result = $stmt->get_result();

		if (!$result) {
			$error = "Incorrect email or password";
		} else {
			$user = mysqli_fetch_assoc($result);
			$error = "EMAIL: " . $user['email'];
			if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
				$_SESSION['manager_id'] = $user['manager_id'];
                unset($_SESSION['failed_attempts']);
				header('Location:manage.php');
				mysqli_close($conn);
				exit;
			} else {
				$error = "Incorrect email or password";
			}
		}
	

        if ($error != "") {
            $_SESSION['login_error'] = $error;
            $_SESSION['failed_attempts'] ++;
            header('Location:login.php');
            mysqli_close($conn);
            exit;
        }
    } else {
        header('Location:login.php');
        exit;
    }
?>