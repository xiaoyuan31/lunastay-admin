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
      <main class="grid grid-cols-1 mx-auto gap-4 p-6 overflow-y-auto space-y-6">

       <div class="space-x-3  mb-4 mt-10">
         
      

         <?php if($user->photo): ?>
            <img id="currentPhoto" src="_actions/photos/<?= $user->photo ?>"
                class="mx-auto rounded-lg shadow-lg" width="300">
        <?php else: ?>
            <div id="currentPhotoPlaceholder" class="mx-auto w-72 h-48 bg-gray-800 rounded-lg flex items-center justify-center text-gray-500">
                <i class="fa-solid fa-user fa-2x"></i>
            </div>
        <?php endif ?>

        <form id="photoForm" action="_actions/upload.php" method="post"  
            class="my-3 flex items-center justify-center" enctype="multipart/form-data">
            <label for="photoInput" class="cursor-pointer inline-flex items-center px-4 py-2 bg-gray-700 hover:bg-gray-600 text-sm text-gray-200 rounded-lg border border-gray-600">
                <i class="fa-solid fa-upload mr-2 text-yellow-400"></i>
                <span id="photoBtnText">Choose photo</span>
            </label>
            <input id="photoInput" type="file" class="hidden" name="photo" accept="image/*">

            <button id="uploadBtn" type="submit" class="ml-3 bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 hidden">
                <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Upload
            </button>

            <button id="removeBtn" type="button" class="ml-2 bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 hidden">
                <i class="fa-solid fa-trash"></i> Remove
            </button>
        </form>

        <div id="previewWrapper" class="mx-auto w-72 h-48 mt-3 hidden">
            <img id="previewImg" src="" class="object-cover w-full h-full rounded-lg shadow-lg" alt="preview">
        </div>
        

        <div class="w-300 ">
        <ul class="list-group mx-auto mb-5 mt-5 text-left card space-y-2">
         

          <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-face-smile text-yellow-400 w-5"></i>
                <span class="font-medium">ID:</span>
                <span class="ml-2"> <?php echo '#'.sprintf('%05d', $user->staff_id); ?> </span>
            </li>

            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-user text-red-400 w-5"></i>
                <span class="font-medium">Name:</span>
                <span class="ml-2"><?= $user->fullname ?></span>
            </li>
            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-envelope text-indigo-400 w-5"></i>
                <span class="font-medium">Email:</span>
                <span class="ml-2"><?= $user->email ?></span>
            </li>
            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-id-badge text-green-400 w-5"></i>
                <span class="font-medium">Username:</span>
                <span class="ml-2"><?= $user->username ?></span>
            </li>
            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-user text-green-400 w-5"></i>
                <span class="font-medium">Bio:</span>
                <span class="ml-2"><?= $user->bio ?></span>
            </li>
            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-calendar-plus text-gray-300 w-5"></i>
                <span class="font-medium">Created:</span>
                <span class="ml-2"><?= $user->created_at ?></span>
            </li>
            <li class="list-group-item flex items-center gap-3">
                <i class="fa-solid fa-clock-rotate-left text-red-400 w-5"></i>
                <span class="font-medium">Last Updated:</span>
                <span class="ml-2"><?= $user->updated_at ?></span>
            </li>
        </ul>


        <div class="text-center">
         <a href="editprofile.php" class="bg-yellow-600 me-3 text-white px-4 py-2 mt-5 rounded-lg hover:bg-yellow-700">
               <i class="fa-solid fa-wand-magic-sparkles"></i> Edit Profile
          </a>

           <a href="editpassword.php" class="bg-yellow-600 text-white px-4 py-2 mt-5 rounded-lg hover:bg-yellow-700">
               <i class="fa-solid fa-wand-magic-sparkles"></i> Change Password
          </a>
        </div>

       
        </div>
        
         </div>


      </main>
    </div>
  </div>


  <script>
document.addEventListener('DOMContentLoaded', function () {
  const input = document.getElementById('photoInput');
  const previewWrapper = document.getElementById('previewWrapper');
  const previewImg = document.getElementById('previewImg');
  const uploadBtn = document.getElementById('uploadBtn');
  const removeBtn = document.getElementById('removeBtn');
  const currentPhoto = document.getElementById('currentPhoto');
  const btnText = document.getElementById('photoBtnText');

  input.addEventListener('change', e => {
    const file = e.target.files[0];
    if (!file) return;

    // update label
    btnText.textContent = file.name.length > 20 ? file.name.slice(0, 17) + '...' : file.name;

    const reader = new FileReader();
    reader.onload = ev => {
      previewImg.src = ev.target.result;
      previewWrapper.classList.remove('hidden');
      uploadBtn.classList.remove('hidden');
      removeBtn.classList.remove('hidden');
      if (currentPhoto) currentPhoto.classList.add('hidden');
      const placeholder = document.getElementById('currentPhotoPlaceholder');
      if (placeholder) placeholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
  });

  removeBtn.addEventListener('click', () => {
    input.value = '';
    previewImg.src = '';
    previewWrapper.classList.add('hidden');
    uploadBtn.classList.add('hidden');
    removeBtn.classList.add('hidden');
    btnText.textContent = 'Choose photo';
    if (currentPhoto) currentPhoto.classList.remove('hidden');
    const placeholder = document.getElementById('currentPhotoPlaceholder');
    if (placeholder) placeholder.classList.remove('hidden');
    // If you want server-side delete, call an endpoint here.
  });
});
</script>
</body>
</html>
