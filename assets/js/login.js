// Step 1: Javascript to handle fading out the error message -->

document.addEventListener("DOMContentLoaded", function() {
    var errorElement = document.querySelector(".error");
    if (errorElement) {
        setTimeout(function() {
            errorElement.computedStyleMap.opacity = '0';
            setTimeout(function() {
                errorElement.style.display = 'none';
            }, 1000);
        }, 5000);
    }
});