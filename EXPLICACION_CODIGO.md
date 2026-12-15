# Cómo funciona el código de Impacto Global

Para preparar una exposición, empezad por una acción que conozcáis. Por ejemplo, ¿qué ocurre al pulsar una respuesta?

1. En [vMapa.js](juego/js/vistas/vMapa.js), `mostrarOpciones` crea un botón por opción. Cada botón conoce el identificador de su solución.
2. En [cMapa.js](juego/js/controladores/cMapa.js), `pintarPregunta` asocia el botón a la región y al problema. `responder` desactiva los botones y envía los tres identificadores.
3. En [juegoMapa.php](juego/api/juegoMapa.php), el bloque final comprueba la sesión y el token. `responderPregunta` valida la opción, calcula los cambios y, en la cuarta respuesta, genera el informe y abre las siguientes fronteras.
4. `guardarJuego` llama a [mPartidas.php](administracion/modelos/mPartidas.php). Si se guarda bien, actualiza la sesión. `enviarJuego` devuelve al navegador los datos que debe mostrar.
5. El controlador actualiza la vista y vuelve a habilitar los botones. Si algo falla, muestra el error en la tarjeta de la región correspondiente.

Un ejemplo para explicar en clase. Una región tiene 97 puntos, la medida suma 8 y el máximo es 100. El informe y el historial registran **+3**, porque ese es el cambio real. Si la medida también perjudica a otra región, su pérdida se registra por separado.

## 1. PHP, rutas y permisos

### Modelo, vista y controlador

En [administracion/index.php](administracion/index.php) se elige el controlador. Por ejemplo, `cRegiones::listar` pide los datos a `mRegiones::listar` y elige `vRegiones.php`. El modelo consulta MySQL, el controlador decide qué hacer y la vista prepara el HTML. En el juego, [appMapa.js](juego/js/appMapa.js) conecta los tres objetos.

Se mantiene esta división para poder cambiar una consulta sin tocar la presentación. Si se quita la llamada al modelo, la vista pierde los datos. Si se omite la vista, el navegador no recibe el listado.

### Inclusiones, rutas y métodos dinámicos

En `administracion/index.php`, `require` carga un archivo y puede recoger el valor que devuelve. `require_once` impide cargar dos veces la misma definición. `__DIR__` representa la carpeta del archivo que se está ejecutando. Por ejemplo, `require_once __DIR__ . "/config/sesion.php";` localiza la configuración aunque cambie la carpeta desde la que se llama al programa.

El panel usa `new $controlador()` y `$objeto->$metodo()`. Si el método vale `"listar"`, la segunda instrucción ejecuta `$objeto->listar()`. Antes se comprueban las rutas permitidas en la configuración local y los permisos en [permisosAdmin.php](administracion/permisosAdmin.php). Esto permite compartir un punto de entrada. Sin las comprobaciones, un nombre recibido en la URL podría elegir una acción que no corresponde.

### Sesiones y cambio de identificador

[sesion.php](administracion/config/sesion.php), función `iniciarSesionImpactoGlobal`, comprueba si hay una sesión iniciada, le da un nombre propio y llama a `session_start()`. PHP identifica al navegador mediante una cookie y recupera en el servidor sus datos de sesión.

Por ejemplo, tras guardar `$_SESSION["idJugador"] = 7;`, la API puede reconocer al jugador 7 en otra petición. En `cUsuario::iniciarSesion` y `cAdmin::entrar`, `session_regenerate_id(true)` cambia el identificador y descarta el anterior. Sin sesión se perdería la identidad entre páginas. Sin regeneración seguiría valiendo el identificador anterior al acceso.

### Contraseñas y permisos

En [mUsuario.php](administracion/modelos/mUsuario.php), `registro`, `alta` y `modificar` usan `password_hash`. Obtienen una representación que permite comprobar la clave sin guardar su texto. Los controladores usan `password_verify` al entrar.

```php
$hash = password_hash("ejemplo", PASSWORD_DEFAULT);
if (password_verify("ejemplo", $hash)) {
    echo "La contraseña coincide";
}
```

