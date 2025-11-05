<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to iDisscus - Coding forums are disscus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include 'partails/_header.php';?>
    <?php include 'partails/_dbconnect.php';?>
    <?php include 'partails/_auth_guard.php';?>
    <?php 
    $id = $_GET['threadid'];
     $sql = "SELECT * FROM `theads` WHERE thread_id= $id";
    $result = mysqli_query($conn, $sql);
    $noResult = true;
    while ($row = mysqli_fetch_assoc($result)) {
        $noResult = false;
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];

    }
    // Handle new comment submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
        if ($comment !== '') {
            $safeComment = mysqli_real_escape_string($conn, $comment);
            $insertCommentSql = "INSERT INTO `comments` (comment_content, thread_id, comment_time) VALUES ('$safeComment', $id, CURRENT_TIMESTAMP())";
            $cRes = mysqli_query($conn, $insertCommentSql);
            if ($cRes) {
                echo '<div class="container"><div class="alert alert-success alert-dismissible fade show" role="alert">Your reply has been posted.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
            } else {
                echo '<div class="container"><div class="alert alert-danger alert-dismissible fade show" role="alert">Failed to post reply. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
            }
        } else {
            echo '<div class="container"><div class="alert alert-warning alert-dismissible fade show" role="alert">Reply cannot be empty.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
        }
    }
    if($noResult == true){
        echo '<div class="jumbotron jumbotron-fluid">
  <div class="container">
    <h1 class="display-4">No Discussion Found</h1>
    <p class="lead">Be the first person to talk on the tread.</p>
  </div>
</div>';
    }
    ?>

    <div class="container my-4">
        <div class="jumbotron">
            <h1 class="display-4"><?php echo $title;?></h1>
            <p class="lead"><?php echo $desc;?></p>
            <hr class="my-3">
            <p>This is a peer to peer forum for share knowledge with eachother.Forum rules generally require
                participants to be civil, stay on-topic, avoid spam and offensive content, and refrain from posting
                copyrighted material without permission. Members should focus on ideas rather than individuals, not send
                private messages for help, and give descriptive titles to new threads.
            </p>
            <p><b>Posted by: Hanan</b></p>
        </div>
    </div>
    <!-- media object for question -->
    <div class="container my-2" style="min-height: 380px;">
        <h1 class="text-center my-1">Disscussion</h1>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <form action="thread.php?threadid=<?php echo $id; ?>" method="post" class="mb-4">
                    <div class="mb-3">
                        <label for="comment" class="form-label">Post a reply</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Write your reply..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Reply</button>
                </form>
                <?php 
                $commentsSql = "SELECT * FROM `comments` WHERE thread_id = $id ORDER BY comment_time DESC";
                $commentsRes = mysqli_query($conn, $commentsSql);
                $hasComments = false;
                while ($crow = mysqli_fetch_assoc($commentsRes)) {
                    $hasComments = true;
                    $cContent = $crow['comment_content'];
                    $cTime = $crow['comment_time'];
                    echo '<div class="media my-3 p-3 border rounded">
                        <img src="images/userdesafualt.png" width="50px" class="mr-3 me-3" alt="...">
                        <div class="media-body">
                            <h6 class="mt-0 mb-1">Anonymous <small class="text-muted">&middot; '.htmlspecialchars($cTime).'</small></h6>
                            <p class="mb-0">'.nl2br(htmlspecialchars($cContent)).'</p>
                        </div>
                    </div>';
                }
                if (!$hasComments) {
                    echo '<div class="jumbotron jumbotron-fluid">
                        <div class="container">
                            <h1 class="display-6">No replies yet</h1>
                            <p class="lead">Be the first to reply to this discussion.</p>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
      <!-- footer-include -->
      <?php include 'partails/_footer.php';?>
    <script src="bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"
        integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+"
        crossorigin="anonymous"></script>
        <!-- bootstrap 5 -->
            <script src="bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>
</body>

</html>