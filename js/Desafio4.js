let saldo = 1500;       // presupuesto inicial
const objetivo = 1500;  // meta: gastar menos de esto
let gastoTotal = 0;
let ronda = 0;

// 🔹 Preguntas: cada ronda es una prenda
const preguntas = [
  {
    texto: "Camisa: ¿Cuál eliges?",
    opciones: [
      { texto: "👕 Marca reconocida ($600)", costo: 600 },
      { texto: "👕 Básica ($350)", costo: 350 },
      { texto: "👕 Segunda mano ($250)", costo: 250 }
    ]
  },
  {
    texto: "Pantalón: ¿Cuál eliges?",
    opciones: [
      { texto: "👖 Jeans de marca ($700)", costo: 700 },
      { texto: "👖 Jeans básicos ($400)", costo: 400 },
      { texto: "👖 Segunda mano ($200)", costo: 200 }
    ]
  },
  {
    texto: "Zapatos: ¿Cuál eliges?",
    opciones: [
      { texto: "👟 Tenis de marca ($1000)", costo: 1000 },
      { texto: "👟 Tenis genéricos ($500)", costo: 500 },
      { texto: "👟 Usados en buen estado ($300)", costo: 300 }
    ]
  },
  {
    texto: "Accesorio extra (opcional):",
    opciones: [
      { texto: "👔 Cinturón de marca ($300)", costo: 300 },
      { texto: "👔 Cinturón sencillo ($150)", costo: 150 },
      { texto: "🚫 No comprar ($0)", costo: 0 }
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
    btn.onclick = () => elegirRespuesta(op.costo);
    contenedor.appendChild(btn);
  });
}

// 🔹 Elegir respuesta
function elegirRespuesta(costo) {
  gastoTotal += costo;
  saldo -= costo;
  document.getElementById("saldo").textContent = "Saldo restante: $" + saldo;

  ronda++;
  if (ronda < preguntas.length) {
    mostrarPregunta();
  } else {
    finalizarJuego();
  }
}

// 🔹 Final del juego
function finalizarJuego() {
  if (gastoTotal <= objetivo - 20) { // margen de 20-40 pesos a favor
    window.location.href = "Desafio4Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar
mostrarPregunta();
