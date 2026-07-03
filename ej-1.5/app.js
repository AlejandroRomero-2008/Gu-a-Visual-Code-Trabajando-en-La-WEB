const btn = document.getElementById("btn-buscar");
const input = document.getElementById("input-nombre");
const resultado = document.getElementById("resultado");

btn.addEventListener("click", () => {
  buscarPokemon(input.value.trim().toLowerCase());
});

input.addEventListener("keydown", (event) => {
  if (event.key === "Enter") {
    buscarPokemon(input.value.trim().toLowerCase());
  }
});

async function buscarPokemon(nombre) {
  if (!nombre) {
    resultado.innerHTML = `<p class="vacio">Escribe el nombre de un Pokémon.</p>`;
    return;
  }

  resultado.innerHTML = `<p class="cargando">Cargando...</p>`;

  try {
    const response = await fetch(`https://pokeapi.co/api/v2/pokemon/${nombre}`);

    if (!response.ok) {
      throw new Error("No se encontró ese Pokémon");
    }

    const data = await response.json();
    mostrar(data);
  } catch (error) {
    resultado.innerHTML = `<p class="error">${error.message}</p>`;
  }
}

function mostrar(data) {
  const imagen = data.sprites.other["official-artwork"].front_default;
  const tipos = data.types.map((item) => item.type.name);
  const stats = data.stats.reduce((acc, item) => {
    acc[item.stat.name] = item.base_stat;
    return acc;
  }, {});

  resultado.innerHTML = `
    <article class="poke-card">
      <div class="imagen-pokemon">
        <img src="${imagen}" alt="${data.name}">
      </div>

      <div class="info-pokemon">
        <h2>${data.name}</h2>

        <div class="tipos">
          ${tipos.map((tipo) => `<span class="tipo ${tipo}">${tipo}</span>`).join("")}
        </div>

        <div class="stats">
          <p>HP: <strong>${stats.hp}</strong></p>
          <p>ATK: <strong>${stats.attack}</strong></p>
          <p>DEF: <strong>${stats.defense}</strong></p>
          <p>SPD: <strong>${stats.speed}</strong></p>
          <p>ESP ATK: <strong>${stats["special-attack"]}</strong></p>
          <p>ESP DEF: <strong>${stats["special-defense"]}</strong></p>
          <p>Peso: <strong>${data.weight / 10} kg</strong></p>
          <p>Altura: <strong>${data.height / 10} m</strong></p>
        </div>
      </div>
    </article>
  `;
}

buscarPokemon("charizard");