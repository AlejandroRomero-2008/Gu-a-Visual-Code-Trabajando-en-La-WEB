const buscador = document.getElementById("buscador");
const notas = document.querySelectorAll("[data-note]");

if (buscador) {
  buscador.addEventListener("input", () => {
    const texto = buscador.value.toLowerCase();

    notas.forEach((nota) => {
      const coincide = nota.textContent.toLowerCase().includes(texto);
      nota.style.display = coincide ? "flex" : "none";
    });
  });
}

const textarea = document.getElementById("contenido");
const contador = document.getElementById("contador");

if (textarea && contador) {
  const actualizarContador = () => {
    contador.textContent = textarea.value.length;
  };

  textarea.addEventListener("input", actualizarContador);
  actualizarContador();
}

document.querySelectorAll("[data-delete-form]").forEach((form) => {
  form.addEventListener("submit", (event) => {
    const confirmar = confirm("¿Seguro que quieres eliminar este apunte?");

    if (!confirmar) {
      event.preventDefault();
    }
  });
});