<?php 
  require_once('./header.php');
  require_once('./inc/session-check.php');
  require_once('./navbar.php');

  $user_id = $_SESSION['userId'];

  if($user_role == "admin"){
    $isAdmin = true;
  }else{
    $isAdmin = false;
  }

?>

<body>
   
<div class="container mt-5 bg-white shadow p-5 rounded-4">
     <div class="table-responsive">
          <table class="table table-bordered">
              <tr>
                  <thead>
                      <th>S/N</th>
                      <th>FirstName</th>
                      <th>LastName</th>
                      <th>Email</th>
                      <th>Phone</th>
                      <th>Role</th>
                      <th>Action</th>

                  </thead>
              </tr>
              <tr>
                  <tbody>
                    <?php
                        if($isAdmin){
                            $user_query = "SELECT * FROM users";
                            $user_result = mysqli_query($conn, $user_query);

                            $num = 1;

                            while($user_row = mysqli_fetch_assoc($user_result)){
                                $user_id = $user_row['user_id'];
                                $fname = $user_row['fname'];
                                $email = $user_row['email'];
                                $phone = $user_row['phone'];
                                $user_role = $user_row['role'];
                                

                                $splitName = explode(" ", $fname);
                                $firstName = $splitName[0];
                                $lastName = $splitName[1];

                                ?>
                                <tr>
                                    <td><?=$num++?></td>
                                    <td><?=$firstName?></td>
                                    <td><?=$lastName?></td>
                                    <td><?=$email?></td>
                                    <td><?=$phone?></td>
                                    <td><?=$user_role?></td>
                                    <td>
                                        <button class="btn btn-danger btn-sm shadow" onclick="deleteUser(<?=$user_id?>)">Delete</button>
                                        <a href="./update_user.php?id=<?=$user_id?>" class="btn btn-success btn-sm shadow">Update</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        }else{
                            ?>
                            <tr>
                                <td>1</td>
                                <td><?=$firstName?></td>
                                <td><?=$lastName?></td>
                                <td><?=$email?></td>
                                <td><?=$phone?></td>
                                <td><?=$user_role?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm shadow">Delete</button>
                                    <a href="./update_user.php" class="btn btn-success btn-sm shadow">Update</button>
                                </td>
                            </tr>
                            <?php
                        }
                    ?>
                     
                  </tbody>
              </tr>
          </table>
     </div>
</div>
<?php
    require_once('./utlis/sweet-alert.php');
?>

<script>
    function deleteUser(id){
       Swal.fire({
        title:"Delete User",
        icon:"warning",
        text: "You won't be able to revert this",
        background: "#fff",
        color: "#000",
        showCancelButton: "true",
        confirmButtonText: "Yes, Delete!",
        cancelButtonText:"Cancel",

       }).then((result) => {
        if(result.isConfirmed){
            window.location.href=`./inc/delete.php?id=${id}`
        }
       })
    }
</script>
</body>