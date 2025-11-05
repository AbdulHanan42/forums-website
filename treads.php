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
    $id = $_GET['catid'];
     $sql = "SELECT * FROM `categories` WHERE category_id= $id";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $catname = $row['category_name'];
        $catdesc= $row['category_description'];

    }
    ?>

    <?php 
    // Handle new thread submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $threadTitle = isset($_POST['title']) ? trim($_POST['title']) : '';
        $threadDesc = isset($_POST['desc']) ? trim($_POST['desc']) : '';
        if ($threadTitle !== '' && $threadDesc !== '') {
            $safeTitle = mysqli_real_escape_string($conn, $threadTitle);
            $safeDesc = mysqli_real_escape_string($conn, $threadDesc);
            $insertSql = "INSERT INTO `theads` (thread_title, thread_desc, thread_cat_id, timestamp) VALUES ('$safeTitle', '$safeDesc', $id, CURRENT_TIMESTAMP())";
            $insertResult = mysqli_query($conn, $insertSql);
            if ($insertResult) {
                echo '<div class="container"><div class="alert alert-success alert-dismissible fade show" role="alert">Your question has been posted successfully.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
            } else {
                echo '<div class="container"><div class="alert alert-danger alert-dismissible fade show" role="alert">Failed to post your question. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
            }
        } else {
            echo '<div class="container"><div class="alert alert-warning alert-dismissible fade show" role="alert">Please provide both a title and a description.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>';
        }
    }
    ?>
    <div class="container my-4">
        <div class="jumbotron">
            <h1 class="display-4">Welcome to
                <?php echo $catname;?> Forum
            </h1>
            <p class="lead">
                <?php echo $catdesc;?>
            </p>
            <hr class="my-3">
            <p>This is a peer to peer forum for share knowledge with eachother.Forum rules generally require
                participants to be civil, stay on-topic, avoid spam and offensive content, and refrain from posting
                copyrighted material without permission. Members should focus on ideas rather than individuals, not send
                private messages for help, and give descriptive titles to new threads.
            </p>
            <a class="btn btn-success btn-lg" href="#" role="button">Learn more</a>
        </div>
    </div>
       
    <div class="container">
        <h1 class="text-center">Ask a Question?</h1>
<form action="treads.php?catid=<?php echo $id; ?>" method="post">
            <div class="mb-3">
                <label for="title" class="form-label">Problem Title</label>
                <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">Keep your title as short and crisp as possible</div>
            </div>
            <div class="mb-3">
                <label for="desc" class="form-label">Elaborate Your Problem</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Submit</button>
        </form>


    </div>
    <!-- media object for question -->
    <div class="container my-3" style="min-height: 380px;">
        <h1 class="text-center my-2">Browse Question</h1>
        <?php 
    $id = $_GET['catid'];
     $sql = "SELECT * FROM `theads` WHERE thread_cat_id= $id";
    $result = mysqli_query($conn, $sql);
    $noResult = true;
    while ($row = mysqli_fetch_assoc($result)) {
        $noResult = false;
        $id = $row['thread_id'];
        $title = $row['thread_title'];
        $desc= $row['thread_desc'];

        
       echo '<div class="media my-3">
            <img src="images/userdesafualt.png" width="50px" class="mr-3" alt="...">
            <div class="media-body">
                <h5 class="mt-0"><a href="thread.php?threadid='.$id.'" class="text-dark">'.$title.'</a></h5>
                <p>'.$desc.'</p>
                </div>
                </div>
         ';
    }

        // echo var_dump($noResult);
        if($noResult == true){
            echo '<div class="jumbotron jumbotron-fluid">
  <div class="container">
    <h1 class="display-4">No Result Found</h1>
    <p class="lead">Be the first person to ask the question.</p>
  </div>
</div>';
        }
      ?>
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