<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login Page for This</title>
  <link rel="stylesheet" href="admin_login.css">

</head>

<body>

  <div class="login-container">

    <h2>Admin Login</h2>

    <form>

        <div class="username-field"> 
                <label for="username">Username:</label>
                <input type="username" id="username" name="username" required>
            </div>

       <div class="password-field"> 
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

      <button type="submit">Login</button>
   
    </form>

    <div class="extra">

      <p>Forgot your password? <a href="#">Reset</a></p>
    </div>

  </div>

</body>

</html>