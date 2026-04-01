<?php
ob_start();
//Validation
$userErr = $passwordErr = "";
$user = $password = "";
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
  if ($valid) {
    //Create connection
    $con = mysqli_connect('my-mysql','root','swiftwing');
    if (!$con) {
      die();
    }
    //Select database
    $select = mysqli_select_db($con, 'Professor_Invaders');
    if (!$select)
    {
      die();
    } else {
      echo "Selected.";
    }
    //Query Value
    $sql = "SELECT * FROM Register WHERE Username = '$user' AND Password = '$password'";
    $result = mysqli_query($con,$sql);
    if (mysqli_num_rows($result) > 0) {
      // Start session
      session_start();
      $_SESSION['user'] = $user;
      $_SESSION['password'] = $password;
      mysqli_close($con);
      header ('Location: http://localhost:8083/index.php');
      exit();
    } else {
      $userErr = "* Username not found";
      $passwordErr = "* Incorrect password";
      mysqli_close($con);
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
    <title>Professor Invaders | Login</title>
    <link rel="stylesheet" href="styles.css">
  </head>
  <body>
    <!-- container div -->
    <div id="container">
      <!-- header and controls div -->
      <main class="app">
        <!-- header with three headings -->
        <header class="hero">
          <div>
            <a href="index.php"><p class="eyebrow">Professor Invaders </p></a>
            <h1>Login</h1>
          </div>
        </header>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">
          <div>
            <label for="user">Username:</label>
            <input type="text" name="user" id="user"><span><?php echo $userErr;?></span> 
          </div>
          <div>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password"><span><?php echo $passwordErr;?></span>
          </div>
          <div>
            <input type="submit" value="Login">
          </div>
          <div>
            <a href="register.php">Register</a>
          </div>
        </form>
      </main>
    </div>
  </body>
</html>
