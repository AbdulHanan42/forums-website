<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Search Results - iDiscuss</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.min.css">
</head>

<body>
  <?php include 'partails/_header.php';?>
  <?php include 'partails/_dbconnect.php';?>
  <?php include 'partails/_auth_guard.php';?>

  <div class="container my-4" style="min-height: 480px;">
    <?php 
      $rawQ = isset($_GET['q']) ? $_GET['q'] : '';
      $query = trim($rawQ);
      $safeLike = '';
      if ($query !== '') {
        $lower = strtolower($query);
        $safe = mysqli_real_escape_string($conn, $lower);
        $safeLike = "%".$safe."%";
      }
    ?>
    <h2 class="mb-4">Search results for: <span class="text-primary"><?php echo htmlspecialchars($query);?></span></h2>
    <?php if ($query === '') { ?>
      <div class="alert alert-warning" role="alert">
        Please enter a search term.
      </div>
    <?php } else { ?>
      <?php 
        $results = [];
        $sql = "SELECT thread_id, thread_title, thread_desc FROM `theads` WHERE LOWER(thread_title) LIKE ? OR LOWER(thread_desc) LIKE ? ORDER BY thread_id DESC";
        if ($stmt = mysqli_prepare($conn, $sql)) {
          mysqli_stmt_bind_param($stmt, 'ss', $safeLike, $safeLike);
          mysqli_stmt_execute($stmt);
          $res = mysqli_stmt_get_result($stmt);
          while ($row = mysqli_fetch_assoc($res)) {
            $results[] = $row;
          }
          mysqli_stmt_close($stmt);
        }
      ?>
      <?php if (count($results) === 0) { ?>
        <div class="jumbotron jumbotron-fluid">
          <div class="container">
            <h1 class="display-6">No results found</h1>
            <p class="lead">Try different keywords or check your spelling.</p>
          </div>
        </div>
      <?php } else { ?>
        <div class="list-group">
          <?php foreach ($results as $r) { ?>
            <a href="thread.php?threadid=<?php echo (int)$r['thread_id']; ?>" class="list-group-item list-group-item-action">
              <div class="d-flex w-100 justify-content-between">
                <h5 class="mb-1"><?php echo htmlspecialchars($r['thread_title']); ?></h5>
              </div>
              <p class="mb-1"><?php echo htmlspecialchars(substr($r['thread_desc'], 0, 180)); ?><?php echo strlen($r['thread_desc']) > 180 ? '…' : ''; ?></p>
            </a>
          <?php } ?>
        </div>
      <?php } ?>
    <?php } ?>
  </div>

  <?php include 'partails/_footer.php';?>
  <script src="bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>

