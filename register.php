<?php
ob_start();
//Validation
$userErr = $emailErr = $passwordErr = $conpassErr = "";
$user = $email = $password = $conpass = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $valid = true;
  if (empty($_POST['user'])) {
    $userErr = "* Username required";
    $valid = false;
  } else {
    $user = test_input($_POST['user']);
    if (!preg_match('/^[0-9a-zA-Z]{3,20}$/',$user)) {
      $userErr = "* Invalid username format";
      $valid = false;
    }
  }
  if (empty($_POST['email'])) {
    $emailErr = "* Email required";
    $valid = false;
  } else {
    $email = test_input($_POST['email']);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "* Invalid email format";
      $valid = false;
    }
  }
  if (empty($_POST['password'])) {
    $passwordErr = "* Password required";
    $valid = false;
  } else {
    $password = test_input($_POST['password']);
    // at least one number, lowercase letter, uppercase letter, and six characters
    if (!preg_match('/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{6,}$/',$password)) {
      $passwordErr = "* Invalid password format";
      $valid = false;
    }
  }
  if ($_POST['password'] !== $_POST['conpass']) {
    $conpassErr = "* Password doesn't match";
    $valid = false;
  }
  if ($valid) {
    //Create connection
    $con = mysqli_connect('my-mysql','root','swiftwing');
    if (!$con) {
      die();
    }
    //Create database
    /*$sql = "CREATE DATABASE Professor_Invaders";
      if (mysqli_query($con, $sql)) {
        echo 'Professor_Invaders created.';
    }*/
    //Select database
    $select = mysqli_select_db($con, 'Professor_Invaders');
    if (!$select)
    {
      die();
    } else {
      echo "Selected.";
    }
    //Create table
    /*$sql = "CREATE TABLE Register (Id INT AUTO_INCREMENT, PRIMARY KEY(Id), Username CHAR(20), Email CHAR(254), Password CHAR(128))";
    if (mysqli_query($con, $sql)) {
      echo "Created.";
    }*/
    //Check for room in table and insert data
    $result = mysqli_query($con, "SELECT COUNT(*) AS total FROM Register");
    $data = mysqli_fetch_assoc($result);
    $rowcount = $data['total'];
    if ($rowcount < 101) {
      $sql = "INSERT INTO Register (Username, Email, Password) VALUES ('$user',  '$email', '$password')";
    }
    if (mysqli_query($con, $sql)) {
      echo "Data inserted.";
      mysqli_close($con);
      header ('Location: http://localhost:8083/login.php');
      exit();
    }
  }
}
function test_input($data)
{
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Invaders | Register</title>
    <link rel="stylesheet" href="styles.css">
  </head>
  <body>
    <!-- container div -->
    <div id="container">
      <!-- header and controls div -->
      <main class="app">
        <!-- header with three headings -->
        <header id="titleScreen" class="hero" aria-live="polite">
          <div>
            <a href="index.php"><p class="eyebrow">Professor Invaders </p></a>
            <h1>Registration</h1>
          </div>
        </header>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">
          <div>
            <label for="user">Username:</label>
            <p>Username must be between 3 and 20 characters long and use only alphanumeric characters.</p>
            <input type="text" name="user" id="user"><span><?php echo $userErr;?></span> 
          </div>
          <div>
            <label for="email">Email address:</label>
            <input type="email" name="email" id="email"><span><?php echo $emailErr;?></span>
          </div>
          <div>
            <label for="password">Password:</label>
            <p>Password must be at least 6 characters long and use only alphanumeric characters. It must contain: an uppercase letter, a lowercase letter, a number.</p>
            <input type="password" name="password" id="password"><span><?php echo $passwordErr;?></span>
          </div>
          <div>
            <label for="conpass">Confirm password:</label>
            <input type="password" name="conpass" id="conpass"><span><?php echo $conpassErr;?></span>
          </div>
          <div>
            <input type="submit" value="Submit">
          </div>
          <div>
            <input type="reset" value="Reset">
          </div>
        </form>
      </main>
    </div>
  </body>
</html>