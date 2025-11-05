<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['loggedin'])) {
    echo '<script>
      if (typeof swal === "function") {
        swal({
          title: "Please login or signup",
          text: "You must be logged in to access this page.",
          icon: "warning",
          buttons: {
            cancel: "Close",
            confirm: "Login / Signup"
          }
        }).then(function(result){
          if (result) {
            var loginBtn = document.querySelector("[data-bs-target=\"#loginModal\"]");
            if (loginBtn) { loginBtn.click(); }
          }
        });
      } else {
        alert("Please login or signup to continue.");
      }
    </script>';
    echo '<div class="container my-5"><div class="alert alert-warning">Access denied. Please login or signup to continue.</div></div>';
    exit;
}
?>

