import "bootstrap/dist/css/bootstrap.min.css";
import { Collapse } from "bootstrap";
import "bootstrap-icons/font/bootstrap-icons.css";

const navbar = document.getElementById("siteNavbar");

if (navbar) {
    const updateNavbar = () => navbar.classList.toggle("is-floating", window.scrollY > 60);
    window.addEventListener("scroll", updateNavbar, { passive: true });
    window.addEventListener("pageshow", updateNavbar);
    updateNavbar();

    const menu = document.getElementById("navbarMain");
    menu?.querySelectorAll("a:not(.dropdown-toggle)").forEach(link => {
        link.addEventListener("click", () => {
            if (menu.classList.contains("show")) Collapse.getInstance(menu)?.hide();
        });
    });
}
