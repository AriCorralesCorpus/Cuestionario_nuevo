// // Array con los reactivos (cada reactivo es un objeto con pregunta, opciones y respuesta correcta)
// const reactivos = [
//   {
//     "pregunta": "Desarrolle el siguiente ejercicio  4x^3 - 2x^2y + 6xy - 2x^3 - 2xy + 3xy^2  y elija la opción que muestra la respuesta correcta:",
//     "opciones": [
//       "2𝑥^3 − 2𝑥^2𝑦 + 4𝑥𝑦 + 3𝑥𝑦^2",
//       "4𝑥^3 + 𝑥^2𝑦 + 8𝑥𝑦 + 3𝑦^2",
//       "6𝑥^3 + 6𝑥𝑦 + 𝑥𝑦^2 − 2𝑥𝑦",
//       "2𝑥^3 + 2𝑥^2𝑦 − 4𝑥𝑦 + 3𝑥𝑦^2"
//     ],
//     "respuestaCorrecta": "2𝑥^3 − 2𝑥^2𝑦 + 4𝑥𝑦 + 3𝑥𝑦^2"
//   },
//   {
//     "pregunta": "De 3x + 2y - 5 restar -4x + y - 3",
//     "opciones": [
//       "-x + 3y - 2",
//       "-x - y − 8",
//       "7x + y − 2",
//       "-x + 3y + 8"
//     ],
//     "respuestaCorrecta": "7x + y − 2"
//   },
//   {
//     "pregunta": "Resuelva la siguiente operación con fracciones 5/4 + 1/3 =",
//     "opciones": ["6/7", "6/12", "7/12", "19/12"],
//     "respuestaCorrecta": "19/12"
//   },
//   {
//     "pregunta": "Resuelva la siguiente operación con fracciones 5/4 - 1/3 =",
//     "opciones": ["4/7", "11/12", "3/4", "−11/12"],
//     "respuestaCorrecta": "11/12"
//   },
//   {
//     "pregunta": "Resuelva la siguiente multiplicación de monomios 2x^2y * 3x^3y =",
//     "opciones": ["6𝑥^³𝑦^²", "6𝑥^⁵𝑦^²", "6𝑥^⁵2𝑦", "6𝑥^³2𝑦"],
//     "respuestaCorrecta": "6𝑥^⁵𝑦^²"
//   },
//   {
//     "pregunta": "Encuentre el valor final del siguiente ejercicio 12x + 4 [6 - (3x + 2)]",
//     "opciones": ["15x + 26", "24x + 26", "16", "−36𝑥^² + 16"],
//     "respuestaCorrecta": "16"
//   },
//   {
//     "pregunta": "Despejar la constante de los gases ideales ( R ) de la siguiente ecuación  PV=nRT ",
//     "opciones": [
//       "R = PV / nT",
//       "R = PV / nTR",
//       "R = PV − n / T",
//       "R = PV − nT"
//     ],
//     "respuestaCorrecta": "R = PV / nT"
//   },
//   {
//     "pregunta": "Identifique las Unidades del Sistema Internacional:",
//     "opciones": [
//       "Kg, m, A, mol, °C, Volt, Pascal",
//       "m, s, g, cd, K, mol, atm",
//       "m, s, Kg, A, cd, mol, K",
//       "°C, g, s, A, Watt, Volt, Kg"
//     ],
//     "respuestaCorrecta": "m, s, g, cd, K, mol, atm"
//   },
//   {
//     "pregunta": "Indique la notación científica de la siguientes dos cantidades 1370000 y 0.0000405",
//     "opciones": [
//       "13.7 ×10^5 y 40.5 ×10^-6",
//       "1.37 ×10^6 y 40.5 ×10^-6",
//       "137 ×10^4 y 405 ×10^-4",
//       "1.37 ×10^6 y 4.05 ×10^-5"
//     ],
//     "respuestaCorrecta": "1.37 ×10^6 y 4.05 ×10^-5"
//   },
//   {
//     "pregunta": "Realice la siguiente conversión de unidades para velocidad 45 km/h a m/s",
//     "opciones": ["45000 m/s", "0.0045 m/s", "12.5 m/s", "22.5 m/s"],
//     "respuestaCorrecta": "12.5 m/s"
//   },
//   {
//     "pregunta": "El siguiente vector está en coordenadas polares (5, 143°), encontrar sus componentes en “x” y en “y”:",
//     "opciones": ["−3,−4", "3,4", "4,−3", "−4,3"],
//     "respuestaCorrecta": "−4,3"
//   },
//   {
//     "pregunta": "¿Qué establece el teorema de Pitágoras?",
//     "opciones": ["El perímetro de un triángulo", "La suma de ángulos interiores", "a + b = c", "a^² + b^² = c^²"],
//     "respuestaCorrecta": "a^² + b^² = c^²"
//   },
//   {
//     "pregunta": "¿Qué razón trigonométrica se define como 'cateto opuesto entre hipotenusa'?",
//     "opciones": ["seno Θ", "coseno Θ", "tan Θ", "cosecante Θ"],
//     "respuestaCorrecta": "seno Θ"
//   },
//   {
//     "pregunta": "¿Cuántos grados tiene un triángulo rectángulo en su ángulo recto?",
//     "opciones": ["60°", "30°", "90°", "45°"],
//     "respuestaCorrecta": "90°"
//   },
//   {
//     "pregunta": " Si un triángulo tiene un ángulo recto, ¿cómo se llama el lado opuesto a ese ángulo?",
//     "opciones": ["Cateto adyacente", "Hipotenusa", "Cateto opuesto", "Altura"],
//     "respuestaCorrecta": "Hipotenusa"
//   },
//   {
//     "pregunta": "¿Cuál es la suma de los tres ángulos interiores de cualquier triángulo?",
//     "opciones": ["180°", "360°", "120°", "240°"],
//     "respuestaCorrecta": "180°"
//   },
//   {
//     "pregunta": "¿Cuál es la media (promedio) de los datos: 4, 8, 6, 10, 2?",
//     "opciones": ["5", "6", "7", "8"],
//     "respuestaCorrecta": "6"
//   },
//   {
//     "pregunta": "¿Qué es una variable cualitativa?",
//     "opciones": [
//       "Una variable que se mide numéricamente",
//       "Una variable que es siempre positiva",
//       "Una variable que sólo toma valores enteros",
//       "Una variable que describe características o cualidades"
//     ],
//     "respuestaCorrecta": "Una variable que describe características o cualidades"
//   },
//   {
//     "pregunta": "¿Qué instrumento se utiliza para medir longitudes pequeñas con gran precisión?",
//     "opciones": ["Regla", "Micrómetro", "Cinta métrica", "Balanza"],
//     "respuestaCorrecta": "Micrómetro"
//   },
//   {
//     "pregunta": "Si un objeto mide 12.5 cm, ¿cuántos milímetros mide?",
//     "opciones": ["125 mm", "12.5 mm", "1.25 mm", "0.125 mm"],
//     "respuestaCorrecta": "125 mm"
//   },
//   {
//     "pregunta": "Símbolo de una resistencia eléctrica ",
//     "opciones": [
//       "/imagenes/a.jpg",
//     "/imagenes/b.jpg",
//     "/imagenes/c.jpg",
//     "/imagenes/d.jpg"
//     ],
//     "respuestaCorrecta": "../backend/imagenes/c.jpg"
//   },
//   {
//     "pregunta": "¿Qué es un algoritmo?",
//     "opciones": [
//       "Un tipo de computadora",
//       "Un error en el código",
//       "Un conjunto de instrucciones ordenadas para resolver un problema",
//       "Un lenguaje de programación"
//     ],
//     "respuestaCorrecta": "Un conjunto de instrucciones ordenadas para resolver un problema"
//   },
//   {
//     "pregunta": "¿Cuál es la extensión común de un archivo de código en Python?",
//     "opciones": [".py", ".exe", ".doc", ".txt"],
//     "respuestaCorrecta": ".py"
//   },
//   {
//     "pregunta": "¿Qué es un bucle (loop) en programación?",
//     "opciones": [
//       "Una función que se llama a sí misma",
//       "Un error en el código",
//       "Un conjunto de instrucciones que se ejecutan repetidamente",
//       "Un comentario largo"
//     ],
//     "respuestaCorrecta": "Un conjunto de instrucciones que se ejecutan repetidamente"
//   },
//   {
//     "pregunta": "¿Qué significa “compilar” un programa?",
//     "opciones": [
//       "Ejecutar el programa directamente",
//       "Traducir código fuente a lenguaje máquina para que la computadora lo entienda",
//       "Escribir el código en un editor de texto",
//       "Guardar el archivo en una carpeta"
//     ],
//     "respuestaCorrecta": "Traducir código fuente a lenguaje máquina para que la computadora lo entienda"
//   },
//   {
//     "pregunta": "¿Qué es un “bug” en programación?",
//     "opciones": [
//       "Un programa terminado",
//       "Un error o fallo en código",
//       "Un tipo de variable",
//       "Un lenguaje de programación"
//     ],
//     "respuestaCorrecta": "Un error o fallo en código"
//   },
//   {
//     "pregunta": "¿Qué es un navegador web?",
//     "opciones": [
//       "Un programa para editar fotos",
//       "Una aplicación para enviar correos electrónicos",
//       "Un sistema operativo ",
//       "Un software para acceder a páginas de internet"
//     ],
//     "respuestaCorrecta": "Un software para acceder a páginas de internet"
//   },
//   {
//     "pregunta": "¿Qué es un “archivo adjunto” en un correo electrónico?",
//     "opciones": [
//       "Un mensaje de texto",
//       "Un enlace a una página web",
//       "Un documento o archivo que se envía junto con el correo",
//       "Un contacto guardado"
//     ],
//     "respuestaCorrecta": "Un documento o archivo que se envía junto con el correo"
//   },
//   {
//     "pregunta": "¿Qué significa “URL”?",
//     "opciones": [
//       "Unidad de Red Local",
//       "Uniform Resource Locator (localizador uniforme de recursos)",
//       "Usuario Registrado en Línea",
//       "Unidad de Recursos Lógicos"
//     ],
//     "respuestaCorrecta": "Uniform Resource Locator (localizador uniforme de recursos)"
//   },
//   {
//     "pregunta": "¿Qué significa IP en redes?",
//     "opciones": [
//       "Internet Protocol (Protocolo de Internet)",
//       "Internet Page",
//       "Internal Program",
//       "Input Process"
//     ],
//     "respuestaCorrecta": "Internet Protocol (Protocolo de Internet)"
//   }
// ];

