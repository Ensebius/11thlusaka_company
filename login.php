<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>

  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      overflow: hidden;
    }

    .background-slideshow {
      position: relative;
      height: 100vh; /* Full height of the viewport */
      overflow: hidden;
    }

    .background-slideshow img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 5s ease-in-out; /* Slow transition */
      animation: fadeInOut 20s infinite; /* Slower animation cycle */
    }

    .background-slideshow img:nth-child(1) {
      animation-delay: 0s;
    }
    .background-slideshow img:nth-child(2) {
      animation-delay: 10s; /* Halfway through the cycle */
    }

    @keyframes fadeInOut {
      0%, 25% {
        opacity: 1; /* Fully visible */
      }
      40%, 100% {
        opacity: 0; /* Fully hidden */
      }
    }

    .login-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: white;
    }

    a {
      text-decoration: none;
      color: #007bff;
      text-align: center;
      display: block;
      margin-top: 10px;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>

  <link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body>
  <div class="background-slideshow">
    <img src="pic/logo.jpg" alt="Background Image 1">
    <img src="pic/logo.png" alt="Background Image 2">
  </div>
  
  <div class="login-container">
    <div class="logo">
      <img src="pic/logo.png" alt="11th lusaka Logo">
    </div>
    <div class="login-form">
      <form action="php/login.php" method="post">
        <div class="form-group">
          <input type="text" id="username" name="username" required placeholder="Username">
        </div>
        <div class="form-group">
          <input type="password" id="password" name="password" required placeholder="Password">
        </div>
        <div class="form-group">
          <button type="submit">Login</button>
          <a href="php/change_password.php">Forgot password? Click here</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
