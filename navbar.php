<?php
  if(isset($_SESSION['userId'])){
    $user_id = $_SESSION['userId'];

    $user_query = "SELECT * FROM users WHERE user_id = '$user_id'";
    $user_result = mysqli_query($conn, $user_query);

    if($user_result && mysqli_num_rows($user_result) > 0){

      $isloggedIn = true;
      $user_row = mysqli_fetch_assoc($user_result);

      $fname = $user_row['fname'];
      $email = $user_row['email'];
      $phone = $user_row['phone'];
      $user_role = $user_row['role'];

      $splitName = explode(" ",$fname);
      $firstName = $splitName[0];
      $lastName = $rrsplitName[1];
      

    }else{
      $isloggedIn = false;
    }

    
  }else{
    $isloggedIn = false;
    $fname ="";
  }
 ?>
 <nav class="navbar navbar-expand-lg bg-body-tertiary shadow">
  <div class="container">
    <a class="navbar-brand" href="#">User<span class="text-success">Register</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <?php
          if(!$isloggedIn){
            ?>
            <li class="nav-item">
              <a class="nav-link" href="#">Login</a>
            </li>
            <?php
          }else{
            ?>
            <li class="nav-item">
              <a class="nav-link" href="#">
                <strong>Welcome <?=$firstName?></strong>  
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="./inc/logout.php">Logout</a>
            </li>

            <?php
          }
        ?>
        
        
       
       
        </li>
       
      </ul>
      
    </div>
  </div>
</nav>