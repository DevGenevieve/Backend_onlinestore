<?php 
  require_once('./header.php');
  require_once('./navbar.php');
?>

<body class="bg-light">
    <div class="container bg-white shadow mt-5 rounded-4 p-5">
      
         
          <form action="./inc/login.php" method="post">
           
            <h3 class="text-center">Login</h3>
            <div class="mb-3">
               <label>Email address</label>
               <input name="email" type="email" placeholder="Enter email" class="form-control">
             
            </div>
           
            <div class="mb-3">
               <label>Password</label>
               <input name="password" type="password" placeholder="enter password" class="form-control">
            </div>
            
            
            <button type="submit" class="btn btn-primary">Login</button>
             <p class="text-center">Don't have an account? <a href="./register.php">Register</a></p>
         </form>
    </div>

    <?php 
       require_once('./utlis/sweet-alert.php');
    ?>
</body>