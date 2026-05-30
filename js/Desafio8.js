let saldo = 2000;       // presupuesto inicial mensual
const objetivo = 600;   // meta de ahorro
let ronda = 0;

const preguntas = [
  {
    texto: "Semana 1: Te ofrecen un celular nuevo",
    opciones: [
      { texto: "📱 Celular de lujo ($800)", costo: 800 },
      { texto: "📱 Celular básico ($400)", costo: 400 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 1: Curso en línea",
    opciones: [
      { texto: "📚 Curso pago ($300)", costo: 300 },
      { texto: "📚 Curso gratuito ($0)", costo: 0 },
      { texto: "🚫 No invertir ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 2: Salida con amigos",
    opciones: [
      { texto: "🍕 Restaurante caro ($500)", costo: 500 },
      { texto: "🍲 Cena casera ($150)", costo: 150 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 2: Comprar ropa",
    opciones: [
      { texto: "👕 Outfit de marca ($600)", costo: 600 },
      { texto: "👕 Ropa básica ($250)", costo: 250 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 3: Inversión en laptop",
    opciones: [
      { texto: "💻 Laptop gamer ($1000)", costo: 1000 },
      { texto: "💻 Laptop básica ($500)", costo: 500 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 3: Fiesta de cumpleaños",
    opciones: [
      { texto: "🎉 Fiesta grande ($700)", costo: 700 },
      { texto: "🥤 Reunión sencilla ($200)", costo: 200 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 4: Suscripción mensual",
    opciones: [
      { texto: "🎮 Videojuego premium ($300)", costo: 300 },
      { texto: "📺 Streaming básico ($150)", costo: 150 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  },
  {
    texto: "Semana 4: Última decisión",
    opciones: [
      { texto: "👟 Tenis de marca ($500)", costo: 500 },
      { texto: "👟 Tenis genéricos ($250)", costo: 250 },
      { texto: "🚫 No gastar ($0)", costo: 0 }
    ]
  }
];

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

function finalizarJuego() {
  if (saldo >= objetivo) {
    window.location.href = "Desafio8Ganar.php";
  } else {
    window.location.href = "DesafioPerder.php";
  }
}

mostrarPregunta();
