<?php require_once "header.php"; ?>

<div class="auth-container">
    <div class="signup-card">
        <h1 class="form-title">Create Account</h1>
        <p class="form-subtitle">Join Paasay today! Fill out the form below to sign up.</p>

        <form class="signup-form" method="POST" action="handle_signup.php">
            
            <div class="form-group">
<label for="username">Username</label><br>
<input type="text" placeholder="Enter Username" 
       name="username" id="username" 
       onBlur="checkusernameAvailability()" required>

<div id="usernameavail" style="margin-top:5px; font-size:14px;"></div>

            </div>
            
            <div class="form-group">
                <label for="password">Password:</label><br><br>
                <input type="password" id="password" name="password" placeholder="Choose a password" required>
            </div>
            
            <input type="submit" name="register" value="Sign Up" class="signin-btn">
        </form>

        <div class="form-footer">
            Already have an account? <a href="login.php">Sign In</a>.
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

<script>
function checkusernameAvailability() {
    var username = $("#username").val();

    $.ajax({
        method: "POST",
        url: "check_username.php",
        data: { username: username },
        success: function(data) {
            $("#usernameavail").html(data);
        }
    });
}
</script>