// // Función para aleatorizar los reactivos
// function aleatorizarReactivos() {
//     return reactivos.sort(() => Math.random() - 0.5);
// }
// Array con los reactivos (cada reactivo es un objeto con pregunta, opciones y el índice de la respuesta correcta)
const reactivos = [
  {
    "pregunta": "Desarrolle el siguiente ejercicio  4x^3 - 2x^2y + 6xy - 2x^3 - 2xy + 3xy^2  y elija la opción que muestra la respuesta correcta:",
    "opciones": [
      "2𝑥^3 − 2𝑥^2𝑦 + 4𝑥𝑦 + 3𝑥𝑦^2",
      "4𝑥^3 + 𝑥^2𝑦 + 8𝑥𝑦 + 3𝑦^2",
      "6𝑥^3 + 6𝑥𝑦 + 𝑥𝑦^2 − 2𝑥𝑦",
      "2𝑥^3 + 2𝑥^2𝑦 − 4𝑥𝑦 + 3𝑥𝑦^2"
    ],
    "correcta": 0
  },
  {
    "pregunta": "De 3x + 2y - 5 restar -4x + y - 3",
    "opciones": [
      "-x + 3y - 2",
      "-x - y − 8",
      "7x + y − 2",
      "-x + 3y + 8"
    ],
    "correcta": 2
  },
  {
    "pregunta": "Resuelva la siguiente operación con fracciones 5/4 + 1/3 =",
    "opciones": ["6/7", "6/12", "7/12", "19/12"],
    "correcta": 3
  },
  {
    "pregunta": "Resuelva la siguiente operación con fracciones 5/4 - 1/3 =",
    "opciones": ["4/7", "11/12", "3/4", "−11/12"],
    "correcta": 1
  },
  {
    "pregunta": "Resuelva la siguiente multiplicación de monomios 2x^2y * 3x^3y =",
    "opciones": ["6𝑥^³𝑦^²", "6𝑥^⁵𝑦^²", "6𝑥^⁵2𝑦", "6𝑥^³2𝑦"],
    "correcta": 1
  },
  {
    "pregunta": "Encuentre el valor final del siguiente ejercicio 12x + 4 [6 - (3x + 2)]",
    "opciones": ["15x + 26", "24x + 26", "16", "−36𝑥^² + 16"],
    "correcta": 2
  },
  {
    "pregunta": "Despejar la constante de los gases ideales ( R ) de la siguiente ecuación  PV=nRT ",
    "opciones": [
      "R = PV / nT",
      "R = PV / nTR",
      "R = PV − n / T",
      "R = PV − nT"
    ],
    "correcta": 0
  },
  {
    "pregunta": "Identifique las Unidades del Sistema Internacional:",
    "opciones": [
      "Kg, m, A, mol, °C, Volt, Pascal",
      "m, s, g, cd, K, mol, atm",
      "m, s, Kg, A, cd, mol, K",
      "°C, g, s, A, Watt, Volt, Kg"
    ],
    "correcta": 1
  },
  {
    "pregunta": "Indique la notación científica de la siguientes dos cantidades 1370000 y 0.0000405",
    "opciones": [
      "13.7 ×10^5 y 40.5 ×10^-6",
      "1.37 ×10^6 y 40.5 ×10^-6",
      "137 ×10^4 y 405 ×10^-4",
      "1.37 ×10^6 y 4.05 ×10^-5"
    ],
    "correcta": 3
  },
  {
    "pregunta": "Realice la siguiente conversión de unidades para velocidad 45 km/h a m/s",
    "opciones": ["45000 m/s", "0.0045 m/s", "12.5 m/s", "22.5 m/s"],
    "correcta": 2
  },
  {
    "pregunta": "El siguiente vector está en coordenadas polares (5, 143°), encontrar sus componentes en “x” y en “y”:",
    "opciones": ["−3,−4", "3,4", "4,−3", "−4,3"],
    "correcta": 3
  },
  {
    "pregunta": "¿Qué establece el teorema de Pitágoras?",
    "opciones": ["El perímetro de un triángulo", "La suma de ángulos interiores", "a + b = c", "a^² + b^² = c^²"],
    "correcta": 3
  },
  {
    "pregunta": "¿Qué razón trigonométrica se define como 'cateto opuesto entre hipotenusa'?",
    "opciones": ["seno Θ", "coseno Θ", "tan Θ", "cosecante Θ"],
    "correcta": 0
  },
  {
    "pregunta": "¿Cuántos grados tiene un triángulo rectángulo en su ángulo recto?",
    "opciones": ["60°", "30°", "90°", "45°"],
    "correcta": 2
  },
  {
    "pregunta": "Si un triángulo tiene un ángulo recto, ¿cómo se llama el lado opuesto a ese ángulo?",
    "opciones": ["Cateto adyacente", "Hipotenusa", "Cateto opuesto", "Altura"],
    "correcta": 1
  },
  {
    "pregunta": "¿Cuál es la suma de los tres ángulos interiores de cualquier triángulo?",
    "opciones": ["180°", "360°", "120°", "240°"],
    "correcta": 0
  },
  {
    "pregunta": "¿Cuál es la media (promedio) de los datos: 4, 8, 6, 10, 2?",
    "opciones": ["5", "6", "7", "8"],
    "correcta": 1
  },
  {
    "pregunta": "¿Qué es una variable cualitativa?",
    "opciones": [
      "Una variable que se mide numéricamente",
      "Una variable que es siempre positiva",
      "Una variable que sólo toma valores enteros",
      "Una variable que describe características o cualidades"
    ],
    "correcta": 3
  },
  {
    "pregunta": "¿Qué instrumento se utiliza para medir longitudes pequeñas con gran precisión?",
    "opciones": ["Regla", "Micrómetro", "Cinta métrica", "Balanza"],
    "correcta": 1
  },
  {
    "pregunta": "Si un objeto mide 12.5 cm, ¿cuántos milímetros mide?",
    "opciones": ["125 mm", "12.5 mm", "1.25 mm", "0.125 mm"],
    "correcta": 0
  },
  {
    "pregunta": "Símbolo de una resistencia eléctrica ",
    "opciones": [
      "imagenes/a.jpg",
      "imagenes/b.jpg",
      "imagenes/c.jpg",
      "imagenes/d.jpg"
    ],
    "correcta": 2
  },
  {
    "pregunta": "¿Qué es un algoritmo?",
    "opciones": [
      "Un tipo de computadora",
      "Un error en el código",
      "Un conjunto de instrucciones ordenadas para resolver un problema",
      "Un lenguaje de programación"
    ],
    "correcta": 2
  },
  {
    "pregunta": "¿Cuál es la extensión común de un archivo de código en Python?",
    "opciones": [".py", ".exe", ".doc", ".txt"],
    "correcta": 0
  },
  {
    "pregunta": "¿Qué es un bucle (loop) en programación?",
    "opciones": [
      "Una función que se llama a sí misma",
      "Un error en el código",
      "Un conjunto de instrucciones que se ejecutan repetidamente",
      "Un comentario largo"
    ],
    "correcta": 2
  },
  {
    "pregunta": "¿Qué significa “compilar” un programa?",
    "opciones": [
      "Ejecutar el programa directamente",
      "Traducir código fuente a lenguaje máquina para que la computadora lo entienda",
      "Escribir el código en un editor de texto",
      "Guardar el archivo en una carpeta"
    ],
    "correcta": 1
  },
  {
    "pregunta": "¿Qué es un “bug” en programación?",
    "opciones": [
      "Un programa terminado",
      "Un error o fallo en código",
      "Un tipo de variable",
      "Un lenguaje de programación"
    ],
    "correcta": 1
  },
  {
    "pregunta": "¿Qué es un navegador web?",
    "opciones": [
      "Un programa para editar fotos",
      "Una aplicación para enviar correos electrónicos",
      "Un sistema operativo ",
      "Un software para acceder a páginas de internet"
    ],
    "correcta": 3
  },
  {
    "pregunta": "¿Qué es un “archivo adjunto” en un correo electrónico?",
    "opciones": [
      "Un mensaje de texto",
      "Un enlace a una página web",
      "Un documento o archivo que se envía junto con el correo",
      "Un contacto guardado"
    ],
    "correcta": 2
  },
  {
    "pregunta": "¿Qué significa “URL”?",
    "opciones": [
      "Unidad de Red Local",
      "Uniform Resource Locator (localizador uniforme de recursos)",
      "Usuario Registrado en Línea",
      "Unidad de Recursos Lógicos"
    ],
    "correcta": 1
  },
  {
    "pregunta": "¿Qué significa IP en redes?",
    "opciones": [
      "Internet Protocol (Protocolo de Internet)",
      "Internet Page",
      "Internal Program",
      "Input Process"
    ],
    "correcta": 0
  }
];

// Función para aleatorizar los reactivos
function aleatorizarReactivos() {
    return [...reactivos].sort(() => Math.random() - 0.5);
}
