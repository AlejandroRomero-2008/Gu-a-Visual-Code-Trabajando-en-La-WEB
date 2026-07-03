// Fuente de verdad: todo se deriva de este array
const materias = [];

// Referencias al DOM
const form = document.getElementById("form-materia");
const tbody = document.querySelector("tbody");
const resultado = document.getElementById("resultado");
const estado = document.getElementById("estado");
const panelResultado = document.getElementById("panel-resultado");
const mensajeError = document.getElementById("mensaje-error");
const btnAgregar = document.getElementById("btn-agregar");

form.addEventListener("submit", (event) => {
  event.preventDefault();

  const data = new FormData(form);
  const nombre = data.get("nombre").trim();
  const nota = parseFloat(data.get("nota"));
  const peso = parseFloat(data.get("peso"));

  if (agregarMateria(nombre, nota, peso)) {
    form.reset();
    console.log(materias);
    renderizar();
  }
});

form.addEventListener("input", validarPesoDisponible);

function agregarMateria(nombre, nota, peso) {
  limpiarError();

  if (!nombre) {
    mostrarError("Escribe el nombre de la materia.");
    return false;
  }

  if (Number.isNaN(nota) || nota < 0 || nota > 10) {
    mostrarError("La nota debe estar entre 0 y 10.");
    return false;
  }

  if (Number.isNaN(peso) || peso <= 0 || peso > 100) {
    mostrarError("El peso debe estar entre 1% y 100%.");
    return false;
  }

  const sumaActual = sumarPesos();

  if (sumaActual + peso > 100) {
    mostrarError("La suma de los pesos no puede superar el 100%.");
    return false;
  }

  materias.push({ nombre, nota, peso });
  return true;
}

function renderizar() {
  tbody.innerHTML = "";

  materias.forEach((materia, index) => {
    const fila = document.createElement("tr");

    fila.innerHTML = `
      <td>${materia.nombre}</td>
      <td>
        <input 
          type="number" 
          min="0" 
          max="10" 
          step="0.1" 
          value="${materia.nota}"
          aria-label="Modificar nota de ${materia.nombre}"
        >
      </td>
      <td>
        <input 
          type="number" 
          min="1" 
          max="100" 
          step="1" 
          value="${materia.peso}"
          aria-label="Modificar peso de ${materia.nombre}"
        >%
      </td>
      <td>
        <button class="btn-eliminar" type="button" aria-label="Eliminar ${materia.nombre}">
          ×
        </button>
      </td>
    `;

    const inputNota = fila.children[1].querySelector("input");
    const inputPeso = fila.children[2].querySelector("input");
    const btnEliminar = fila.querySelector(".btn-eliminar");

    inputNota.addEventListener("input", () => {
      const nuevaNota = parseFloat(inputNota.value);

      if (!Number.isNaN(nuevaNota) && nuevaNota >= 0 && nuevaNota <= 10) {
        materias[index].nota = nuevaNota;
        actualizarPromedio();
        console.log(materias);
      }
    });

    inputPeso.addEventListener("input", () => {
      const nuevoPeso = parseFloat(inputPeso.value);
      const sumaSinActual = sumarPesos() - materias[index].peso;

      if (Number.isNaN(nuevoPeso) || nuevoPeso <= 0 || sumaSinActual + nuevoPeso > 100) {
        mostrarError("La suma de los pesos no puede superar el 100%.");
        inputPeso.value = materias[index].peso;
        return;
      }

      materias[index].peso = nuevoPeso;
      limpiarError();
      actualizarPromedio();
      validarPesoDisponible();
      console.log(materias);
    });

    btnEliminar.addEventListener("click", () => {
      eliminarMateria(index);
    });

    tbody.appendChild(fila);
  });

  actualizarPromedio();
  validarPesoDisponible();
}

function calcularPromedio() {
  const sumaPeso = sumarPesos();

  if (sumaPeso === 0) {
    return 0;
  }

  const sumaPonderada = materias.reduce((total, materia) => {
    return total + materia.nota * materia.peso;
  }, 0);

  return sumaPonderada / sumaPeso;
}

function actualizarPromedio() {
  if (materias.length === 0) {
    resultado.textContent = "0.00";
    estado.textContent = "Sin datos";
    panelResultado.classList.remove("reprobado");
    return;
  }

  const promedio = calcularPromedio();

  resultado.textContent = promedio.toFixed(2);

  if (promedio >= 6) {
    estado.textContent = "✓ Aprobado";
    panelResultado.classList.remove("reprobado");
  } else {
    estado.textContent = "✕ Reprobado";
    panelResultado.classList.add("reprobado");
  }
}

function eliminarMateria(index) {
  materias.splice(index, 1);
  console.log(materias);
  renderizar();
}

function sumarPesos() {
  return materias.reduce((total, materia) => total + materia.peso, 0);
}

function validarPesoDisponible() {
  const pesoInput = form.elements.peso;
  const pesoNuevo = parseFloat(pesoInput.value);
  const sumaActual = sumarPesos();

  if (!pesoInput.value) {
    btnAgregar.disabled = false;
    limpiarError();
    return;
  }

  if (sumaActual + pesoNuevo > 100) {
    btnAgregar.disabled = true;
    mostrarError("La suma de los pesos no puede superar el 100%.");
  } else {
    btnAgregar.disabled = false;
    limpiarError();
  }
}

function mostrarError(mensaje) {
  mensajeError.textContent = mensaje;
}

function limpiarError() {
  mensajeError.textContent = "";
}