document.addEventListener("DOMContentLoaded", () => {
    const links = document.querySelectorAll('[data-target]');
    const sections = document.querySelectorAll('.page-section');
    const menuToggle = document.getElementById("menu-toggle");
    const navbarLinks = document.getElementById("navbar-links");
    const closeMenuBtn = document.getElementById("close-menu");

    function showSection(id) {
        sections.forEach(section => {
            section.classList.remove('active');
            if (section.id === id) {
                section.classList.add('active');
            }
        });

        links.forEach(link => {
            if (link.getAttribute("data-target") === id) {
                link.classList.add("active-link");
            } else {
                link.classList.remove("active-link");
            }
        });

        navbarLinks.classList.remove("show");
    }

    showSection("home");

    links.forEach(link => {
        link.addEventListener("click", (e) => {
            e.preventDefault();
            const targetId = link.getAttribute("data-target");
            showSection(targetId);
        });
    });

    menuToggle.addEventListener("click", () => {
        navbarLinks.classList.toggle("show");
    });

    if (closeMenuBtn) {
        closeMenuBtn.addEventListener("click", () => {
            navbarLinks.classList.remove("show");
        });
    }
});
