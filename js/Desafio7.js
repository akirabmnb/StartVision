let saldo = 2000;       // presupuesto inicial mensual
const objetivo = 500;   // meta de ahorro
let ronda = 0;

// 🔹 Preguntas: 8-9 decisiones de gasto
const preguntas = [
  {
    texto: "Semana 1: Te ofrecen un plan de streaming anual",
    opciones: [
      { texto: "📺 Comprar ($300)", costo: 300 },
      { texto: "📺 Compartir cuenta con amigos ($100)", costo: 100 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 1: Salida a restaurante con amigos",
    opciones: [
      { texto: "🍕 Cena completa ($400)", costo: 400 },
      { texto: "🍲 Cena casera compartida ($150)", costo: 150 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 2: Oferta de ropa",
    opciones: [
      { texto: "👕 Playera + pantalón ($500)", costo: 500 },
      { texto: "👕 Solo playera básica ($200)", costo: 200 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 2: Transporte",
    opciones: [
      { texto: "🚗 Taxi diario ($300)", costo: 300 },
      { texto: "🚌 Transporte público ($120)", costo: 120 },
      { texto: "🚶 Caminar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 3: Cine + comida",
    opciones: [
      { texto: "🎬 Cine + combo ($250)", costo: 250 },
      { texto: "🎬 Solo cine ($120)", costo: 120 },
      { texto: "📺 Película en casa ($40)", costo: 40 }
    ]
  },
  {
    texto: "Semana 3: Compras compulsivas",
    opciones: [
      { texto: "🎮 Videojuego nuevo ($600)", costo: 600 },
      { texto: "📚 Libro ($200)", costo: 200 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 4: Fiesta de fin de mes",
    opciones: [
      { texto: "🎉 Salida completa ($500)", costo: 500 },
      { texto: "🥤 Reunión sencilla en casa ($150)", costo: 150 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 4: Tentación final",
    opciones: [
      { texto: "👟 Comprar tenis de marca ($700)", costo: 700 },
      { texto: "👟 Tenis genéricos ($300)", costo: 300 },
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
    window.location.href = "Desafio7Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

// 🔹 Iniciar
mostrarPregunta();
