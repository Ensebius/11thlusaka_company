<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome Page - 11th Lusaka Boys' Brigade</title>

  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
    }

    .container {
      width: 80%;
      margin: auto;
      overflow: hidden;
      padding: 20px;
      background: white;
      box-shadow: 0px 0px 10px gray;
    }

    .header {
      background: #003366;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .background-slideshow {
      position: relative;
      height: 100vh;
      overflow: hidden;
    }

    .background-slideshow img {
      position: absolute;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 5s ease-in-out;
      animation: fadeInOut 20s infinite;
    }

    .background-slideshow img:nth-child(1) {
      animation-delay: 0s;
    }

    .background-slideshow img:nth-child(2) {
      animation-delay: 10s;
    }

    @keyframes fadeInOut {
      0%, 25% {
        opacity: 1;
      }
      40%, 100% {
        opacity: 0;
      }
    }

    .welcome-container {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: white;
    }

    .welcome-container h1 {
      font-size: 3em;
      margin-bottom: 20px;
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    }

    .welcome-container button {
      padding: 15px 30px;
      font-size: 1.2em;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.1s ease;
    }

    .welcome-container button:hover {
      background-color: #0056b3;
    }

    .footer {
      background: #003366;
      color: white;
      text-align: center;
      padding: 10px;
      margin-top: 20px;
    }

    a {
      text-decoration: none;
      color: white;
    }

  </style>
</head>
<body>
  <div class="background-slideshow">
    <img src="pic/logo.jpg" alt="11th Lusaka Boys Brigade Logo">
    <img src="pic/logo.jpg" alt="11th Lusaka Boys Brigade Logo">
  </div>

  <div class="container">
    <div class="header">
      <h1>Welcome to the Mighty 11th Lusaka Boys' Brigade</h1>
    </div>

    <div class="welcome-container">
      <h1>Welcome to the Mighty 11th Lusaka Boys' Brigade company</h1>
      <button onclick="window.location.href='login.php'">Login</button>
    </div>
  </div>

  <div class="footer">
    <p>&copy; 2025 The Boys' Brigade, 11th Lusaka. All Rights Reserved.</p>
  </div>
</body>
</html>
