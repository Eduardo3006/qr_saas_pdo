document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("menuToggle");
    const overlay = document.getElementById("overlay");

    function toggleSidebar(){
        document.body.classList.toggle("sidebar-open");
    }
    if(toggleBtn){
        toggleBtn.addEventListener("click", toggleSidebar);
    }
    if(overlay){
        overlay.addEventListener("click", toggleSidebar);
    }
});