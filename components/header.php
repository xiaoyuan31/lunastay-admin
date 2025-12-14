<?php
  include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\LinksTable;
    use Libs\Database\RoleLinksTable;

   $user = Auth::check();

  $selectedRoleLink = unserialize($_SESSION['selectedRoleLinks']);
?>
<header class="flex items-center justify-between bg-gray-900 px-6 py-4 border-b border-gray-700">
        <h1 class="text-2xl font-semibold text-white">
          <i class="<?php echo $selectedRoleLink[0]->font_icon; ?> me-2"></i> <?php echo $_SESSION['selectedPage']; ?>
        </h1>
        <div class="flex items-center text-center space-x-3">
          
          <img src="<?php if(isset($user->photo)) { echo '_actions/photos/'.$user->photo; } else { echo ''; } ?>" alt="u" class="w-10 h-10 rounded-full border border-gray-600" />
        </div>
</header>



