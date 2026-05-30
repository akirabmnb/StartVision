let saldo = 500;       // saldo inicial
const objetivo = 100;  // meta de ahorro
let ronda = 0;         // contador de preguntas

// 🔹 Preguntas y respuestas
const preguntas = [
  {
    texto: "¿Qué harías un lunes cansado después de clases?",
    opciones: [
      { texto: "🍔 Comprar comida rápida ($100)", costo: 100 },
      { texto: "🍳 Cocinar en casa ($50)", costo: 50 },
      { texto: "❌ No comer nada ($0)", costo: 0 }
    ]
  },
  {
    texto: "Tus amigos quieren ir a un restaurante",
    opciones: [
      { texto: "🍔 Ir con ellos ($150)", costo: 150 },
      { texto: "🍲 Cocinar en casa e invitarlos ($80)", costo: 80 },
      { texto: "🚫 No salir ($0)", costo: 0 }
    ]
  },
  {
    texto: "Tienes poco tiempo antes de estudiar",
    opciones: [
      { texto: "🌭 Hot dog rápido ($90)", costo: 90 },
      { texto: "🍳 Hacer huevos en casa ($40)", costo: 40 },
      { texto: "🥤 Solo refresco ($20)", costo: 20 }
    ]
  },
  {
    texto: "Quieres premiarte por tu semana",
    opciones: [
      { texto: "🍟 Combo de comida rápida ($150)", costo: 150 },
      { texto: "🍝 Cena casera especial ($100)", costo: 100 },
      { texto: "🚫 No gastar nada y dormir ($0)", costo: 0 }
    ]
  },
  {
    texto: "Sábado: ¿cómo cierras la semana?",
    opciones: [
      { texto: "🍕 Salir por pizza ($120)", costo: 120 },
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
    // ✅ Lleva a la página con el botón de puntos
    window.location.href = "desafio2Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar juego
mostrarPregunta();
