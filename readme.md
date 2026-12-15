# Impacto Global

**Impacto Global** es un juego educativo de decisiones sobre desarrollo humano y sostenible. El mundo está dividido en **19 regiones**, cada una con su propio nivel de bienestar y problemas que afectan a sus habitantes. El objetivo es recorrer el mapa y tomar decisiones que mejoren el bienestar global teniendo en cuenta sus efectos sobre otras regiones.

Una medida puede aliviar un problema local y trasladar parte del coste a otro lugar. Por ejemplo, ante una sequía, aumentar la extracción de un río compartido puede cubrir la demanda de una región y dejar menos agua para quienes viven aguas abajo. El juego incluye dilemas sobre agua, energía, movilidad, desigualdad y adaptación al clima. Los puntos representan consecuencias dentro de la simulación.

Proyecto del **Grupo 5** de 2.º de Desarrollo de Aplicaciones Web.

## Cómo se juega

1. Pulsa **Nuevo juego** en [el menú principal](juego/index.html). Puedes elegir por dónde empezar.
2. Selecciona una región en el mapa y lee su contexto. Puedes arrastrar el mapa y usar la rueda del ratón para acercarte o alejarte.
3. Resuelve **cuatro problemas** en la región activa. La partida sortea las preguntas del catálogo de esa región. Cada respuesta puede sumar o restar bienestar en una o varias regiones, y el juego muestra los cambios de puntos después de elegir.
4. Consulta el **informe regional** al terminar la cuarta pregunta. Guarda el bienestar que tenía la región cuando la elegiste y el que alcanzó al completarla. Incluye una escena ilustrada según el resultado y destaca la mayor mejora y el mayor coste cuando los hay. Puedes volver a consultar el informe y el historial de respuestas.
5. Sigue explorando. Mientras una región está activa, las demás quedan bloqueadas para jugar. Al completarla, el juego habilita regiones vecinas según las conexiones del mapa.

El indicador de **bienestar global** muestra la media del bienestar de las regiones. El botón **Estadísticas** permite consultar el estado de cada una. Si el navegador admite síntesis de voz, **Escuchar pregunta** lee el enunciado y las respuestas disponibles.

### Colores del mapa

| Color | Qué indica |
| --- | --- |
| Blanco | Región disponible que todavía no se ha completado. |
| Gris | Región a la que puedes avanzar desde una frontera habilitada. |
| Negro | Región bloqueada en ese momento. |
| Verde | Región completada con más del 70 % de bienestar. |
| Naranja | Región completada con entre el 40 % y el 70 %, ambos incluidos. |
| Rojo | Región completada con menos del 40 %. |

## Qué incluye esta versión

- **Juego.** Menú principal, [guía](juego/guia.html), [mapa interactivo](juego/mapa.html), decisiones, estadísticas e informes regionales. El mapa mantiene el progreso en la sesión de PHP. **Nuevo juego** inicia una partida nueva en esa sesión.
- **Administración.** Panel con acceso de administrador y apartados para gestionar usuarios, regiones, preguntas, soluciones y partidas, además de consultar el ranking.
- **Audio.** El menú tiene su propia música y el mapa cambia de pista con el bienestar global. El botón **Opciones** permite controlar por separado la música y los efectos. Los volúmenes se conservan en el navegador.
- **Interfaz en desarrollo.** El botón **Continuar** es visual en esta versión. El minirranking del menú muestra datos de ejemplo. El ranking del panel de administración es una vista distinta.

## Instalación local con XAMPP

### Requisitos

- Apache y MariaDB o MySQL, con PHP y la extensión `mysqli` habilitada.
- Un navegador con JavaScript y un cliente SQL como phpMyAdmin.

### Preparar el proyecto

1. Coloca el repositorio dentro de `htdocs` y arranca **Apache** y **MySQL** desde el panel de XAMPP.
2. En phpMyAdmin, importa [impacto_global.sql](administracion/sql/impacto_global.sql) para crear el esquema y después [datos.sql](administracion/sql/datos.sql) para cargar las regiones, las fronteras y los datos de ejemplo. Hazlo sobre una base local nueva si estás preparando una instalación desde cero.
3. Amplía el banco de preguntas. `datos.sql` deja dos problemas por región y el mapa requiere al menos cuatro con respuestas en cada una. [preguntas_respuestas.sql](administracion/sql/preguntas_respuestas.sql) añade siete problemas por región y espera que las 19 regiones ya existan. En **una copia local** de ese SQL, cambia la sentencia `USE` de `2dawgrupo05` a `impacto_global` si estás usando la base creada en el paso anterior. Importa el banco una vez.
4. Coloca la configuración local del equipo en `administracion/config/configDB.php`. Ese archivo está excluido de Git y el juego y el panel lo comparten. Su apartado `bd` define `host`, `puerto`, `nombre`, `usuario`, `contrasena` y `charset`. Para una instalación local, configura la conexión a la base `impacto_global` con los datos de tu XAMPP.
5. Abre el juego y prueba **Nuevo juego**. Para entrar en el panel, usa una cuenta con permisos de administración. [admin_roles.sql](administracion/sql/admin_roles.sql) sirve para adaptar una base previa que no tenga ese campo. [ranking_demo.sql](administracion/sql/ranking_demo.sql) carga ejemplos para el ranking.

Estas direcciones corresponden a una instalación en `htdocs/ABRAHAM/ProyectoABP`.

- **Juego** · `http://localhost/ABRAHAM/ProyectoABP/juego/`
- **Administración** · `http://localhost/ABRAHAM/ProyectoABP/administracion/`

Si el mapa indica que una región necesita cuatro problemas, revisa que el banco ampliado se haya importado en la misma base que usa PHP. Si el panel devuelve un error al abrirlo, comprueba los servicios de XAMPP, el archivo de configuración local y el registro de errores de PHP.

## Dónde está cada parte

| Ruta | Contenido |
| --- | --- |
| [`juego/`](juego/) | Páginas del menú, la guía y el mapa. |
| [`juego/css/`](juego/css/) | Estilos de la interfaz del juego. |
| [`juego/js/`](juego/js/) | Código JavaScript del mapa, organizado en modelos, vistas y controladores. |
| [`juego/api/`](juego/api/) | API PHP que inicia la partida, valida decisiones y genera informes. |
| [`juego/api/informes/relatos.json`](juego/api/informes/relatos.json) | Catálogo de relatos por región y color. |
| [`juego/img/relatos/`](juego/img/relatos/) | Ilustraciones de los resultados regionales. |
| [`administracion/`](administracion/) | Punto de entrada, permisos y código del panel de administración. |
| [`administracion/sql/`](administracion/sql/) | Esquema, datos iniciales, banco de problemas y scripts auxiliares. |

Para trabajar en **interfaz**, empieza por las páginas y los estilos de `juego/`. La vista del mapa está en [`vMapa.js`](juego/js/vistas/vMapa.js) y la ventana de resultado está en [`vInformeRegion.js`](juego/js/vistas/vInformeRegion.js). El controlador del mapa conecta ambas vistas con la API. El diseño y las vistas del panel están en [`administracion/css/`](administracion/css/) y [`administracion/vistas/`](administracion/vistas/).
