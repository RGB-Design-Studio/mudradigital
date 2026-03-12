function openPopup(src) {
    document.getElementById("imagePopup").classList.add("active");
    document.getElementById("popupImg").src = src;
}

function closePopup() {
    document.getElementById("imagePopup").classList.remove("active");
}