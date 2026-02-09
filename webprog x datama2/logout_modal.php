<div id="logoutModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
    <div style="background: white; width: 380px; margin: 15% auto; padding: 40px; border-radius: 25px; text-align: center; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
        <h2 style="margin-top: 0; color: #35408f; font-size: 24px;">Confirm Logout</h2>
        <p style="color: #666; font-size: 16px; margin-bottom: 30px;">Are you sure you want to log out of the NU Fairview Health Services Office portal?</p>
        
        <div style="display: flex; gap: 15px;">
            <button onclick="closeLogoutModal()" style="flex: 1; padding: 14px; border: none; border-radius: 12px; background: #f0f0f0; color: #333; font-weight: bold; cursor: pointer; transition: 0.3s;">Cancel</button>
            <a href="logout.php" style="flex: 1; padding: 14px; border: none; border-radius: 12px; background: #35408f; color: white; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; transition: 0.3s;">Yes, Logout</a>
        </div>
    </div>
</div>

<script>
function confirmLogout(e) {
    e.preventDefault();
    document.getElementById('logoutModal').style.display = 'block';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

// Close if clicking outside the white box
window.onclick = function(event) {
    let modal = document.getElementById('logoutModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>