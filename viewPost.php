<?php require_once 'inc/header.php'?>
 <?php  require_once'inc/conn.php'?>
 

    <!-- Page Content -->
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>new Post</h4>
              <h2>add new personal post</h2>
            </div>
          </div>
        </div>
      </div>
    </div>




    <?php
    
    
    if(isset($_GET['id'])){
      $id=$_GET['id'];
    }else{
      header("location:404.php");


    }
    
    $query="select posts.* , users.name from posts join users
    on users.id=posts.user_id
    where posts.id=$id";
    $runquery=mysqli_query($conn,$query);
    
    if(mysqli_num_rows($runquery)==1){
      $post=mysqli_fetch_assoc($runquery);

    }else{
      header("location:404.php");
    }
    
    
    ?>
    
    <div class="best-features about-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Our Background</h2>
            </div>
          </div>

          <div class="col-md-6">
            <div class="right-image">
              <img src="uplodes/<?php echo $post["image"]?>" alt="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <h4><?php echo $post["title"]?></h4>
              <p><?php echo $post["body"]?></p>
              <p>Created_at: <?php  echo $post["created_at"]?></p>
              <p>Created_by:<?php   echo $post["name"]?></p>
              <div class="d-flex justify-content-center">
                  <a href="editPost.php?id=<?php  echo $post["id"]  ?>" class="btn btn-success mr-3 "> edit post</a>
              
                  <a href="handle/deletePost.php?id=<?php  echo $post["id"]  ?>" class="btn btn-danger "> delete post</a>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>

    <?php require_once 'inc/footer.php' ?>
