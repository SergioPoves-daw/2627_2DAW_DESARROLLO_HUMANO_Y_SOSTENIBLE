# Impacto Global

**¿Cómo mejorarías la vida de las personas en una región sin perjudicar a quienes viven en otra?**

Impacto Global es un juego educativo de decisiones sobre desarrollo humano y sostenible. Recorres **19 regiones del mundo** y tomas **76 decisiones** sobre agua, vivienda, energía, transporte y desigualdad. Tu objetivo es terminar el recorrido con el mayor bienestar global posible.

Proyecto del **Grupo 5 de 2.º de Desarrollo de Aplicaciones Web (DAW)**.

[Cómo se juega](#cómo-se-juega) · [Cómo se calcula el resultado](#cómo-se-calcula-el-resultado) · [Explicación del código](./EXPLICACION_CODIGO.md) · [Instalación local](#instalación-local)

## Una decisión, dos regiones

En el oeste de Norteamérica queda poca agua en una cuenca. Los municipios la necesitan para abastecer a la población y los agricultores, para mantener sus cultivos. ¿Qué harías?

Entre las opciones del [banco de preguntas](./administracion/sql%20%28Local%29/preguntas_respuestas.sql) puedes encontrar estas dos medidas.

- **Comprar derechos de agua a los agricultores y compensar la menor producción local.** En la simulación, Norteamérica gana entre 5 y 14 puntos. En Centroamérica y el Caribe, el efecto puede ir desde perder 5 puntos hasta ganar 2.
- **Reducir los cultivos que más agua consumen e importar alimentos con acuerdos de ahorro de agua.** Norteamérica gana entre 4 y 9 puntos, y Centroamérica y el Caribe ganan entre 2 y 7.

La primera medida puede conseguir la mayor mejora local. La segunda reparte los beneficios entre ambas regiones. El juego te invita a pensar quién gana, quién puede asumir el coste y cómo cambia el resultado del conjunto.

Los puntos representan posibles consecuencias dentro del juego. En cada partida se sortea un valor dentro del intervalo de cada efecto.

## Cómo se juega

1. **Elige dónde empezar.** Inicia sesión, pulsa **Nuevo juego** y selecciona cualquier región disponible. Lee su contexto antes de tomar la primera decisión.
2. **Resuelve cuatro problemas.** En cada partida se sortean cuatro preguntas por región. Mientras tengas una región activa, debes terminarla antes de empezar otra.
3. **Observa las consecuencias.** Después de cada respuesta verás cuántos puntos gana o pierde cada región afectada. En **Estadísticas** puedes consultar el bienestar global y el estado del mapa.
4. **Consulta el informe regional.** Tras la cuarta decisión puedes comparar el bienestar de entrada y de salida, leer un relato ilustrado y ver la mayor mejora y el mayor coste, si los hubo. También puedes volver a consultar tus respuestas.
5. **Escoge el siguiente destino.** Se habilitan las regiones vecinas que quedan por completar. Si llegas a un extremo del mapa, se recuperan las fronteras pendientes de otras regiones que ya has visitado.

Puedes arrastrar el mapa y cambiar el zoom con la rueda del ratón o los controles táctiles. Si el navegador admite síntesis de voz, **Escuchar pregunta** lee el enunciado y las opciones. En **Opciones** puedes ajustar por separado la música y los efectos.

## Cómo se calcula el resultado

Cada región tiene un bienestar de **0 a 100**. Si una región está en 97 y una medida suma 8, termina en 100 y el juego muestra una mejora real de 3 puntos.

El **bienestar global** es la media de las 19 regiones. Todas pesan lo mismo, incluso las que aún no has visitado. La música del mapa cambia según esa media.

Una región que ya has completado puede seguir ganando o perdiendo puntos por tus decisiones en otros lugares. Su informe conserva el resultado del momento en que la completaste. Por eso el porcentaje del informe puede diferir del que ves después en el mapa.

### Colores del mapa y finales

El **blanco** identifica una región disponible o en curso, el **gris** indica que puedes avanzar a esa región y el **negro** señala que está bloqueada.

Al completar una región, su color depende de su bienestar actual. Cuando completas las 19 regiones, el juego aplica los mismos límites a la media global para mostrar uno de tres finales.

| Color | Bienestar | Final de la partida |
| --- | --- | --- |
| Verde | Más del 70 % | Un mundo que prospera |
| Naranja | Del 40 % al 70 %, ambos incluidos | Un equilibrio frágil |
| Rojo | Menos del 40 % | Un planeta bajo presión |

## Cómo funciona el código

**[Leer la explicación del código en GitHub](./EXPLICACION_CODIGO.md)**

La guía sigue una respuesta desde que pulsas el botón hasta que se guarda la partida en MySQL. Explica con ejemplos cómo se reparten las tareas entre modelo, vista y controlador, cómo se validan las decisiones y para qué sirven las sesiones, los tokens y las transacciones.

| Si quieres entender… | Empieza por… |
| --- | --- |
| Cómo se dibujan las regiones y las respuestas | [Vista del mapa](./juego/js/vistas/vMapa.js) |
| Cómo se envía una decisión al servidor | [Controlador del mapa](./juego/js/controladores/cMapa.js) |
| Cómo se sortean los problemas y se aplican los puntos | [Lógica de la partida](./juego/api/juegoMapa.php) |
| Cómo se prepara un informe | [Generador del informe](./juego/api/informeRegion.php) y [catálogo de relatos](./juego/api/informes/relatos.json) |
| Cómo se guarda el progreso | [Modelo de partidas](./administracion/modelos/mPartidas.php) |
| Cómo se gestionan los usuarios, las regiones, las preguntas y las soluciones | [Panel de administración](./administracion/index.php) |

## Instalación local

El proyecto utiliza HTML, CSS, JavaScript, PHP y MariaDB. Para ejecutarlo con XAMPP necesitas Apache, MySQL, PHP con `mysqli` y `mbstring`, y un navegador con JavaScript.

> **Importante para una instalación desde cero.** El esquema SQL incluido todavía no contiene todos los campos que necesita el guardado de partidas. Con ese esquema, **Nuevo juego** falla al intentar crear la partida. Consulta los [detalles de compatibilidad](./EXPLICACION_CODIGO.md#6-límites-que-conviene-conocer-antes-de-hacer-cambios) antes de preparar la base de datos.

1. Coloca el repositorio dentro de `htdocs` y arranca Apache y MySQL desde XAMPP.
2. Si preparas una base de pruebas nueva, importa en orden [impacto_global.sql](./administracion/sql%20%28Local%29/impacto_global.sql), [datos.sql](./administracion/sql%20%28Local%29/datos.sql) y [preguntas_respuestas.sql](./administracion/sql%20%28Local%29/preguntas_respuestas.sql). Los tres usan la base `2dawgrupo05`. El último añade siete problemas por región a los dos iniciales.
3. Para jugar, utiliza una versión compatible de la tabla `PARTIDAS` y la configuración local del equipo en `administracion/config/configDB.php`. Este archivo contiene la conexión y las rutas del panel y está excluido de Git.
4. Abre el [menú del juego](./juego/index.php) desde el servidor local e inicia sesión con una cuenta de jugador. Para entrar en el panel necesitas permisos de administración.

Si la carpeta es `htdocs/ABRAHAM/ProyectoABP`, las direcciones locales son [Juego](http://localhost/ABRAHAM/ProyectoABP/juego/) y [Administración](http://localhost/ABRAHAM/ProyectoABP/administracion/).

### Actualizar una instalación existente

- En `administracion/config/configDB.php`, mueve `eliminar` de `cUsuario` y `eliminarProblema` de `cProblemas` desde `rutas` a `rutasPost`. Mantén las acciones de confirmación en GET.

### Estado actual de las partidas y el ranking

- Cada jugador dispone de hasta cuatro ranuras de guardado. **Continuar** muestra las partidas, pero el mapa todavía recupera la partida de la sesión y puede abrir una distinta de la seleccionada.
- El minirranking del menú muestra datos de ejemplo. El ranking del panel de administración consulta la base de datos.
