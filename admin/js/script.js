window.onscroll = function() {
  scrollFunction();
};

function scrollFunction() {
  const button = document.getElementById("scrollToTopButton");
  if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
    button.style.display = "block"; // Muestra el botón al bajar
  } else {
    button.style.display = "none"; // Oculta el botón al estar arriba
  }
}

document.getElementById("scrollToTopButton").addEventListener("click", function() {
  // Scroll suave hasta la parte superior
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
});