El algoritmo añade información aleatoria, por lo que generar dos hashes y compararlos directamente no sirve. Quitar la verificación permitiría entrar sin demostrar que se conoce la clave. Además, `comprobarAcceso` vuelve a consultar el rol del administrador para que una cuenta que haya perdido sus permisos deje de acceder al panel.

### Tokens del formulario y de la partida

En `cAdmin::entrar`, `cUsuario::iniciarSesion` y `juegoMapa.php → crearJuego`, `bin2hex(random_bytes(32))` convierte 32 bytes aleatorios en 64 caracteres hexadecimales. Se necesita un valor difícil de adivinar.

[Token del panel](administracion/vistas/tokenAdmin.php) lo incluye como campo oculto. `comprobarAcceso` usa `hash_equals` para comparar el valor esperado con el recibido de una forma que evita revelar por tiempos qué parte coincide. Por ejemplo, `hash_equals("abc", "abd")` devuelve falso. Sin este control los formularios protegidos quedarían expuestos a envíos ajenos a la sesión.

El mapa envía su propio token en `X-Juego-Token`. Si iniciamos otra partida, una pestaña antigua conserva el token anterior y recibe un 403 al intentar modificar la nueva. La acción `nueva` usa la sesión de jugador y una cabecera de acción, porque aún no existe el token de esa partida.

### Datos opcionales, validación y comparaciones estrictas

En `cRegiones::modificar`, `isset` comprueba si hay un dato distinto de null. `filter_var` valida un valor que ya tenemos. En `juegoMapa.php → responderPregunta`, `filter_input` lee y valida un campo de la petición. Por ejemplo, `filter_var("12", FILTER_VALIDATE_INT)` da el entero 12. Con `"doce"` devuelve falso.

`===` compara valor y tipo. `in_array(3, [1, 2, 3], true)` acepta el entero 3 y rechaza el texto `"3"`. Por eso se convierten a enteros los identificadores del catálogo. Sin normalizarlos, una respuesta válida podría no coincidir. Sin la validación se podría asignar una opción ajena al problema actual.

`mb_strlen` cuenta caracteres según la codificación, en lugar de contar bytes. Por ejemplo, en UTF-8 `mb_strlen("Ávila")` da 5. Se conserva para aplicar el límite del nombre de región también cuando hay tildes.

### Texto en HTML y caracteres especiales

En [vJugar.php](administracion/vistas/vJugar.php) y [vModificarPartida.php](administracion/vistas/vModificarPartida.php) se usan `htmlspecialchars` o `htmlentities` para escribir datos como texto. Por ejemplo, `htmlspecialchars("<b>")` produce `&lt;b&gt;`. El navegador muestra los símbolos. Sin esta conversión podría interpretar los datos como etiquetas. En JavaScript, `vMapa.mostrarOpciones` utiliza `textContent` por el mismo motivo.

## 2. Peticiones y lógica del juego

### GET, POST, cabeceras y respuestas HTTP

En `cMapa.cargarJuego` una consulta normal usa GET. Para crear una partida, elegir una región o responder se usa POST. Por ejemplo, `new URLSearchParams({ idRegion: 3 })` prepara el texto `idRegion=3` que PHP lee como dato de formulario. La cabecera `X-Juego-Accion` distingue la creación y la selección.

En `juegoMapa.php`, `header` indica que se devuelve JSON y que no se debe guardar una copia en caché. `enviar` establece el estado HTTP y termina con `exit` para no mezclar respuestas. Sin esto se podría reutilizar un estado antiguo o añadir texto a la respuesta. En el panel, `header("Location: index.php")` redirige y `exit` impide continuar ejecutando la vista anterior.

| Código | Ejemplo en el proyecto |
| --- | --- |
| 200 | La petición se completó. |
| 400 | Falta un identificador o el JSON del formulario no es válido. |
| 401 | Falta iniciar sesión como jugador. |
| 403 | El token no corresponde a la partida o al formulario. |
| 404 | No se encontró la región o la partida. |
| 405 | El mapa recibió un método distinto de GET o POST. |
| 409 | Hay otra región activa o las cuatro ranuras están ocupadas. |
| 422 | La solución no pertenece a la pregunta actual. |
| 500 | El servidor no pudo completar la operación. |

