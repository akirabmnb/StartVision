let saldo = 500;       // saldo inicial
const objetivo = 100;  // meta de ahorro al final de la semana
let ronda = 0;         // contador de días/preguntas

// 🔹 Preguntas y respuestas (5 días de la semana)
const preguntas = [
  {
    texto: "Lunes: ¿Cómo empiezas la semana?",
    opciones: [
      { texto: "☕ Café caro en cafetería ($80)", costo: 80 },
      { texto: "🥤 Café en casa ($20)", costo: 20 },
      { texto: "🚫 No gastar nada ($0)", costo: 0 }
    ]
  },
  {
    texto: "Martes: Tus amigos quieren salir por tacos",
    opciones: [
      { texto: "🌮 Ir con ellos ($120)", costo: 120 },
      { texto: "🍲 Cocinar en casa e invitarlos ($60)", costo: 60 },
      { texto: "🚫 No salir ($0)", costo: 0 }
    ]
  },
  {
    texto: "Miércoles: Estás cansado después de clases",
    opciones: [
      { texto: "🍔 Comprar comida rápida ($100)", costo: 100 },
      { texto: "🍳 Cocinar algo sencillo ($40)", costo: 40 },
      { texto: "🚫 Dormir sin gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Jueves: Quieres un snack",
    opciones: [
      { texto: "🍫 Comprar chocolate ($50)", costo: 50 },
      { texto: "🍎 Comer fruta en casa ($15)", costo: 15 },
      { texto: "🚫 No comprar nada ($0)", costo: 0 }
    ]
  },
  {
    texto: "Viernes: Último día de la semana",
    opciones: [
      { texto: "🍕 Salir por pizza ($150)", costo: 150 },
      { texto: "🥗 Preparar ensalada en casa ($40)", costo: 40 },
      { texto: "🚫 No gastar nada ($0)", costo: 0 }
    ]
  }
];

// 🔹 Mostrar pregunta actual
function mostrarPregunta() {
  const p = preguntas[ronda];
  document.getElementById("texto-pregunta").textContent = p.texto;

  const contenedor = document.getElementById("respuestas");
  contenedor.innerHTML = ""; // limpiar botones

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
  document.getElementById("saldo").textContent = "Saldo: $" + saldo;

  ronda++;
  if (ronda < preguntas.length) {
    mostrarPregunta();
  } else {
    finalizarJuego();
  }
}

// 🔹 Final del juego
function finalizarJuego() {
  const resultado = (saldo >= objetivo) ? "ganaste" : "perdiste";

  if (resultado === "ganaste") {
    window.location.href = "Desafio1Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar juego
mostrarPregunta();
