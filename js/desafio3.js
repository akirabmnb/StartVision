let ahorro = 0;        // dinero guardado
const objetivo = 100;  // meta de ahorro
let ronda = 0;

// 🔹 Preguntas tipo "te sobró cambio"
const preguntas = [
  {
    texto: "Tu mamá te da $40 para tortillas, sobran $10. ¿Qué haces?",
    opciones: [
      { texto: "🍬 Gastar en dulces ($10)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($10)", ahorro: 10 }
    ]
  },
  {
    texto: "Te dan $50 para pan, sobran $15. ¿Qué haces?",
    opciones: [
      { texto: "🥤 Comprar refresco ($15)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($15)", ahorro: 15 }
    ]
  },
  {
    texto: "Te dan $30 para leche, sobran $5. ¿Qué haces?",
    opciones: [
      { texto: "🍪 Comprar galletas ($5)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($5)", ahorro: 5 }
    ]
  },
  {
    texto: "Te dan $100 para mandado, sobran $20. ¿Qué haces?",
    opciones: [
      { texto: "🍔 Comer comida rápida ($20)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($20)", ahorro: 20 }
    ]
  },
  {
    texto: "Te dan $60 para frutas, sobran $10. ¿Qué haces?",
    opciones: [
      { texto: "🍫 Comprar chocolate ($10)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($10)", ahorro: 10 }
    ]
  },
  {
    texto: "Te dan $80 para verduras, sobran $15. ¿Qué haces?",
    opciones: [
      { texto: "🍟 Comprar papas fritas ($15)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($15)", ahorro: 15 }
    ]
  },
  {
    texto: "Te dan $120 para carne, sobran $25. ¿Qué haces?",
    opciones: [
      { texto: "🍕 Comprar pizza ($25)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($25)", ahorro: 25 }
    ]
  },
  {
    texto: "Te dan $70 para pan dulce, sobran $10. ¿Qué haces?",
    opciones: [
      { texto: "🍩 Comprar donas ($10)", ahorro: 0 },
      { texto: "💰 Guardar el cambio ($10)", ahorro: 10 }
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
    btn.onclick = () => elegirRespuesta(op.ahorro);
    contenedor.appendChild(btn);
  });
}

// 🔹 Elegir respuesta
function elegirRespuesta(ahorroExtra) {
  ahorro += ahorroExtra;
  document.getElementById("saldo").textContent = "Saldo guardado: $" + ahorro;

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
    window.location.href = "Desafio3Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar
mostrarPregunta();
