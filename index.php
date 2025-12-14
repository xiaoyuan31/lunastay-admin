<?php
    
    include("vendor/autoload.php");

    use Helpers\Auth;
    use Helpers\HTTP;
        
    session_start();
    if(isset($_SESSION['user'])) {
      HTTP::redirect("/dashboard.php","page=Dashboard");
    } 
    
?>

<!DOCTYPE html>
<html lang="en" class="bg-white dark:bg-gray-900 scheme-light dark:scheme-dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style/index.css" /> 
</head>
<body>
    <div class="flex min-h-full flex-col justify-center px-6 py-12 lg:px-8">
  <div class="sm:mx-auto sm:w-full sm:max-w-sm">
    <img src="logo.png" alt="LunaStay" class="mx-auto h-40 w-auto" />
    <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-white">Sign in to your account</h2>
  </div>

        <?php if (isset($_GET['incorrect'])): ?>
            <div class="bg-red-100 mx-auto mt-5 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
              <strong class="font-bold">Error!</strong>
              <span class="block sm:inline">Incorrect email or password</span>
            </div>
        <?php endif ?>

        <?php if (isset($_GET['register'])): ?>
           <div class="bg-green-100 mx-auto mt-5 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">Account created.</span>
          </div>
        <?php endif ?>

        <?php if (isset($_GET['suspended'])): ?>
            <div class="bg-red-100 mx-auto mt-5 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <strong class="font-bold">Account!</strong>
            <span class="block sm:inline">Account suspended.</span>
          </div>
        <?php endif ?>

  <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-sm">
    <form action="_actions/login.php" method="POST" class="space-y-6">
      <div>
        <label for="email" class="block text-sm/6 font-medium text-gray-100">Email address</label>
        <div class="mt-2">
          <input id="email" type="email" name="email" required autocomplete="email" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-yellow-500 sm:text-sm/6" />
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm/6 font-medium text-gray-100">Password</label>
          <div class="text-sm">
            <!-- <a href="forgotpassword.php" class="font-semibold text-yellow-400 hover:text-yellow-300">Forgot password?</a> -->
          </div>
        </div>
        <div class="mt-2">
          <input id="password" type="password" name="password" required autocomplete="current-password" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-yellow-500 sm:text-sm/6" />
        </div>
      </div>

      <div>
        <button type="submit" class="flex w-full justify-center rounded-md bg-yellow-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-yellow-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-500">Sign in</button>
      </div>
    </form>

    <p class="mt-10 text-center text-sm/6 text-gray-400">
      Not a member?
      <a href="register.php" class="font-semibold text-yellow-400 hover:text-yellow-300">Register</a>
    </p>
  </div>
</div>
</body>
</html>