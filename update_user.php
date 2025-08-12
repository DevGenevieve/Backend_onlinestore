<?php 
  require_once('./header.php');
  require_once('./inc/session-check.php');
  require_once('./navbar.php');

  if(isset($_GET['id'])){
   $user_id = $_GET['id'];
   $session_id = $_SESSION['userId'];

   $user_query = "SELECT * FROM users WHERE user_id ='$user_id'";
   $user_result = mysqli_query($conn, $user_query);

   $user_row = mysqli_fetch_assoc($user_result);

   $fname = $user_row['fname'];
   $email = $user_row['email'];
   $phone = $user_row['phone'];

   if($user_id === $session_id){
      $canEditPassword = true;
   }else{
      $canEditPassword = false;
   }

   
  }
?>

<body class="bg-light">
    <div class="container bg-white shadow mt-5 rounded-4 p-5">
      
         
          <form action="./inc/update_user.php" method="post">
            <h3 class="text-center">Update User</h3>
            <div class="mb-3">
               <label>Fullname</label>
               <input name="fname" type="text" placeholder="Enter Fullname" class="form-control" value = "<?=$fname?>">
               <input type="hidden" value="<?=$user_id?>" name="user_id">
             
            </div>
            <div class="mb-3">
               <label>Email address</label>
               <input name="email" type="email" placeholder="Enter email" class="form-control" value="<?=$email?>">
             
            </div>
            <div class="mb-3">
               <label>Phone Number</label>
               <input name="phone" type="text" placeholder="Enter Phone" class="form-control" value="<?=$phone?>">
             
            </div>
            <?php
               if($canEditPassword){
                  ?>
                     <div class="mb-3">
                        <label>Password</label>
                        <input name="password" type="password" placeholder="enter password" class="form-control">
                     </div>
                  <?php
               }
            ?>
            
            
            
            <button type="submit" class="btn btn-primary">Update User</button>

          
         </form>
    </div>

    <?php 
       require_once('./utlis/sweet-alert.php');
    ?>
</body>