### JSON y archivos locales

En `mPartidas::guardarPartida`, `json_encode` convierte el estado en texto para MySQL. En `juegoMapa.php → enviarJuego` y `informeRegion.php → crearInformeRegion`, `json_decode` lee los catálogos. Por ejemplo, después de `$datos = json_decode('{"puntos":3}', true);`, el valor de `$datos["puntos"]` es 3.

`JSON_UNESCAPED_UNICODE` mantiene legibles las tildes, `JSON_PRETTY_PRINT` añade sangrado y `JSON_THROW_ON_ERROR` convierte errores de conversión en excepciones. Cada opción se usa donde corresponde. Sin conversión, el texto de una partida no podría tratarse como una colección de regiones. Sin controlar los errores se podría guardar una representación inválida.

### Lectura opcional de relatos con `@file_get_contents`

En [informeRegion.php](juego/api/informeRegion.php), `crearInformeRegion` comprueba con `is_file` si existe el catálogo. Puede dejar de estar disponible entre esa comprobación y la lectura. El prefijo `@` silencia el aviso de esa operación. El código comprueba después el resultado.

```php
$json = @file_get_contents($archivo);
if ($json !== false) {
    $catalogo = json_decode($json, true);
}
```

Se conserva porque el informe puede mostrar el balance sin imagen ni relato. Si se quita solo el prefijo y PHP muestra avisos, un error de lectura podría mezclarse con el JSON de la API. Si se quita la lectura, se pierden los relatos. Las banderas siguen una ruta distinta con errores de JSON explícitos.

### Sorteo, consecuencias y decisiones repetidas

En `crearJuego`, `array_values` convierte un catálogo indexado por identificador en una lista. `shuffle` la mezcla y `array_slice($problemas, 0, 4)` toma los cuatro primeros. Guardamos el sorteo para que recargar no cambie las preguntas. Sin mezclar, saldrían siempre las primeras.

En `responderPregunta`, `random_int(-2, 5)` devuelve un entero entre −2 y 5 incluidos. `round` limita los decimales. Se conserva la diferencia entre el bienestar final y el inicial para respetar los límites de 0 y 100. Antes de aplicar nada, el servidor comprueba si ya existe la decisión. Sin esa comprobación, repetir una petición podría alterar dos veces la misma puntuación.

### Arrays por identificador y referencias

En `crearInformeRegion`, `array_column($opciones, "texto", "idSolucion")` organiza los textos usando como índice el identificador de cada solución. Si la solución 15 dice «Reciclar», `$textos[15]` permite recuperarla. Sin esa relación se podría confundir la posición de una opción con su identificador.

En `marcarVecinas` y `abrirSiguienteFrontera` el parámetro `&$juego` permite cambiar el array original. Por ejemplo, `marcarVecinas($juego, 3)` modifica los estados y devuelve si encontró destinos. Si se quitara `&` sin devolver también el mapa actualizado, los cambios se perderían al salir de la función. Se mantienen los tres pasos de exploración para no quedarse atrapado en un extremo del mapa.

### Errores que puede recuperar la aplicación

En `juegoMapa.php`, `try` agrupa operaciones que pueden fallar, `catch (Throwable $error)` recoge errores y excepciones y `error_log` deja constancia del motivo. Por ejemplo, si falla la lectura de la base, la API puede responder con un 500 en JSON. En `cRegiones::modificar` se distingue un error de MySQL de un dato inválido. Sin estos controles se perderían los mensajes previstos o se interrumpiría la respuesta.

## 3. MySQL y los scripts de instalación

### Conexión con MySQLi

