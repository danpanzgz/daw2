
// ======================================
// EJERCICIO 1: CÁLCULO DE NÓMINA
// ======================================

function nomina(salarioBruto, retencion, numeroPagas) {
    let salarioNeto = salarioBruto * (1 - (retencion / 100)) / numeroPagas;
    return salarioNeto;
}

function calcularNomina() {
    let x = nomina(15000, 18, 14);

    document.getElementById("demo1").innerHTML =
        "El salario neto mensual es: " + x.toFixed(2) + " €";

    document.getElementById("demo1").className = "resultado";
}


// ======================================
// EJERCICIO 2: SUMA DE DOS ARGUMENTOS
// ======================================

function funcion(a, b) {

    if (typeof b !== "number") {
        b = 0;
    }

    return a + b;
}

function probarSuma() {

    let resultado1 = funcion(2, 3);
    let resultado2 = funcion(2);

    document.getElementById("demo2").innerHTML =
        "funcion(2, 3) = " + resultado1 +
        "<br>funcion(2) = " + resultado2;

    document.getElementById("demo2").className = "resultado";
}


// ======================================
// EJERCICIO 3: OPERADOR OR (||)
// ======================================

function funcionOR(a, b) {

    b || (b = 0);

    return a + b;
}

function probarSumaOR() {

    let resultado1 = funcionOR(2, 3);
    let resultado2 = funcionOR(2);

    document.getElementById("demo3").innerHTML =
        "funcionOR(2, 3) = " + resultado1 +
        "<br>funcionOR(2) = " + resultado2;

    document.getElementById("demo3").className = "resultado";
}


// ======================================
// EJERCICIO 4: MEDIA DE VARIOS NÚMEROS
// ======================================

function media() {

    let suma = 0;

    for (let i = 0; i < arguments.length; i++) {
        suma += arguments[i];
    }

    return suma / arguments.length;
}

function probarMedia() {

    let resultado1 = media(5, 6, 7);
    let resultado2 = media(5, 6, 7, 7, 10, 12);

    document.getElementById("demo4").innerHTML =
        "Media de (5, 6, 7): " + resultado1.toFixed(2) +
        "<br>Media de (5, 6, 7, 7, 10, 12): " + resultado2.toFixed(2);

    document.getElementById("demo4").className = "resultado";
}


// ======================================
// EJERCICIO 5: VALIDAR MATRÍCULA
// ======================================

function validarMatricula() {

    let matricula = document.getElementById("matricula").value.toUpperCase();

    // Cinco números, el primero impar y una P o S al final
    let expresion = /^[13579][0-9]{4}[PS]$/;

    let resultado = document.getElementById("demo5");

    if (expresion.test(matricula)) {
        resultado.innerHTML = "Matrícula correcta";
        resultado.className = "correcto";
    } else {
        resultado.innerHTML =
            "Matrícula incorrecta. Debe tener 5 números, empezar por impar y terminar en P o S.";
        resultado.className = "error";
    }
}


// ======================================
// EJERCICIO 6: VALIDAR TELÉFONO FIJO
// ======================================

function validarTelefono() {

    let telefono = document.getElementById("telefono").value;

    let resultado = document.getElementById("demo6");

    // Nueve dígitos, empieza por 8 o 9
    let expresion = /^[89][0-9]{8}$/;

    // Comprobar que no haya dos ceros en las posiciones 2 y 3
    let dosCeros = telefono.substring(1, 3) === "00";

    if (expresion.test(telefono) && !dosCeros) {
        resultado.innerHTML = "Teléfono fijo correcto";
        resultado.className = "correcto";
    } else {
        resultado.innerHTML =
            "Teléfono incorrecto. Debe tener 9 dígitos, empezar por 8 o 9 y no tener dos ceros en la segunda y tercera posición.";
        resultado.className = "error";
    }
}
