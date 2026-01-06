document.addEventListener('click', function(event) {
    const profileMenu = document.querySelector('.profile-menu');
    if (!profileMenu.contains(event.target)) {
        document.querySelector('.dropdown-menu').style.display = 'none';
    } else {
        document.querySelector('.dropdown-menu').style.display = 'block';
    }
});