En [conexionDB.php](administracion/config/conexionDB.php), `Conexion::conectar` lee la configuración local. `mysqli_report` convierte los fallos de MySQLi en excepciones. `options(MYSQLI_OPT_CONNECT_TIMEOUT, 3)` limita la espera para conectar y `real_connect` abre la conexión. Después `set_charset` indica la codificación.

Por ejemplo, con `$conexion->set_charset("utf8mb4");` se pueden enviar correctamente nombres como «África». Sin este ajuste dependeríamos del valor predeterminado del servidor. Sin el modo de excepciones podrían fallar consultas sin entrar en el bloque que deshace los cambios.

### Consultas preparadas, parámetros y resultados

En [mRegiones.php](administracion/modelos/mRegiones.php), `buscarPorId` separa la instrucción SQL del dato recibido.

```php
$consulta = $conexion->prepare("SELECT * FROM REGIONES WHERE idRegion = ?");
$consulta->bind_param("i", $idRegion);
$consulta->execute();
$resultado = $consulta->get_result();
$region = $resultado->fetch_assoc();
```

El signo `?` reserva un valor. En `bind_param`, `i` representa un entero, `d` un decimal y `s` un texto. Cada letra corresponde a un dato, en orden. `fetch_assoc` devuelve una fila con claves como `nombre` y `fetch_all(MYSQLI_ASSOC)` devuelve una lista de filas. Si se concatenara el dato con el SQL se perdería la separación entre instrucciones y valores.

Un parámetro no sustituye al nombre de una tabla. Por eso [mPartidas.php](administracion/modelos/mPartidas.php), en `leerEstado` y `borrarEstado`, usa una lista fija de tablas y reserva el marcador para el identificador. Sin esa lista se perdería el control de qué tablas se pueden consultar o modificar.

### Relaciones, alias y orden

En [mSoluciones.php](administracion/modelos/mSoluciones.php), `obtenerSoluciones` une consecuencias, regiones y soluciones. Por ejemplo, `JOIN REGIONES ON SOLUCIONES_CONSECUENCIAS.idRegion = REGIONES.idRegion` permite mostrar el nombre de la región junto a los puntos. Sin la unión solo tendríamos su identificador.

`REGIONES.nombre AS nombreRegion` da un nombre al campo que llega a la vista. Se conserva porque `vSoluciones.php` lee `$solucion["nombreRegion"]`. Quitar el alias sin adaptar la vista dejaría la celda sin ese dato. En `mRanking::listar`, `ORDER BY` ordena primero por bienestar descendente y usa la duración y el usuario para resolver empates.

### Transacciones, bloqueo de filas y último identificador

En `mPartidas::crearPartida` se inicia una transacción y se bloquea la fila del jugador con `SELECT ... FOR UPDATE`. Si dos peticiones buscan la siguiente ranura libre para ese usuario, la segunda espera a que termine la primera. Sin ese bloqueo ambas podrían elegir el mismo hueco.

En `mPartidas::modificar`, `mProblemas::altaProblema` y `mSoluciones::modificarSolucion`, los cambios relacionados se confirman juntos. Este ejemplo resume el orden.

```php
$conexion->begin_transaction();
try {
    $consultaPregunta->execute();
    $idProblema = $conexion->insert_id;
    // Aquí se guardan las respuestas con ese identificador.
    $conexion->commit();
} catch (Throwable $error) {
    $conexion->rollback();
    throw $error;
}
```

`insert_id` recupera el identificador generado en esa conexión. `commit` confirma y `rollback` deshace los cambios pendientes. `throw` comunica el fallo al código que llamó a la función. Sin transacción, un fallo en la última respuesta podría dejar una pregunta incompleta.

### Restricciones de las tablas

En [impacto_global.sql](administracion/sql%20%28Local%29/impacto_global.sql), `PRIMARY KEY` identifica una fila, `UNIQUE` evita repeticiones y `FOREIGN KEY` enlaza registros de tablas distintas. Por ejemplo, la clave de `DECISIONES` combina partida y problema. La misma pregunta puede aparecer en dos partidas, pero una partida no puede registrar dos decisiones para el mismo problema.

