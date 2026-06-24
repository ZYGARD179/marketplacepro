const roleTabs = document.querySelectorAll(".role-tab");
const rolePanels = document.querySelectorAll(".role-panel");

roleTabs.forEach((tab) => {
    tab.addEventListener("click", () => {
        const selectedRole = tab.dataset.role;

        roleTabs.forEach((item) => item.classList.remove("active"));
        rolePanels.forEach((panel) => panel.classList.remove("active"));

        tab.classList.add("active");

        const selectedPanel = document.querySelector(`[data-panel="${selectedRole}"]`);

        if (selectedPanel) {
            selectedPanel.classList.add("active");
        }
    });
});

const searchForm = document.querySelector(".search-bar");

if (searchForm) {
    searchForm.addEventListener("submit", function (event) {
        const input = searchForm.querySelector('input[name="buscar"]');

        if (!input.value.trim()) {
            event.preventDefault();
            window.location.href = "/catalogo";
        }
    });
}