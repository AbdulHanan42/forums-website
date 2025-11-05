<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo '<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/forums">iDiscuss</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/forums">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link " href="contact.php">Contact</a>
        </li>
      </ul>
      <div class=" row">
        <form class="d-flex" role="search" method="get" action="/forums/search.php">
          <input class="form-control me-2" type="search" name="q" placeholder="Search" aria-label="Search"/>
          <button class="btn btn-success" type="submit">Search</button>';
          if (!empty($_SESSION['loggedin'])) {
            $userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'User';
            echo '<span class="navbar-text text-white ms-3 me-2">'.htmlspecialchars($userEmail).'</span>
                  <a id="logoutBtn" class="btn btn-outline-danger" href="/forums/logout.php">Logout</a>';
          } else {
            echo '<div class="btn btn-outline-success mx-2" data-bs-toggle="modal" data-bs-target="#loginModal">Login</div>
                  <div class="btn btn-outline-primary mx-1" data-bs-toggle="modal" data-bs-target="#signupModal">Signup</div>';
          }
echo '   </form>
      </div>
    </div>
  </div>
</nav>';

include 'partails/_loginmodal.php';
include 'partails/_signupmodal.php';

// Include jQuery (full) and SweetAlert for AJAX flows and messages
echo '<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>';
echo '<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>';

// Inline JS to handle login, signup, and logout via AJAX
echo '<script>
$(document).ready(function(){
  $("#loginForm").on("submit", function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append("ajax", "1");
    $.ajax({
      type: "POST",
      url: $(this).attr("action"),
      data: formData,
      contentType: false,
      cache: false,
      processData: false,
      success: function(data){
        if (String(data).trim() === "1") {
          swal({
            title: "Logged in successfully!",
            text: "Welcome back!",
            icon: "success",
            button: "Ok"
          });
          setTimeout(function(){ location.reload(); }, 1200);
        } else {
          swal({
            title: "Login failed",
            text: "Please check your credentials and try again.",
            icon: "error",
            button: "Ok"
          });
        }
      }
    });
  });

  $("#signupForm").on("submit", function(e){
    e.preventDefault();
    var formData = new FormData(this);
    formData.append("ajax", "1");
    $.ajax({
      type: "POST",
      url: $(this).attr("action"),
      data: formData,
      contentType: false,
      cache: false,
      processData: false,
      success: function(data){
        if (String(data).trim() === "1") {
          swal({
            title: "Account created!",
            text: "You are now logged in.",
            icon: "success",
            button: "Ok"
          });
          setTimeout(function(){ location.reload(); }, 1200);
        } else {
          swal({
            title: "Signup failed",
            text: String(data).trim() || "Please try again.",
            icon: "error",
            button: "Ok"
          });
        }
      }
    });
  });

  $(document).on("click", "#logoutBtn", function(e){
    e.preventDefault();
    var href = $(this).attr("href");
    $.ajax({
      type: "POST",
      url: href + (href.indexOf("?") > -1 ? "&" : "?") + "ajax=1",
      success: function(data){
        if (String(data).trim() === "1") {
          swal({
            title: "Logged out",
            text: "See you soon!",
            icon: "success",
            button: "Ok"
          });
          setTimeout(function(){ location.reload(); }, 1000);
        } else {
          swal({
            title: "Logout failed",
            text: "Please try again.",
            icon: "error",
            button: "Ok"
          });
        }
      }
    });
  });
});
</script>';

?>