`CHECK` limita valores, como el bienestar. `ON DELETE CASCADE` propaga el borrado en las relaciones que lo declaran. Se conservan para que la base también controle la integridad. Sin ellas podrían quedar datos repetidos o referencias que apunten a filas inexistentes.

### Carga del banco de preguntas

[Preguntas y respuestas](administracion/sql%20%28Local%29/preguntas_respuestas.sql) define y ejecuta el procedimiento `cargar_banco_impacto_global_133`. `DELIMITER` permite que el cliente SQL distinga los puntos y coma internos del final del procedimiento. `SELECT ... INTO` guarda resultados en variables. Por ejemplo, `SELECT COUNT(*), MIN(idRegion) INTO v_total, v_r1 FROM REGIONES WHERE nombre = 'América del Norte';` permite comprobar que hay exactamente una coincidencia antes de usar su ID.

`SIGNAL` indica que no se cumplen los requisitos. `DECLARE EXIT HANDLER FOR SQLEXCEPTION` intercepta los errores, ejecuta `ROLLBACK` y `RESIGNAL` comunica el motivo. `LAST_INSERT_ID()` enlaza cada solución con el registro recién creado. Sin estas medidas, importar el banco en otra instalación podría dejar datos a medias o preguntas asociadas a otra región.

### Datos de demostración y ranking

En [datos.sql](administracion/sql%20%28Local%29/datos.sql) se usan variables como `@demo_partida_1`, que mantienen un valor durante la conexión. `ASCII` convierte una letra en número, `MOD` calcula el resto de una división y `CASE` elige el resultado. Por ejemplo, `MOD(ASCII('B') - 65, 4)` da 1. `LEAST(100, GREATEST(0, 105))` da 100. Se conserva el cálculo para que los datos de muestra sean repetibles y respeten los límites.

En [ranking_demo.sql](administracion/sql%20%28Local%29/ranking_demo.sql) la consulta interior, llamada `demo`, obtiene la primera partida de cada usuario con `MIN`. La exterior agrupa sus regiones con `GROUP BY` y calcula `ROUND(AVG(...))`. Para 60 y 80, la media es 70. `LEFT JOIN` seguido de `IS NULL` omite los usuarios ya clasificados. Si mezcláramos todas las partidas antes de calcular la media, el resultado podría corresponder a varias partidas a la vez.

## 4. JavaScript en el navegador

### Peticiones asíncronas y gestión de errores

En `cMapa.pedirJuego`, `fetch` inicia la petición y devuelve una promesa, un resultado que estará disponible más adelante. Dentro de una función `async`, `await` permite esperar ese resultado sin bloquear el resto de la página.

```js
const respuesta = await fetch("api/juegoMapa.php");
const datos = await respuesta.json();
if (!respuesta.ok) {
    throw new Error(datos.error);
}
```

Se revisa `ok` porque una respuesta HTTP 403 también llega al navegador. En `cMapa.responder`, `finally` restablece el estado de los botones tanto si la petición funciona como si falla. Sin ese bloque, un error podría impedir el siguiente intento. En `mPartidas.listarPartidas`, un 401 redirige al acceso del jugador.

### URL e historial del navegador

En `cMapa.cargarJuego`, `new URL(window.location.href)` permite consultar `searchParams.get("nueva")`. Tras crear la partida, se elimina ese parámetro y `history.replaceState` actualiza la dirección sin recargar. Por ejemplo, `mapa.html?nueva=1` pasa a `mapa.html`. Si se dejara el parámetro, recargar podría ocupar otra ranura.

En `vMapa.mostrarBanderas` y `vInformeRegion.mostrar`, `encodeURIComponent` protege el nombre de archivo dentro de la ruta. Por ejemplo, `"nueva zelanda.png"` se escribe como `"nueva%20zelanda.png"`. Sin codificarlo, caracteres como `#` podrían interpretarse como parte de la dirección.

### Módulos de JavaScript y orden de carga

En [mapa.html](juego/mapa.html) los scripts clásicos se cargan en orden. Por ejemplo, `appMapa.js` necesita que ya existan `mMapa`, `vMapa` y `cMapa`. Si se coloca primero, el navegador no conoce esas clases.

