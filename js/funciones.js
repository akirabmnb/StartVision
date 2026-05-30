// Función para abrir/cerrar el menú lateral 
function desplazarmenu() {
    const MenuLateral = document.getElementById("MenuLateral"); // obtenemos el menú lateral
    const menuBtn = document.getElementById("menuBtn");         // obtenemos el botón ☰
    MenuLateral.classList.toggle("open");                       // se cambia la clase "open" (abre/cierra menú)

    // Si el menú está abierto cambiamos el ícono a ✖ si no se deja en ☰
    if (MenuLateral.classList.contains("open")) {
      menuBtn.textContent = "✖";
    } else {
      menuBtn.textContent = "☰";
    }
}

// Función para marcar la pagina activo en el menú lateral 
const links = document.querySelectorAll('.MenuLateral a');
links.forEach(link => {
  // Si el href del link coincide con la URL actual, se le agrega la clase "activo"
  if (link.href === window.location.href) {
    link.classList.add('activo');
  }
});



// Función para limpiar el formulario de registro 
function limpiarFormulario() {
  // Resetea todos los campos del formulario con id="formRegistro"
  document.getElementById("formRegistro").reset();
}


// Funciones de la calculadora  
function escribir(n){
    // Agrega el número o símbolo al final de la caja de texto
    var caja = document.getElementById("captura").value;
    document.getElementById("captura").value = caja + n;
}

function borrar(){
    // Borra todo el contenido de la caja
    document.getElementById("captura").value = '';
}

function quitar(){
    // Elimina el último carácter escrito en la caja
    var caja = document.getElementById("captura").value;
    document.getElementById("captura").value = caja.slice(0, -1);
}

function calcular(){
    // Evalúa el contenido de la caja
    var caja = document.getElementById("captura").value;

    // Si contiene %, lo convierte a número dividido entre 100
    if(caja.includes('%')){
        var numero = parseFloat(caja.replace('%',''));
        document.getElementById("captura").value = numero / 100;
    } else {
        // eval() interpreta la operación matemática escrita
        document.getElementById("captura").value = eval(caja);
    }
}




// --- Función de la calculadora de ahorro ---
function calcularAhorro(){
  const meta = parseFloat(document.getElementById("meta").value);       // meta total a ahorrar
  const cantidad = parseFloat(document.getElementById("cantidad").value); // cantidad que se ahorra cada vez
  const frecuencia = document.getElementById("frecuencia").value;       // frecuencia seleccionada
  const resultadoDiv = document.getElementById("resultado");            // div donde se muestra el resultado

  // Validación los numeros no se puede se muestra un mensaje
  if(isNaN(meta) || isNaN(cantidad) || cantidad <= 0){
    resultadoDiv.innerText = "Por favor ingrese una operación valida.";
    return;
  }

  // Número de aportes necesarios para llegar a la meta
  let aportes = meta / cantidad;
  let textoFrecuencia = "";
  let diasTotales = 0;

  // Dependiendo de la frecuencia, calculamos los días totales
  switch(frecuencia){
    case "diario": textoFrecuencia = "cada día"; diasTotales = aportes; break;
    case "semanal": textoFrecuencia = "cada semana"; diasTotales = aportes * 7; break;
    case "quincenal": textoFrecuencia = "cada quincena"; diasTotales = aportes * 15; break;
    case "mensual": textoFrecuencia = "cada mes"; diasTotales = aportes * 30; break;
  }

  // Convertimos los días totales a semanas y días
  const semanas = Math.floor(diasTotales / 7);
  const diasRestantes = Math.floor(diasTotales % 7);

  // Mostramos el resultado dinámico en el div
  resultadoDiv.innerHTML = `
    Si ahorras <strong>$${cantidad}</strong> ${textoFrecuencia},<br>
    tardarás <strong>${aportes.toFixed(0)} ${frecuencia === "diario" ? "días" : "veces"}</strong> 
    en juntar <strong>$${meta}</strong>.<br><br>
    Lo que es a: <strong>${semanas} semana(s) y ${diasRestantes} día(s)</strong>.
  `;
}



function toggleMenu() {
  var menu = document.getElementById("menuUsuario");
  if (menu.style.display === "block") {
    menu.style.display = "none";
  } else {
    menu.style.display = "block";
  }
}


