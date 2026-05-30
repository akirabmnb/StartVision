let ahorro = 0;        // dinero guardado
const objetivo = 100;  // meta de ahorro
let ronda = 0;

// 🔹 Preguntas: decidir ahorrar o gastar
const preguntas = [
  {
    texto: "Ves una oferta de playera en línea ($40). ¿Qué haces?",
    opciones: [
      { texto: "🛒 Comprar compulsivamente", ahorroExtra: 0 },
      { texto: "💰 Guardar esos $40", ahorroExtra: 40 }
    ]
  },
  {
    texto: "Encuentras un videojuego en descuento ($30). ¿Qué haces?",
    opciones: [
      { texto: "🎮 Comprar por impulso", ahorroExtra: 0 },
      { texto: "💰 Guardar esos $30", ahorroExtra: 30 }
    ]
  },
  {
    texto: "Pasas por una tienda de dulces ($20). ¿Qué haces?",
    opciones: [
      { texto: "🍬 Comprar dulces", ahorroExtra: 0 },
      { texto: "💰 Guardar esos $20", ahorroExtra: 20 }
    ]
  },
  {
    texto: "Te ofrecen un accesorio barato ($25). ¿Qué haces?",
    opciones: [
      { texto: "👜 Comprar por gusto", ahorroExtra: 0 },
      { texto: "💰 Guardar esos $25", ahorroExtra: 25 }
    ]
  },
  {
    texto: "Ves un café caro ($15). ¿Qué haces?",
    opciones: [
      { texto: "☕ Comprar café", ahorroExtra: 0 },
      { texto: "💰 Guardar esos $15", ahorroExtra: 15 }
    ]
  }
];

// 🔹 Mostrar pregunta
function mostrarPregunta() {
  const p = preguntas[ronda];
  document.getElementById("texto-pregunta").textContent = p.texto;

  const contenedor = document.getElementById("respuestas");
  contenedor.innerHTML = "";

  p.opciones.forEach(op => {
    const btn = document.createElement("button");
    btn.textContent = op.texto;
    btn.className = "btn-respuesta";
    btn.onclick = () => elegirRespuesta(op.ahorroExtra);
    contenedor.appendChild(btn);
  });
}

// 🔹 Elegir respuesta
function elegirRespuesta(ahorroExtra) {
  ahorro += ahorroExtra;
  document.getElementById("ahorro").textContent = "Ahorro acumulado: $" + ahorro;

  ronda++;
  if (ronda < preguntas.length) {
    mostrarPregunta();
  } else {
    finalizarJuego();
  }
}

// 🔹 Final del juego
function finalizarJuego() {
  if (ahorro >= objetivo) {
    window.location.href = "Desafio5Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar
mostrarPregunta();
