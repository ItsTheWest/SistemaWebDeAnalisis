var modal = document.getElementById("deleteModal");
var openModalButtons = document.querySelectorAll(".open-modal");
var closeButton = document.getElementsByClassName("close")[1];

openModalButtons.forEach(function(button) {
    button.onclick = function() {
        modal.style.display = "block";
    }
});

closeButton.onclick = function() {
    modal.style.display = "none";
}

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}