El lector se carga con `type="module"`. En [cLecturaPregunta.js](juego/js/controladores/cLecturaPregunta.js), `import { mLecturaPregunta } from "../modelos/mLecturaPregunta.js";` recupera la clase que el modelo comparte con `export`. Se mantiene el módulo porque el navegador resuelve así las dependencias del lector. Sin `type="module"` esas importaciones no se podrían ejecutar.

### Eventos, funciones que se pasan como argumento y `bind`

En `cMapa.iniciarEventos`, `this.seleccionarRegion.bind(this)` prepara una función que recuerda al controlador cuando se pulse el botón. Sin `bind`, el navegador usaría el elemento que recibió el evento como `this` y no encontraría `this.juego`.

En `pintarPregunta`, `this.responder.bind(this, 3, 10)` dejaría fijados la región 3 y el problema 10. Cuando la vista llama a `responder(42)`, el controlador recibe los tres valores. La función del clic recuerda la opción de su vuelta del bucle. Así la vista puede crear botones sin conocer la petición al servidor.

En `comprobarClickFuera`, `closest` también comprueba los elementos padres. Un clic sobre una imagen dentro de un botón cuenta como clic en el botón. `stopPropagation` impide que el mismo clic cierre una tarjeta. `preventDefault` evita la acción normal del navegador, por ejemplo, desplazar la página al usar la rueda sobre el mapa.

### Datos de los elementos, clases y accesibilidad

En `vMapa.actualizarRegiones`, `boton.dataset.bienestar = "verde"` genera el atributo `data-bienestar="verde"` que utiliza el CSS. `classList` cambia clases como `visible`. `replaceChildren()` vacía el contenido anterior antes de mostrar nuevas respuestas. Sin estos pasos se mezclarían preguntas o quedarían indicadores anticuados.

`aria-label`, `aria-hidden`, `aria-disabled` y `role="status"` comunican el nombre, estado y avisos a tecnologías de asistencia. Por ejemplo, `aria-disabled="true"` informa de un bloqueo, pero el controlador también tiene que impedir el clic. En `vInformeRegion.mostrar`, `showModal()` abre el diálogo y `focus` sitúa el foco en el título. Quitar estas medidas dificultaría usar la interfaz con teclado o lector de pantalla.

### Observación de cambios y lectura en voz alta

En `cMapa.iniciarSonidoTarjetas` y [cLecturaPregunta.js](juego/js/controladores/cLecturaPregunta.js), `MutationObserver` avisa cuando cambian los elementos observados. Por ejemplo, al reemplazar las respuestas se detiene la lectura anterior. Sin el observador podría seguir sonando la pregunta que ya desapareció.

La vista `vLecturaPregunta.obtenerTexto` usa una expresión regular para leer «A. Ahorrar agua» como «Opción A. Ahorrar agua». En [mLecturaPregunta.js](juego/js/modelos/mLecturaPregunta.js), `SpeechSynthesisUtterance` contiene el texto y `speechSynthesis.speak` lo lee. `onend` y `onerror` restauran el botón. La disponibilidad se comprueba porque las voces dependen del navegador y del sistema. Sin la comprobación, un equipo sin síntesis de voz podría fallar al iniciar el lector.

### Carga de recursos y temporizadores

En [cargandoJuego.js](juego/js/cargandoJuego.js), `esperarImagen` usa `decode()` o espera a que la imagen se cargue o falle. `fondosDelJuego` lee el estilo aplicado con `getComputedStyle` y busca las rutas `url(...)` mediante `matchAll`. Sin esto quedarían fuera los fondos, que no aparecen en `document.images`.

`Promise.allSettled(cargas)` espera a que cada tarea termine, incluso si alguna falla. `setTimeout(mostrarJuego, 4200)` permite continuar si un recurso tarda demasiado. `clearTimeout` cancela el aviso pendiente cuando ya no hace falta. Sin el límite, la pantalla de carga podría permanecer abierta. En `musica.esperarCarga` también se retiran los eventos cuando se resuelve la espera.

