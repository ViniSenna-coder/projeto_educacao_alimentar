
document.addEventListener('DOMContentLoaded', () => {

    // Fecha o menu mobile após clicar em um link
    const menuLinks = document.querySelectorAll('.navbar-nav .nav-link');
    const menu = document.querySelector('#menu');

    menuLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992 && menu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }
        });
    });

});
