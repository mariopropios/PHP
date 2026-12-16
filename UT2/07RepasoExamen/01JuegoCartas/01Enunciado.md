# Enunciado. Juego "Tres cartas"

Programa una partida en PHP con estos archivos:

- `index.html`: el formulario
- `main.php`: el programa
- `funciones.php`: las funciones

## Reglas

1. Juegan siempre 4 jugadores. El formulario pide el nombre de cada uno y el importe del bote.
2. La baraja tiene 24 cartas: cuatro copias de cada número del 1 al 6. Se baraja una sola vez y de esa baraja se reparten 3 cartas a cada jugador. La misma copia no se reparte dos veces. El número sí puede repetirse en una mano, porque hay cuatro copias de cada uno.
3. La jugada se decide así:
   - Tres cartas iguales: **trío**. El número de la jugada es ese valor. Ejemplo: 4, 4, 4 es trío de 4.
   - Dos cartas iguales: **pareja**. El número de la jugada es el valor repetido. La tercera carta no desempata. Ejemplo: 6, 6, 2 es pareja de 6.
   - Tres cartas distintas: **carta alta**. El número de la jugada es la carta más alta. Ejemplo: 6, 4, 1 es carta alta de 6.
4. Gana la jugada más alta. El orden, de mayor a menor, es trío, pareja, carta alta.
5. Si dos jugadores tienen el mismo tipo de jugada, gana el número más alto. Dos parejas de seises empatan. Una pareja de seises gana a una pareja de doses. Un trío gana a cualquier pareja.
6. El premio sale del bote:
   - Trío: se reparte el 100 % entre los ganadores.
   - Pareja: se reparte el 50 % entre los ganadores.
   - Carta alta: no hay premio y el bote se queda sin repartir.
7. Si empatan, el premio se divide a partes iguales.
8. Si falta un nombre, o el bote es 0 o menor, el programa lanza una excepción y muestra el error. En ese caso no se juega ni se crea el fichero.

## Qué hay que mostrar

Una tabla HTML con el nombre, las tres cartas, la jugada y el premio de cada jugador. Debajo, los nombres de los ganadores y el dinero que recibe cada uno. Si la jugada ganadora es carta alta, se indica que no hay premio.

## Fichero

Crear `resultado_ddmmaaHHMMSS.txt` con una línea por jugador y una línea final.

Ejemplo con un bote de 100. Mario tiene trío de 4 y Ana tiene pareja de 6. Gana Mario y se lleva 100. Ana se queda a 0:

```text
AL#Pareja#0
MG#Trío#100
LR#Carta alta#0
ES#Pareja#0
TOTAL#1#100