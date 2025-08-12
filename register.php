<?php 
  require_once('./header.php');
  require_once('./navbar.php');
?>

<body class="bg-light">
    <div class="container bg-white shadow mt-5 rounded-4 p-5">
      
         
          <form action="./inc/register.php" method="post">
            <h3 class="text-center">Register</h3>
            <div class="mb-3">
               <label>Fullname</label>
               <input name="fname" type="text" placeholder="Enter Fullname" class="form-control">
             
            </div>
            <div class="mb-3">
               <label>Email address</label>
               <input name="email" type="email" placeholder="Enter email" class="form-control">
             
            </div>
            <div class="mb-3">
               <label>Phone Number</label>
               <input name="phone" type="text" placeholder="Enter Phone" class="form-control">
             
            </div>
            <div class="mb-3">
               <label>Password</label>
               <input name="password" type="password" placeholder="enter password" class="form-control">
            </div>
            <div class="mb-3">
               <label>Confirm Password</label>
               <input name="conpassword" type="password" placeholder="confirm password" class="form-control">
            </div>
            <div class="mb-3">
               <label>Role</label>
               <select name="role" class="form-control">
                  <option value="admin" >Admin</option>
                  <option value="user" >User</option>
               </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Register</button>

            <p class="text-center">Already have an account? <a href="./login.php">Login</a></p>
         </form>
    </div>

    <?php 
       require_once('./utlis/sweet-alert.php');
    ?>
</body>