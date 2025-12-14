<?php 

    include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\StaffsTable;
    use Libs\Database\RolesTable;
    use Libs\Database\LinksTable;
    use Libs\Database\RoleLinksTable;

   $user = Auth::check();

   $table = new StaffsTable(new MySQL);
   $user = $table->findByID($user->staff_id);

?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LunaStay Admin | Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <script>
    tailwind.config = {
      darkMode: 'class',
    }
  </script>

  <link rel="stylesheet" href="style/index.css" /> 

<script src="https://kit.fontawesome.com/dee06e0beb.js" crossorigin="anonymous"></script>

</head>
<body class="bg-gray-900 text-gray-100 font-sans">
  <div class="flex h-screen">
   <!-- Sidebar -->
    <?php include 'components/sidebar.php'; ?>

    <!-- Main -->
    <div class="flex-1 flex flex-col">
      <!-- Header -->
        <?php include 'components/header.php'; ?>

      <!-- Content -->
      <main class="flex-1 p-6 overflow-y-auto space-y-6">

       <div class="flex space-x-3  mb-4">
         <h1> <?php echo 'StaffID #'.sprintf('%05d', $user->staff_id); ?> </h1>
      </div>

      <?php 

        if(isset($_GET['success'])) {
            echo '<div class="bg-green-600 text-white p-4 rounded mb-4">saved successfully.</div>';
        }

        if(isset($_GET['error'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">'.$_GET['error'].'</div>';
        }

        if(isset($_GET['unexpected'])) {
            echo '<div class="bg-red-600 text-white p-4 rounded mb-4">An unexpected error occurred. Please try again later</div>';
             echo  $_GET['msg'];
        }
      ?>

        <!-- Form -->

        <div class="bg-gray-800 rounded-2xl shadow border border-gray-700 p-6 max-w-3xl mx-auto">
          <h3 class="text-lg font-semibold mb-4 text-white">Profile</h3>
          <form action="_actions/updatepassword.php" method="POST" class="space-y-4">
            <div>
              <label for="currentps" class="block text-gray-300 mb-1">Current Password</label>
              <input type="password" id="currentps" name="currentps" value="" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
             <div>
              <label for="newps" class="block text-gray-300 mb-1">New Password</label>
              <input type="password" id="newps" name="newps" value="" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>

            <div id="pwStrength" class="h-2 bg-gray-700 rounded mt-2 overflow-hidden">
              <div id="pwStrengthBar" class="h-full w-0 transition-all"></div>
            </div>
            <p id="pwStrengthText" class="text-sm mt-1 text-gray-400"></p>

            <div>
              <label for="confirmps" class="block text-gray-300 mb-1">Confirm Password</label>
              <input type="password" id="confirmps" name="confirmps" value="" class="w-full bg-gray-700 text-gray-200 border border-gray-600 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required />
            </div>
            <div class="text-right">
              <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                <i class="fa-solid fa-plus"></i> Change Password
              </button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>

  <script>
document.addEventListener('DOMContentLoaded', () => {
  const pwInput = document.getElementById('newps');
  const bar = document.getElementById('pwStrengthBar');
  const text = document.getElementById('pwStrengthText');
  const submit = document.getElementById('pwSubmit');

  function score(pw) {
    let s = 0;
    if (pw.length >= 8) s++;
    if (/[A-Z]/.test(pw)) s++;
    if (/[a-z]/.test(pw)) s++;
    if (/\d/.test(pw)) s++;
    if (/[\W_]/.test(pw)) s++;
    return s; // 0..5
  }

  function update() {
    const val = pwInput.value;
    const s = score(val);
    const pct = (s / 5) * 100;
    bar.style.width = pct + '%';
    // color
    if (s <= 1) bar.style.backgroundColor = '#ef4444'; // red
    else if (s === 2) bar.style.backgroundColor = '#f59e0b'; // amber
    else if (s === 3) bar.style.backgroundColor = '#fbbf24';
    else if (s === 4) bar.style.backgroundColor = '#10b981'; // green
    else bar.style.backgroundColor = '#059669'; // darker green

    const labels = ['Very weak','Weak','Okay','Good','Strong','Very strong'];
    text.textContent = val ? labels[s] : '';
    submit.disabled = s < 4; // require score >=4 to enable submit
    if (submit.disabled) submit.classList.add('opacity-60','cursor-not-allowed'); else submit.classList.remove('opacity-60','cursor-not-allowed');
  }

  pwInput.addEventListener('input', update);
  update();
});
</script>
</body>
</html>
