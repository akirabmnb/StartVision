let saldo = 500;       // presupuesto inicial
const objetivo = 100;  // meta de ahorro
let ronda = 0;

// 🔹 Preguntas: decisiones de gasto por día
const preguntas = [
  {
    texto: "Lunes: ¿Cómo empiezas la semana?",
    opciones: [
      { texto: "🍔 Comer fuera ($120)", costo: 120 },
      { texto: "🍳 Cocinar en casa ($60)", costo: 60 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Martes: Te ofrecen un cine con amigos",
    opciones: [
      { texto: "🎬 Ir al cine ($150)", costo: 150 },
      { texto: "📺 Ver película en casa ($40)", costo: 40 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Miércoles: Quieres un snack",
    opciones: [
      { texto: "🍫 Comprar chocolate ($50)", costo: 50 },
      { texto: "🍎 Comer fruta en casa ($20)", costo: 20 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Jueves: Tus amigos quieren salir a cenar",
    opciones: [
      { texto: "🍕 Cena en restaurante ($200)", costo: 200 },
      { texto: "🍲 Cena casera compartida ($80)", costo: 80 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Viernes: Último día de la semana",
    opciones: [
      { texto: "👟 Comprar accesorios ($100)", costo: 100 },
      { texto: "📚 Ahorrar para libros ($50)", costo: 50 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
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
  if (saldo >= objetivo) {
    window.location.href = "Desafio6Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar
mostrarPregunta();
