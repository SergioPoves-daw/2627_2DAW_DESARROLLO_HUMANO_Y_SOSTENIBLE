# Impacto Global

**¿Cómo mejorarías la vida de las personas en una región sin perjudicar a quienes viven en otra?**

Impacto Global es un juego educativo de decisiones sobre desarrollo humano y sostenible. Recorres **19 regiones del mundo** y tomas **76 decisiones** sobre agua, vivienda, energía, transporte y desigualdad. Tu objetivo es terminar el recorrido con el mayor bienestar global posible.

Proyecto del **Grupo 5 de 2.º de Desarrollo de Aplicaciones Web (DAW)**.

[Cómo se juega](#cómo-se-juega) · [Resultado](#cómo-se-calcula-el-resultado) · [Logros y ranking](#logros-y-ranking) · [Explicación del código](./EXPLICACION_CODIGO.md) · [Instalación local](#instalación-local)

![Mapa del mundo de Impacto Global](./juego/img/mapa.png)

| Regiones | Problemas disponibles | Decisiones por partida | Escenas de informe | Finales |
| :---: | :---: | :---: | :---: | :---: |
| 19 | 133 | 76 | 57 | 3 |

**Para empezar** · [Reconocer los marcadores](#qué-significa-cada-marcador) · [Ver un informe](#una-región-tres-posibles-historias) · [Comparar finales](#qué-dice-el-resultado-de-tu-partida) · [Administrar el juego](#panel-de-administración)

## Una decisión, dos regiones

En el oeste de Norteamérica queda poca agua en una cuenca. Los municipios la necesitan para abastecer a la población y los agricultores, para mantener sus cultivos. ¿Qué harías?

Entre las opciones del [banco de preguntas](./instalacion/datos.sql) puedes encontrar estas dos medidas.

- **Comprar derechos de agua a los agricultores y compensar la menor producción local.** En la simulación, Norteamérica gana entre 5 y 14 puntos. En Centroamérica y el Caribe, el efecto puede ir desde perder 5 puntos hasta ganar 2.
- **Reducir los cultivos que más agua consumen e importar alimentos con acuerdos de ahorro de agua.** Norteamérica gana entre 4 y 9 puntos, y Centroamérica y el Caribe ganan entre 2 y 7.

La primera medida puede conseguir la mayor mejora local. La segunda reparte los beneficios entre ambas regiones. El juego te invita a pensar quién gana, quién puede asumir el coste y cómo cambia el resultado del conjunto.

Los puntos representan posibles consecuencias dentro del juego. En cada partida se sortea un valor dentro del intervalo de cada efecto.

### Qué cambia en el mapa

Imagina que empiezas en América del Norte y te toca este problema en el primer turno. Con los [valores de partida](./instalacion/datos.sql), las 19 regiones suman 1.231 puntos. La media inicial es **64,79 %**. Estos son dos resultados posibles del sorteo.

| Decisión | América del Norte | Centroamérica y Caribe | Balance | Media global |
| --- | ---: | ---: | ---: | ---: |
| Comprar derechos de agua | 76 → 88 | 63 → 58 | +7 | 65,16 % |
| Reducir cultivos e importar con condiciones | 76 → 82 | 63 → 68 | +11 | 65,37 % |

En este ejemplo, comprar derechos consigue el doble de mejora local. La segunda medida deja cuatro puntos más en el conjunto del mapa. El aviso de puntos muestra lo que ha ocurrido en la región vecina aunque todavía esté bloqueada.

## Cómo se juega

1. **Elige dónde empezar.** Inicia sesión, pulsa **Nuevo juego**, elige una de las cuatro ranuras y selecciona tu primera región. Lee su contexto antes de tomar la primera decisión.
2. **Resuelve cuatro problemas.** El juego sortea cuatro de las siete preguntas de cada región. Mientras tengas una región activa, debes terminarla antes de empezar otra.
3. **Observa las consecuencias.** Después de cada respuesta verás cuántos puntos gana o pierde cada región afectada. En **Estadísticas** puedes consultar el bienestar global y el estado del mapa.
4. **Consulta el informe regional.** Tras la cuarta decisión puedes comparar el bienestar de entrada y de salida, leer un relato ilustrado y ver la mayor mejora y el mayor coste, si los hubo. También puedes volver a consultar tus respuestas.
5. **Escoge el siguiente destino.** Se habilitan las regiones vecinas que quedan por completar. Si llegas a un extremo del mapa, se recuperan las fronteras pendientes de otras regiones que ya has visitado.

El progreso se guarda al elegir una región y después de cada respuesta. Para retomarlo, pulsa **Continuar** y selecciona tu ranura. Si eliges una ranura ocupada en **Nuevo juego**, el juego te pedirá confirmación antes de sustituir la partida.

La [guía visual](./juego/guia.html) resume los controles y los colores del mapa. Puedes arrastrar el mapa y cambiar el zoom con la rueda del ratón o los controles táctiles. Si el navegador admite síntesis de voz, **Escuchar pregunta** lee el enunciado y las opciones. En **Opciones** puedes ajustar por separado la música y los efectos.

### Qué significa cada marcador

| Marcador | Estado | Qué puedes hacer |
| :---: | --- | --- |
| <img src="./juego/img/botones/botonBlanco.png" width="32" alt="Blanco"> | Disponible o en curso | Elegir dónde empezar o seguir contestando en la región activa. |
| <img src="./juego/img/botones/botonGris.png" width="32" alt="Gris"> | Siguiente destino posible | Abrir una región conectada con el recorrido. |
| <img src="./juego/img/botones/botonNegro.png" width="32" alt="Negro"> | Bloqueada | Completar la región activa y comprobar qué rutas se abren. |
| <img src="./juego/img/botones/botonVerde.png" width="32" alt="Verde"> | Completada, más del 70 % | Revisar el informe y las respuestas. |
| <img src="./juego/img/botones/botonNaranja.png" width="32" alt="Naranja"> | Completada, del 40 % al 70 % | Consultar qué decisiones ayudaron y cuáles tuvieron un coste. |
| <img src="./juego/img/botones/botonRojo.png" width="32" alt="Rojo"> | Completada, menos del 40 % | Revisar el resultado y buscar medidas en otras regiones que puedan ayudarla. |

Por ejemplo, si completas primero **América del Norte**, puedes viajar a **Centroamérica y Caribe**, **Europa Septentrional** o **Norte de Asia**. Las tres conexiones figuran en las [fronteras del mapa](./instalacion/datos.sql).

### Una región, tres posibles historias

El informe combina el balance de tus cuatro decisiones con una escena de la región. Así puede cambiar el paisaje de **América del Norte** según el bienestar que tenga al cerrar la cuarta pregunta.

| Más del 70 % | Del 40 % al 70 % | Menos del 40 % |
| :---: | :---: | :---: |
| ![Viviendas asequibles y comercios junto a una parada arbolada](./juego/img/relatos/america-del-norte-verde.webp) | ![Barrio arbolado y tráfico hacia la periferia](./juego/img/relatos/america-del-norte-naranja.webp) | ![Corredor urbano sin árboles con humo a lo lejos](./juego/img/relatos/america-del-norte-rojo.webp) |

En el informe puedes distinguir la mejora de tu propia región del mayor beneficio individual. Por ejemplo, si la mejor consecuencia de tus decisiones fue una subida en Centroamérica y Caribe, esa mejora puede aparecer destacada en el informe de América del Norte.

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

### Qué dice el resultado de tu partida

El color del final resume la situación mundial. El logro por bienestar global distingue seis resultados dentro de esa escala.

| Bienestar global al terminar | Logro |
| --- | --- |
| Menos del 35 % | Un mundo sin salvación |
| Desde el 35 % y menos del 50 % | Un planeta cansado |
| Desde el 50 % y menos del 75 % | Un mundo mejor |
| Desde el 75 % y menos del 90 % | Esperanza para todos |
| Desde el 90 % y menos del 100 % | Un planeta extraordinario |
| 100 % | Un planeta perfecto |

Con un **72 %**, por ejemplo, verás el final verde *Un mundo que prospera* y obtendrás el logro *Un mundo mejor*. Para saber si la mejora se ha repartido entre las regiones, mira también los valores individuales en **Estadísticas**.

## Logros y ranking

Abre el **trofeo** del mapa para consultar los **58 logros** del [catálogo](./juego/js/modelos/logros.json). Al terminar verás los que has conseguido en esa partida. Estos cuatro ejemplos muestran cómo influyen las decisiones individuales y el resultado final.

| Logro | Cómo conseguirlo |
| --- | --- |
| En racha | Encadena cinco decisiones con balance positivo. Una ganancia de 6 puntos y una pérdida de 2 suman +4. Un empate rompe la racha. |
| Misión de rescate | Recupera una región que haya llegado al 0 % hasta que alcance al menos el 50 %. |
| Paz mundial | Consigue que cada uno de los cinco continentes tenga a la vez una media de al menos el 70 %. |
| Justicia social | Termina con una diferencia máxima de 15 puntos entre la mejor y la peor región. |

**Los logros se guardan en el navegador.** Si cambias de dispositivo o borras los datos del sitio, podrás recuperar la partida desde tu cuenta, pero los logros y las rachas locales no se transferirán.

Al completar el mapa, el **ranking global** compara tu resultado con tu récord. Gana la partida con mayor bienestar medio y, en caso de empate, la de menor duración. El menú muestra los tres primeros puestos. Pulsa **Ver ranking completo** para consultar el resto de la clasificación.

### Retos para otra partida

- **Ciudadano del mundo.** Completa al menos una región de cada continente. Oceanía cuenta como un continente de una sola región.
- **Prosperidad compartida.** Termina con las 19 regiones por encima de su bienestar inicial. Una sola región que conserve su valor de partida impide conseguirlo.
- **Contra todo pronóstico.** Si la media global llega a caer por debajo del 35 %, intenta terminar por encima del 75 %.

> **Disponibilidad de los logros.** El banco incluido en la instalación no permite conseguir «Efecto mariposa» ni «Todos ganamos». Ninguna opción llega a cinco regiones ni puede mejorar tres a la vez. La [comprobación técnica](./EXPLICACION_CODIGO.md#qué-logros-permite-el-banco-inicial) explica cómo verificarlo si se modifica el banco.

## Panel de administración

Al entrar con una cuenta de administrador puedes gestionar los contenidos de la partida y consultar los resultados de los jugadores.

| Sección | Para qué sirve |
| --- | --- |
| [Usuarios](./administracion/controladores/cUsuario.php) | Crear cuentas y asignar permisos de jugador o administrador. |
| [Regiones](./administracion/controladores/cRegiones.php) | Consultar y modificar los datos de las regiones. |
| [Problemas](./administracion/controladores/cProblemas.php) | Gestionar las preguntas que se sortean al comenzar una partida. |
| [Soluciones](./administracion/controladores/cSoluciones.php) | Revisar las respuestas, sus regiones de destino y los puntos mínimos y máximos. |
| [Partidas](./administracion/controladores/cPartidas.php) | Consultar el progreso guardado y los detalles de una partida. |
| [Ranking](./administracion/controladores/cRanking.php) | Consultar la clasificación y gestionar sus entradas. |

Si cambias las consecuencias de una solución, inicia una partida nueva para probarlas. Las partidas guardadas conservan las preguntas y los efectos que recibieron al crearse.

## Cómo funciona el código

**[Leer la explicación del código](./EXPLICACION_CODIGO.md)**

La guía sigue una respuesta desde que pulsas el botón hasta que se guarda la partida en MySQL. Explica con ejemplos cómo se reparten las tareas entre modelo, vista y controlador, cómo se validan las decisiones y para qué sirven las sesiones, los tokens y las transacciones.

| Si quieres entender… | Empieza por… |
| --- | --- |
| Cómo se dibujan las regiones y las respuestas | [Vista del mapa](./juego/js/vistas/vMapa.js) |
| Cómo se envía una decisión al servidor | [Controlador del mapa](./juego/js/controladores/cMapa.js) |
| Cómo se sortean los problemas y se aplican los puntos | [Lógica de la partida](./juego/api/juegoMapa.php) |
| Cómo se prepara un informe | [Generador del informe](./juego/api/informeRegion.php) y [catálogo de relatos](./juego/api/informes/relatos.json) |
| Cómo se comprueban los logros | [Controlador de logros](./juego/js/controladores/cLogros.js) y [vista del catálogo](./juego/js/vistas/vLogro.js) |
| Cómo se guarda el progreso | [Modelo de partidas](./administracion/modelos/mPartidas.php) |
| Cómo se gestionan los usuarios, las regiones, las preguntas y las soluciones | [Panel de administración](./administracion/index.php) |

## Instalación local

Necesitas Apache, PHP con `mysqli` y `mbstring`, MariaDB y un navegador con JavaScript. Estos pasos usan XAMPP y una carpeta llamada `ProyectoABP`.

> **Usa una copia del proyecto para instalar.** Al finalizar, el asistente intenta eliminar sus archivos PHP, CSS y SQL de `instalacion/`. Conserva el repositorio original para futuras instalaciones.

1. Copia el proyecto en `htdocs/ProyectoABP` y arranca **Apache** y **MySQL** en XAMPP.
2. Crea una **base de datos vacía** en [phpMyAdmin](http://localhost/phpmyadmin/), por ejemplo `impacto_global`. El asistente creará las tablas y cargará las preguntas.
3. Abre el [instalador](http://localhost/ProyectoABP/instalacion/). Introduce el servidor, el puerto, el nombre de la base y las credenciales de un usuario con permisos para crear las tablas e insertar datos.
4. Elige el nombre del administrador y una contraseña de al menos 12 caracteres. Pulsa **Instalar juego**. Cuando aparezca la pantalla de acceso, inicia sesión con esa cuenta.
5. Entra en el [juego](http://localhost/ProyectoABP/juego/) o en el [panel de administración](http://localhost/ProyectoABP/administracion/). Si usas otra ruta o puerto de Apache, adapta las direcciones.

El asistente necesita permiso de escritura en `administracion/config/` e `instalacion/`. Genera `administracion/config/configDB.php` con los datos de conexión. Mantén ese archivo fuera de Git.

Si el asistente detecta una configuración previa, el archivo `instalado.lock` o tablas existentes, se detendrá. Para hacer una instalación independiente, usa una copia limpia y otra base vacía. Consulta el [funcionamiento del instalador](./EXPLICACION_CODIGO.md#instalación-y-datos-iniciales) para ver qué crea en cada paso.
