<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Sistem</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      min-height: 100vh;
      background: linear-gradient(90deg, rgba(255, 224, 178, 1) 38%, rgba(247, 141, 167, 1) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      position: relative;
      z-index: 1;
      background: #fff;
      border-radius: 24px;
      padding: 50px 40px;
      width: 100%;
      max-width: 450px;
      text-align: center;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .login-container::before {
      content: '';
      position: absolute;
      top: -3px;
      left: -3px;
      right: -3px;
      bottom: -3px;
      background: linear-gradient(135deg, #f78da7, #ffe0b2);
      z-index: -1;
      border-radius: 28px;
      animation: borderGlow 5s ease infinite;
    }

    @keyframes borderGlow {
      0% { filter: brightness(1); }
      50% { filter: brightness(1.2); }
      100% { filter: brightness(1); }
    }

    .logo {
      width: 200px;
      margin-bottom: 30px;
    }

    h2 {
      margin-bottom: 20px;
      color: #333;
    }

    .form-control {
      width: 100%;
      padding: 16px 18px;
      margin-bottom: 20px;
      border: 1px solid #ddd;
      border-radius: 12px;
      background-color: #f8f8f8;
      font-size: 1rem;
    }

    .form-control:focus {
      outline: none;
      border-color: #f78da7;
      box-shadow: 0 0 0 3px rgba(247, 141, 167, 0.2);
    }

    .login-btn {
      width: 100%;
      padding: 16px;
      background: linear-gradient(to right, #ffe0b2, #f78da7);
      border: none;
      color: #333;
      font-size: 1.1rem;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      transition: background 0.3s, color 0.3s;
    }

    .login-btn:hover {
      background: linear-gradient(to right, #fbc288, #f0658f);
      color: white;
    }

    .error-message {
      color: #e63946;
      text-align: center;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>  
  <div class="login-container">
    <img src="<?= base_url('logo.png') ?>" alt="Logo" class="logo">

    
    <?php if (session()->getFlashdata('error')): ?>
      <div class="error-message"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('login/auth') ?>">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
      <button type="submit" class="login-btn">LOGIN</button>
    </form>
  </div>
</body>
</html>
