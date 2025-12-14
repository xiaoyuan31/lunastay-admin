<?php 
session_start();

include("vendor/autoload.php");

    use Libs\Database\MySQL;
    use Helpers\Auth;
    use Libs\Database\RolesTable;
    use Libs\Database\LinksTable;
    use Libs\Database\RoleLinksTable;

   $user = Auth::check();

   $roleLinkTable = new RoleLinksTable(new MySQL);
   $mrolelinks = $roleLinkTable->findActiveRoleLinksByRole($user->role_id);

   // determine selected page: GET -> session -> current script name
   $selectedPage = $_GET['page'] ?? ($_SESSION['selectedPage'] ?? basename($_SERVER['SCRIPT_NAME'], '.php'));
   // persist selection in session
   $_SESSION['selectedPage'] = $selectedPage;
?>
 
  <aside class="w-64 bg-gray-900 border-r border-gray-700 flex flex-col " aria-label="Main sidebar">
      <div class="p-4 text-2xl font-bold text-yellow-400 border-gray-700">
        <img src="./logo.png" alt="LunaStay Logo" class="h-23 inline-block me-2" /> 
      </div>

      <div class="p-3">
        <input id="sidebarSearch" type="search" placeholder="Search menu..." aria-label="Search menu"
          class="w-full bg-gray-800 text-gray-200 placeholder-gray-500 px-3 py-2 rounded-lg border border-gray-700 focus:outline-none focus:ring-2 focus:ring-yellow-500" />
      </div>

    <nav class="flex-1 p-4 space-y-2 overflow-y-auto scroller" aria-label="Main navigation">
      <?php foreach($mrolelinks as $link):

          $name = htmlspecialchars($link->name, ENT_QUOTES, 'UTF-8');
          $url = htmlspecialchars($link->link_url, ENT_QUOTES, 'UTF-8') . '.php?page=' . urlencode($link->name);
          $iconClass = preg_replace('/[^a-z0-9\-\s_:]/i', '', $link->font_icon);
          $isActive = ($selectedPage === $link->name);
          $linkClasses = $isActive
            ? 'flex items-center px-3 py-2 rounded-lg bg-yellow-600 text-white font-semibold'
            : 'flex items-center px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white';
      ?>
     
        <a href="<?php echo $url; ?>" class="<?php echo $linkClasses; ?>" title="<?php echo $name; ?>" aria-current="<?php echo $isActive ? 'page' : 'false'; ?>">
          <i class="<?php echo $iconClass; ?> text-lg w-6 text-center" aria-hidden="true"></i>
          <span class="sidebar-link-text ml-3 hidden md:inline-block"><?php echo $name; ?></span>
        </a>
        
      <?php endforeach; ?>
    </nav>

       <div class="border-t border-gray-700 p-4">
        <a href="profile.php?page=Profile" class="flex items-center text-indigo-400 hover:text-indigo-300" title="Profile">
            <i class="fa-solid fa-user w-5" aria-hidden="true"></i>
            <span class="ml-3">Profile</span>
        </a>
     </div>

       <div class="border-t border-gray-700 p-4">
        <a href="_actions/logout.php" class="flex items-center text-red-400 hover:text-red-300" title="Logout">
            <i class="fa-solid fa-right-from-bracket w-5" aria-hidden="true"></i>
            <span class="ml-3">Logout</span>
        </a>
     </div>

      <div class="p-4 border-t border-gray-700 text-sm text-gray-500">© 2025 LunaStay</div>
    </aside>

<script>
  // simple client-side search/filter for the sidebar
  (function(){
    const input = document.getElementById('sidebarSearch');
    if(!input) return;
    input.addEventListener('input', function(){
      const q = this.value.trim().toLowerCase();
      document.querySelectorAll('.scroller a').forEach(a => {
        const text = (a.querySelector('.sidebar-link-text')?.textContent || a.textContent).toLowerCase();
        a.style.display = q === '' || text.includes(q) ? '' : 'none';
      });
    });
  })();
</script>