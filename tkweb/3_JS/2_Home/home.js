function openLogoutPopup() {
    document.getElementById('logoutPopup').style.display = 'flex';
}

function closeLogoutPopup() {
    document.getElementById('logoutPopup').style.display = 'none';
}

function confirmLogout() {
    window.location.href = "../1_Index/index.php";
}