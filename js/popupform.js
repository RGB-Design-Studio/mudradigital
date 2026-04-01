document.addEventListener("DOMContentLoaded", function () {

    const openBtn = document.getElementById("openFormBtn");
    const popup = document.getElementById("popupForm");
    const closeBtn = document.getElementById("closeForm");

    // Open popup
    openBtn.addEventListener("click", function (e) {
        e.preventDefault(); // page reload stop
        popup.style.display = "block";
    });

    // Close popup (X button)
    closeBtn.addEventListener("click", function () {
        popup.style.display = "none";
    });

    // Outside click close
    window.addEventListener("click", function (e) {
        if (e.target === popup) {
            popup.style.display = "none";
        }
    });

});