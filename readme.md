# PHP Cheat Sheet

## Comandos básicos

- Ejecutar código directamente en consola
  php -r "echo 'hola mundo';"

- Ejecutar un archivo PHP
  php index.php

- Levantar servidor local
  php -S localhost:8000

## Output y Debug

- echo → imprime texto

- var_dump($variable) → muestra valor y tipo

- gettype($variable) → devuelve el tipo

- echo "Hola";
- var_dump($variable);
- echo gettype($variable);

## Short echo tag

<?= $variable ?>

## ¿Qué es PHP?

- PHP (PHP: Hypertext Preprocessor) es un lenguaje:

- Dinámico

- Gradualmente tipado

- Débilmente tipado (convierte tipos automáticamente cuando es necesario)

## Operadores

- "+" → suma

- . → concatenación

## Strings

- " " → permiten interpolación

- ' ' → no interpolan variables

echo "Hola $nombre";
echo "Hola {$nombre}";
echo "Hola \$nombre"; // escapar variable

## Seguridad

- PHP muestra errores en pantalla si display_errors está activo.

- En producción se deben ocultar los errores.

- No devolver datos sin sanitizar

## Control de flujo

- if / elseif

- elseif puede escribirse junto o separado (else if),
  pero en sintaxis alternativa puede generar error.

## Operador ternario

$resultado = $edad >= 18 ? "Mayor" : "Menor";

### switch

switch ($valor) {
case 1:
echo "Uno";
break;
}

### match

match (PHP 8+)
$resultado = match ($valor) {
1 => "Uno",
2, 3 => "Dos o Tres",
default => "Otro"
};

#### Match con condiciones:

$resultado = match (true) {
$edad > 18 => "Mayor",
$edad > 13 => "Adolescente",
default => "Niño"
};

## Arrays

- Pueden mezclar tipos

- Se recorren con foreach

- Son dinámicos

$array = [1, "hola", true];

foreach ($array as $indice => $valor) {
    echo "$indice: $valor";
}

- Agregar elementos:

$array[] = "nuevo";      // agrega al final
$array[2] = "valor"; // crea o sobrescribe índice 2

### Arrays asociativos (Map)

$usuario = [
"nombre" => "Sofi",
"edad" => 24
];

- Acceso: $usuario["nombre"];

## Comentarios

- "#" comentario
- // comentario
- /** comentario **/

## Variables

- Se definen en tiempo de ejecución

- Son dinámicas

- Comienzan con $

## Constantes

- Globales
- define("APP_NAME", "Mi App");
- A nivel archivo o clase
- const VERSION = "1.0";

## APIs

- Probar desde consola:curl https://www.whenisthenextmcufilm.com/api

### Requests en PHP

- GET simple
  $data = file_get_contents(API_URL);

- Es bloqueante (sincrónico)

- El script no continúa hasta que termina la petición

## Sincronía

PHP ejecuta línea por línea

Si una request HTTP tarda, el código espera

Se pueden usar librerías como cURL para mayor control

## Notas importantes

- Cada instrucción termina con ;

- PHP no respeta saltos de línea (requiere ;)

- Permite casteo de tipos