### Funciones de inicialización y variables compartidas

[efectos.js](juego/js/audio/efectos.js) ejecuta `window.efectos = iniciarEfectos();`. La función crea los reproductores y devuelve un objeto con métodos. Por ejemplo, `window.efectos.reproducir("boton")` utiliza la lista de audios que preparó la función aunque esta ya haya terminado. Esto se llama cierre o *closure*. Se conserva para compartir el volumen y reutilizar los audios. Si la lista se creara de nuevo en cada clic, se perdería el estado del reproductor.

`Object.hasOwn` comprueba si el nombre pertenece al catálogo. Por ejemplo, `Object.hasOwn(sonidos, "boton")` da verdadero si existe esa clave. Sin la comprobación, un nombre desconocido podría provocar un error al reproducir el archivo. En `cMapa.actualizarJuego`, `Object.values(juego.regiones)` obtiene una lista de regiones, aunque sus claves sean IDs que no empiezan en cero. Sin esta conversión no se podría recorrer ese objeto directamente con `for...of`.

### Sonido y almacenamiento local

En [musica.js](juego/js/audio/musica.js) y [efectos.js](juego/js/audio/efectos.js), `new Audio()` crea un reproductor. `new URL("archivos/", document.currentScript.src)` localiza los sonidos a partir del propio script. `play()` devuelve una promesa que puede fallar hasta el primer clic. Por eso se controla el rechazo. Sin ese control el navegador podría dejar la música sin iniciar.

`localStorage` conserva el volumen entre visitas. `sessionStorage` guarda para esa pestaña la posición de la música y qué partida ya hizo sonar el final. Por ejemplo, `localStorage.getItem("impactoGlobal.volumenMusica")` puede devolver el texto `"0.3"`. Se convierte a número y se comprueba el intervalo de 0 a 1. `pagehide` y `pageshow` permiten guardar y recuperar la posición incluso al volver atrás. Sin almacenamiento se usarían los valores predeterminados y podría repetirse el sonido final.

### Movimiento del mapa, rueda y control táctil

En `cMapa.iniciarArrastre`, `pointerId` identifica el ratón o el dedo. `setPointerCapture` permite seguir recibiendo el movimiento fuera del área inicial y `releasePointerCapture` termina la captura. Sin ella podría interrumpirse el arrastre al cruzar el borde. La rueda se registra con `passive: false` para poder cancelar el desplazamiento normal.

En [mMapa.js](juego/js/modelos/mMapa.js), `cambiarZoom` usa `Math.exp` para ajustar la escala de forma progresiva. `Math.max` y `Math.min` la limitan entre 1 y 4. `actualizarMovimiento` recorre el 18 % de la distancia pendiente en cada paso. Si faltan 100 píxeles, avanza 18 en el primer paso. Sin este cálculo habría saltos y cambiaría la sensación del movimiento.

### Animación y resultado final

`cMapa.animar` usa `requestAnimationFrame` para dibujar antes del siguiente refresco. En `vInformeRegion.mostrar` se esperan dos fotogramas para que el navegador llegue a dibujar el valor inicial antes de cambiarlo. Sin esa separación, la barra podría aparecer directamente en el resultado final.

En [vResultadoFinal.js](juego/js/vistas/vResultadoFinal.js), `mostrar` usa `performance.now()` y una curva cúbica para frenar al acercarse a la cifra final. Si el avance es 0,5, `1 - (1 - 0.5) ** 3` vale 0,875. `cerrar` cancela la animación. `lanzarParticulas` combina `Math.cos` y `Math.sin` para repartir las posiciones y prepara los elementos en un `DocumentFragment`. Quitar este cálculo cambiaría la distribución y la animación de cierre.

### Números, fechas y pantalla completa

