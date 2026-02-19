<script>
let logoutTimer;

function startLogoutTimer() {
    // Reset the timer whenever there's activity
    clearTimeout(logoutTimer);

    // Start the timer again
    logoutTimer = setTimeout(logout,180000); // 3 minutes in milliseconds
}

function logout() {

    // Redirect to logout page or perform any other logout actions
    window.location.href = "logout.php";
    
}

// Attach event listeners to track user activity
document.addEventListener("mousemove", startLogoutTimer);
document.addEventListener("keypress", startLogoutTimer);
document.addEventListener("click", startLogoutTimer);

// Start the timer initially
startLogoutTimer();
</script>