En `vResultadoFinal`, `Intl.NumberFormat("es-ES")` presenta los decimales con coma. `vMapa` usa también `toLocaleString` y `Number.isFinite`. Así, 42.5 se puede presentar como 42,5 y los valores que no son números válidos no estropean la media de estadísticas. En `vPartidas.formatearFecha` se separan fecha y hora para mostrar los minutos sin segundos. Sin estas conversiones se verían los formatos internos.

En [pantallaCompleta.js](juego/js/pantallaCompleta.js), `cambiarPantalla` comprueba si el navegador ofrece la API estándar o la variante WebKit. `entrar.call(raiz)` ejecuta el método elegido sobre el elemento correcto. Por ejemplo, en un navegador compatible equivale a llamar a `raiz.requestFullscreen()`. Sin comprobar la disponibilidad o sin indicar el elemento, la operación podría fallar.

## 5. Estilos que dependen del estado del juego

- **Variables y medidas adaptables.** En `juego/css/mapa.css`, `--tamano-boton` se reutiliza mediante `var`. Por ejemplo, `clamp(2.75rem, 5.5vw, 5.5rem)` adapta el tamaño sin superar los límites. En `mapa-ajustes.css`, `calc` y `dvh` dejan sitio para la cabecera según la altura visible. Sin estos límites, una tarjeta puede salirse de la pantalla.
- **Selectores de estado.** En `mapa-ajustes.css`, `:has(+ #fotoInforme[hidden])` comprueba si la foto siguiente está oculta. `:is(ul, form)` agrupa elementos del diálogo. En `orientacion-juego.css`, `:not` deja visible el aviso de giro. Si se eliminan por no aparecer literalmente en el HTML, cambia la presentación de esos estados.
- **Orientación y movimiento reducido.** En `juego-tactil.css`, `orientacion-juego.css` y `resultado-final.css`, las consultas `@media` distinguen las capacidades del dispositivo y las preferencias de movimiento. Por ejemplo, `prefers-reduced-motion: reduce` permite omitir animaciones. `vResultadoFinal.mostrar` consulta esa misma preferencia con `matchMedia`. Sin ambas partes podrían seguir ejecutándose animaciones que el usuario ha pedido reducir.
- **Transiciones y fotogramas.** En `mapa-ajustes.css`, `@keyframes avisoPuntos` cambia la opacidad y la posición del aviso. `vInformeRegion.mostrar` cambia la variable CSS `--nivel` con `style.setProperty`. Un bienestar de 75 produce una escala de 0,75. La transición muestra el recorrido entre las dos medidas. Al retirarla se pierde la animación aunque el número sea correcto.

## 6. Límites que conviene conocer antes de hacer cambios

- **Instalación desde cero.** El esquema incluido crea `PARTIDAS` con `nombre` obligatorio. `mPartidas::crearPartida` no envía ese campo y espera `ranura`, `ultimo_guardado`, `estado` y `estado_juego`, que faltan en ese script. El primer fallo observado al crear una partida fue la ausencia de `ranura`. El esquema se ha conservado porque no se ha verificado qué versión de la base se usa en la instalación del equipo.
- **Continuar.** `cPartidas.continuarPartida` abre `mapa.html?idPartida=...`. `cMapa.cargarJuego` solo interpreta `nueva` y la consulta GET de la API lee la partida de la sesión. Cambiar la forma de recuperar una partida supone decidir cómo restaurar su estado y validar su propietario.
- **Rutas del panel.** La configuración local revisada permite `cPartidas::listar` y `cSoluciones::altaSolucion`, pero esos métodos no están definidos. Se conservan las rutas y las vistas implicadas porque la configuración es local y completar esas acciones supondría añadir comportamiento.
- **Posiciones del mapa.** El orden de los marcadores no coincide con los identificadores de MySQL. Por ejemplo, el primero corresponde a la región 3. La correspondencia de `cMapa` se mantiene para evitar que un clic abra otra región.
- **Partidas guardadas.** El panel puede trabajar con las tablas de detalle y el juego guarda el mapa en `estado_juego`. No se ha supuesto que los dos formatos sean intercambiables. Se mantienen los métodos y la vista de partidas relacionados con ambos formatos.
