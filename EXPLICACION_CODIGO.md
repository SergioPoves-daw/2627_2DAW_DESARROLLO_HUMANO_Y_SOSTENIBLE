# Cómo funciona el código de Impacto Global

[Volver al README](./readme.md) · [Partidas](#crear-y-recuperar-una-partida) · [Instalación](#instalación-y-datos-iniciales) · [Ranking](#guardado-y-ranking) · [Logros](#logros-por-partida)

**Recorrido práctico** · [De la pregunta al guardado](#del-botón-a-la-base-de-datos) · [Estados del mapa](#cómo-se-abre-el-siguiente-destino) · [Informe regional](#cómo-se-construye-el-informe-regional) · [Dos sesiones simultáneas](#qué-ocurre-si-dos-sesiones-guardan-a-la-vez) · [Pruebas](#7-pruebas-de-una-partida)

## Qué ocurre al pulsar una respuesta

1. En [vMapa.js](juego/js/vistas/vMapa.js), `mostrarOpciones` crea un botón por opción. Cada botón conoce el identificador de su solución.
2. En [cMapa.js](juego/js/controladores/cMapa.js), `pintarPregunta` asocia el botón a la región y al problema. `responder` desactiva los botones y envía los tres identificadores.
3. En [juegoMapa.php](juego/api/juegoMapa.php), el bloque final comprueba la sesión y el token. `responderPregunta` valida la opción, calcula los cambios y, en la cuarta respuesta, genera el informe y abre las siguientes fronteras.
4. `guardarJuego` llama a [mPartidas.php](administracion/modelos/mPartidas.php). Si se guarda bien, actualiza la sesión. `enviarJuego` devuelve al navegador los datos que debe mostrar.
5. `cMapa` actualiza el mapa y pasa los cambios reales a [cLogros.js](juego/js/controladores/cLogros.js). El controlador comprueba los logros y la vista anuncia los nuevos. Al terminar la petición, `cMapa` vuelve a habilitar los controles.

Supongamos que una región tiene 97 puntos, la medida suma 8 y el máximo es 100. El informe y el historial registran **+3**, porque ese es el cambio real. Si la medida también perjudica a otra región, su pérdida se registra por separado.

### Del botón a la base de datos

Sigamos la decisión sobre el agua del [ejemplo del README](./readme.md#qué-cambia-en-el-mapa). En la instalación inicial, América del Norte es la región `3`, el problema del agua es el `1` y comprar derechos a los agricultores es la solución `4`. El ejemplo supone que el sorteo ha colocado ese problema en primer lugar.

```mermaid
sequenceDiagram
    actor J as Jugador
    participant M as cMapa
    participant A as juegoMapa.php
    participant P as mPartidas
    participant B as MariaDB
    participant L as cLogros
    J->>M: Elige comprar derechos de agua
    M->>A: POST con región 3, problema 1, solución 4 y token
    A->>A: Valida la opción y calcula los cambios
    opt Cuarta respuesta de la región
        A->>A: Genera el informe y abre fronteras
    end
    A->>P: guardarPartida
    P->>B: Bloquea la fila y comprueba la revisión
    alt La revisión coincide
        P->>B: Actualiza la partida y confirma los cambios
        P-->>A: Guardado correcto
        A-->>M: Mapa actualizado y cambios aplicados
        M->>L: Comprueba la decisión
        M-->>J: Muestra puntos, mapa y avisos
    else Ya existe una revisión posterior
        P->>B: Revierte la transacción
        P-->>A: Guardado rechazado
        A-->>M: HTTP 409
        M-->>J: Indica que debe volver a Continuar
    end
```

El navegador envía los identificadores. El servidor obtiene los intervalos de la partida y sortea los puntos. Si salen +12 y −5, esta es la parte de `decisiones[3][1]` que recibe el navegador.

```json
{
  "idSolucion": 4,
  "cambios": [
    { "nombre": "América del Norte", "puntos": 12 },
    { "nombre": "Centroamérica y Caribe", "puntos": -5 }
  ]
}
```

Con esos valores se pueden seguir tres cálculos distintos.

- **Mapa.** América del Norte pasa de 76 a 88 y Centroamérica y Caribe pasa de 63 a 58. La media sube de 1.231 / 19 a 1.238 / 19, es decir, del 64,79 % al 65,16 %.
- **Racha.** `cMapa.responder` suma 12 − 5 y multiplica por 100 antes de redondear. El balance interno es 700 centésimas. Su signo positivo hace avanzar la racha una decisión.
- **Historial.** Si se repite la petición, `responderPregunta` encuentra la decisión registrada y devuelve el estado existente. Así evita un segundo sorteo de puntos en el servidor.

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

El mapa envía su propio token en `X-Juego-Token`. Si iniciamos otra partida, una pestaña antigua conserva el token anterior y recibe un 403 al intentar modificar la nueva. Las acciones `nueva` y `cargar` usan la sesión de jugador. Al recuperar una partida se genera un token nuevo.

### Datos opcionales, validación y comparaciones estrictas

En `cRegiones::modificar`, `isset` comprueba si hay un dato distinto de null. `filter_var` valida un valor que ya tenemos. En `juegoMapa.php → responderPregunta`, `filter_input` lee y valida un campo de la petición. Por ejemplo, `filter_var("12", FILTER_VALIDATE_INT)` da el entero 12. Con `"doce"` devuelve falso.

`===` compara valor y tipo. `in_array(3, [1, 2, 3], true)` acepta el entero 3 y rechaza el texto `"3"`. Por eso se convierten a enteros los identificadores del catálogo. Sin normalizarlos, una respuesta válida podría no coincidir. Sin la validación se podría asignar una opción ajena al problema actual.

`mb_strlen` cuenta caracteres según la codificación, en lugar de contar bytes. Por ejemplo, en UTF-8 `mb_strlen("Ávila")` da 5. Se conserva para aplicar el límite del nombre de región también cuando hay tildes.

### Texto en HTML y caracteres especiales

En [vJugar.php](administracion/vistas/vJugar.php) y [vModificarPartida.php](administracion/vistas/vModificarPartida.php) se usan `htmlspecialchars` o `htmlentities` para escribir datos como texto. Por ejemplo, `htmlspecialchars("<b>")` produce `&lt;b&gt;`. El navegador muestra los símbolos. Sin esta conversión podría interpretar los datos como etiquetas. En JavaScript, `vMapa.mostrarOpciones` utiliza `textContent` por el mismo motivo.

## 2. Peticiones y lógica del juego

### GET, POST, cabeceras y respuestas HTTP

El mapa consulta [juegoMapa.php](juego/api/juegoMapa.php). Una petición GET recupera la partida de la sesión. Las demás operaciones utilizan POST. Por ejemplo, `new URLSearchParams({ idRegion: 3 })` prepara el texto `idRegion=3` que PHP lee como dato de formulario.

| Operación | Cabecera `X-Juego-Accion` | Datos enviados |
| --- | --- | --- |
| Crear | `nueva` | Ranura y, si se sustituye una partida, su identificador |
| Recuperar | `cargar` | `idPartida` |
| Entrar en una región | `elegir` | `idRegion` |
| Responder | Sin cabecera de acción | `idRegion`, `idProblema` e `idSolucion` |

Para elegir una región y responder, el navegador también envía `X-Juego-Token`.

En `juegoMapa.php`, `header` indica que se devuelve JSON y que no se debe guardar una copia en caché. `enviar` establece el estado HTTP y termina con `exit` para no mezclar respuestas. Sin esto se podría reutilizar un estado antiguo o añadir texto a la respuesta. En el panel, `header("Location: index.php")` redirige y `exit` impide continuar ejecutando la vista anterior.

| Código | Ejemplo en el proyecto |
| --- | --- |
| 200 | La petición se completó. |
| 400 | Falta un identificador o el JSON del formulario no es válido. |
| 401 | Falta iniciar sesión como jugador. |
| 403 | El token no corresponde a la partida o al formulario. |
| 404 | No se encontró la región o la partida. |
| 405 | El mapa recibió un método distinto de GET o POST. |
| 409 | Hay otra región activa o ha cambiado la partida de la ranura elegida. |
| 422 | La solución no pertenece a la pregunta actual. |
| 500 | El servidor no pudo completar la operación. |

### Crear y recuperar una partida

En [cPartidas.js](juego/js/controladores/cPartidas.js), **Nuevo juego** solicita confirmación si la ranura está ocupada. [mPartidas.js](juego/js/modelos/mPartidas.js) envía la selección al servidor. Al crear la partida, PHP sortea las preguntas y guarda el estado inicial. **Continuar** abre la partida seleccionada si tiene progreso guardado.

En ambos casos, `cMapa.cargarJuego` lee `idPartida` de la URL y solicita la acción `cargar`. El servidor obtiene el usuario de la sesión y llama a `buscarPorId($idPartida, $idUsuario)`. Así comprueba que la partida pertenece al jugador antes de restaurar `estado_juego`.

La API valida la versión y comprueba que el estado incluya regiones, preguntas, decisiones, efectos y fronteras. Después renueva el token, reinicia la referencia de tiempo y guarda la partida en la sesión. `enviarJuego` retira los efectos internos, las fronteras y la versión de la respuesta. El jugador puede ver los destinos de una opción antes de elegirla, pero los puntos se calculan en el servidor.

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

### Cómo se abre el siguiente destino

El servidor controla el recorrido con `regionActiva`, el campo `estado` de cada región y las conexiones de `FRONTERAS`. En el primer turno todas las regiones están disponibles. Al elegir una, `elegirRegion` bloquea temporalmente las demás que aún quedan por completar.

```mermaid
flowchart TD
    A["Elegir una región disponible"] --> B["Responder el problema actual"]
    B --> C{"¿Es la cuarta respuesta?"}
    C -->|No| B
    C -->|Sí| D["Guardar el informe y marcar la región como completada"]
    D --> E{"¿Quedan regiones sin completar?"}
    E -->|No| F["Mostrar el resultado global"]
    E -->|Sí| G{"¿Quedan vecinas sin completar?"}
    G -->|Sí| H["Habilitar esas vecinas"]
    G -->|No| I["Buscar salidas desde las demás regiones completadas"]
    I --> K{"¿Hay alguna salida?"}
    K -->|Sí| H
    K -->|No| L["Habilitar las regiones aisladas"]
    H --> A
    L --> A
```

En [juegoMapa.php](juego/api/juegoMapa.php), `abrirSiguienteFrontera` utiliza esta búsqueda para que el recorrido pueda continuar incluso si se llega a un extremo. Si la primera región completada es la 3, `marcarVecinas` encuentra las conexiones con las regiones 9, 4 y 17. El jugador escoge una y las otras dos vuelven a quedar bloqueadas mientras responde.

### Cómo se construye el informe regional

[crearInformeRegion](juego/api/informeRegion.php) recibe la partida justo después de aplicar la cuarta decisión. Para interpretar el informe conviene distinguir cuatro momentos.

| Momento | Campo | Ejemplo |
| --- | --- | ---: |
| Se crea la partida | `bienestar_inicial` | 63 |
| El jugador entra en la región después de una pérdida externa | `bienestar_al_empezar` | 58 |
| La cuarta respuesta cierra el informe | `informe.despues` | 73 |
| Una decisión posterior en otra región resta seis puntos | `bienestar_actual` | 67 |

El informe conserva una subida de **15 puntos** y la escena verde. El mapa muestra 67 y pinta el marcador de naranja. Para el logro «Prosperidad compartida», el valor que debe superarse al final es 63.

El generador recorre los cambios de las cuatro decisiones, omite los de cero puntos y conserva el mayor aumento y la mayor pérdida individuales. Busca el relato y la imagen por identificador de región y color en [relatos.json](juego/api/informes/relatos.json). Solo utiliza una frase local si la consecuencia recae en la propia región. Así evita atribuir a una región vecina una descripción escrita para otra.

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

En `mPartidas::crearPartida` se inicia una transacción y se bloquea la fila del jugador con `SELECT ... FOR UPDATE`. Si dos peticiones intentan usar la misma ranura, la segunda espera. Antes de sobrescribir, el modelo compara el identificador que confirmó el jugador con el que ocupa la ranura. Si ha cambiado, revierte la operación y la API devuelve un 409.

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

En [estructura.sql](instalacion/estructura.sql), `PRIMARY KEY` identifica una fila, `UNIQUE` evita repeticiones y `FOREIGN KEY` enlaza registros de tablas distintas. Por ejemplo, la clave de `DECISIONES` combina partida y problema. La misma pregunta puede aparecer en dos partidas, pero una partida no puede registrar dos decisiones para el mismo problema.

`CHECK` limita valores, como el bienestar. `ON DELETE CASCADE` propaga el borrado en las relaciones que lo declaran. Se conservan para que la base también controle la integridad. Sin ellas podrían quedar datos repetidos o referencias que apunten a filas inexistentes.

### Instalación y datos iniciales

[El formulario](instalacion/index.php) recoge la conexión y la cuenta de administrador. [instalar.php](instalacion/instalar.php) comprueba el token de sesión, los permisos de escritura y la ausencia de una configuración previa. Se conecta a la base indicada y usa `SHOW TABLES` para comprobar que está vacía.

1. `ejecutarSQL` usa `multi_query` para ejecutar [estructura.sql](instalacion/estructura.sql). La tabla `PARTIDAS` admite cuatro ranuras por usuario. `CHECK` limita el número de ranura a 1–4 y `UNIQUE (idUsuario, ranura)` impide duplicarla para un mismo jugador.
2. En una transacción, el asistente carga [datos.sql](instalacion/datos.sql) y crea al administrador con `password_hash`. El banco inicial contiene **19 regiones, 133 problemas y 532 soluciones**. Cada problema ofrece cuatro opciones. La tabla `SOLUCIONES_CONSECUENCIAS` indica las regiones afectadas y el intervalo de puntos de cada efecto.
3. Tras confirmar los datos, el instalador escribe `configDB.php`, que carga [configDB.example.php](administracion/config/configDB.example.php) y asigna los valores de conexión. Crea `instalado.lock`, intenta eliminar los archivos de instalación y redirige al inicio de sesión.

Si falla la carga de datos, `rollback` revierte las inserciones. Las tablas se crearon antes de la transacción y pueden seguir ahí. Por eso un segundo intento puede indicar que la base ya contiene tablas.

### Guardado y ranking

`mPartidas::guardarPartida` actualiza `estado_juego` y los registros de detalle. El JSON permite reanudar el mapa con el mismo sorteo y las mismas decisiones. Las tablas de detalle relacionan la partida con sus regiones, preguntas y respuestas. El campo `ultimo_guardado` indica cuándo se guardó por última vez.

`guardarJuego` suma a `duracion_seg` los segundos transcurridos desde la referencia de tiempo de la sesión. Al completar las 19 regiones, `actualizarRanking` calcula la media de bienestar y la redondea a dos decimales. `RANKING` tiene una fila por jugador. Un resultado superior sustituye al anterior y, a igualdad de bienestar, se conserva la partida más corta.

Por ejemplo, una partida con 82,50 puntos en 700 segundos supera a otra con 82,50 en 760 segundos. Una de 82,49 queda por detrás aunque dure menos. [mRanking.php](administracion/modelos/mRanking.php) ordena los empates por duración, deja los tiempos desconocidos al final del empate y usa `idUsuario` como último criterio. El [menú](juego/index.php) muestra los tres primeros y [ranking.php](juego/ranking.php) ofrece la clasificación completa.

### Dónde queda guardada cada respuesta

| Tabla | Qué permite consultar | Ejemplo de la decisión sobre el agua |
| --- | --- | --- |
| `PARTIDAS` | Propietario, ranura, fecha del último guardado y estado completo en JSON | Los cambios reales de +12 y −5 quedan en `estado_juego`. |
| `REGIONES_PARTIDA` | Bienestar inicial, bienestar actual y estado por región | Las regiones 3 y 9 quedan en 88 y 58. |
| `PROBLEMAS_SORTEADOS` | Problemas que entraron en la selección de esa partida | El problema 1 figura entre los cuatro de América del Norte. |
| `DECISIONES` | Respuesta elegida para cada problema | El problema 1 queda asociado a la solución 4. |
| `RESULTADO` | Regiones afectadas por cada solución elegida | La solución 4 queda vinculada a las regiones 3 y 9. |
| `RANKING` | Récord de cada usuario | Solo se evalúa al finalizar la partida. |

Para saber **cuántos puntos** produjo una decisión anterior, consulta `decisiones` en el JSON de esa partida. `RESULTADO` identifica los destinos y `SOLUCIONES_CONSECUENCIAS` contiene los intervalos posibles. Ninguna de esas dos tablas permite reconstruir por sí sola el valor que salió en el sorteo.

### Qué ocurre si dos sesiones guardan a la vez

El token identifica la partida activa de una sesión. El contador `revision` permite detectar que otra sesión ya ha avanzado en la misma partida.

1. Dos sesiones del mismo usuario recuperan la revisión 8 de la misma ranura.
2. La primera responde. `guardarPartida` bloquea la fila con `FOR UPDATE`, comprueba la revisión y guarda la 9.
3. La segunda intenta guardar desde la revisión 8. El modelo lee la 9, detecta la diferencia y ejecuta `rollback`.
4. `guardarJuego` devuelve un 409. Al volver a **Continuar**, el segundo dispositivo recupera la revisión 9.

El campo `version` cumple otra función. Indica si el formato del JSON es compatible con `VERSION_JUEGO_MAPA`. Dos guardados consecutivos pueden compartir versión aunque tengan revisiones distintas.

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

Tras crear una partida, el navegador abre una dirección como `mapa.html?idPartida=42&nueva=1`. `cMapa.cargarJuego` usa la marca `nueva` para iniciar los logros. Después elimina esa marca con `history.replaceState` y conserva `mapa.html?idPartida=42`. Al recargar se recupera la misma partida sin reiniciar sus logros.

En `vMapa.mostrarBanderas` y `vInformeRegion.mostrar`, `encodeURIComponent` protege el nombre de archivo dentro de la ruta. Por ejemplo, `"nueva zelanda.png"` se escribe como `"nueva%20zelanda.png"`. Sin codificarlo, caracteres como `#` podrían interpretarse como parte de la dirección.

### Módulos de JavaScript y orden de carga

En [mapa.html](juego/mapa.html) los scripts clásicos definen las clases del mapa y de los logros. [appMapa.js](juego/js/appMapa.js) se carga con `type="module"` para poder usar `await cargarDatos()` al inicio. Primero obtiene el catálogo de logros y después conecta los modelos, vistas y controladores.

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

### Logros por partida

[logros.json](juego/js/modelos/logros.json) define el identificador, nombre, descripción e icono de los 58 logros. [cLogros.js](juego/js/controladores/cLogros.js) contiene las condiciones de desbloqueo. Para añadir un reto hay que definirlo en el catálogo y programar la condición con el mismo identificador.

| Momento | Qué comprueba el controlador |
| --- | --- |
| Al empezar | Reinicia el progreso local de esa partida y concede «Un pequeño comienzo». |
| Tras cada respuesta | Suma los cambios aplicados, cuenta destinos distintos y comprueba rachas, extremos regionales, medias continentales y variación respecto al inicio. |
| Al completar una región | Compara el bienestar con el cierre anterior y evalúa los logros de los continentes completados. |
| Al terminar el mapa | Aplica también las condiciones finales, como la diferencia entre regiones o la recuperación del bienestar global. |

Por ejemplo, si una región pasa de 97 a 100 y otra pierde 3 puntos, el balance real es cero. La racha se interrumpe aunque la opción pudiera sumar hasta 8 puntos en la primera región. Para «Misión de rescate» se recuerda qué regiones llegaron a cero, de modo que recuperar otra región distinta no concede el logro.

`localStorage` separa el progreso por identificador de partida.

| Clave de ejemplo | Contenido |
| --- | --- |
| `logros_42` | Identificadores obtenidos, para evitar avisos repetidos. |
| `progresoLogros_42` | Racha con signo, regiones que llegaron a cero y marca de haber bajado del 35 % global. |
| `bienestar_anterior_42` | Bienestar de cada región en el último cierre regional. |

[vLogro.js](juego/js/vistas/vLogro.js) muestra los avisos y el catálogo. [vResultadoFinal.js](juego/js/vistas/vResultadoFinal.js) presenta los logros al terminar. Estas claves son locales al navegador y al origen web. La recuperación de `estado_juego` desde MySQL no las sincroniza entre dispositivos.

### Qué logros permite el banco inicial

El catálogo contiene 58 definiciones. Para los retos de una sola decisión, los límites dependen de los destinos y de los intervalos de cada solución. Esta consulta de lectura permite comprobarlos en una instalación nueva o después de modificar el banco.

```sql
SELECT idSolucion,
       COUNT(DISTINCT idRegion) AS destinos,
       SUM(CASE WHEN puntos_max > 0 THEN 1 ELSE 0 END) AS posibles_mejoras
FROM SOLUCIONES_CONSECUENCIAS
GROUP BY idSolucion
HAVING COUNT(DISTINCT idRegion) >= 3
ORDER BY idSolucion;
```

Con [datos.sql](instalacion/datos.sql), 426 soluciones afectan a una región, 104 a dos y solo dos a tres. La consulta devuelve estas dos últimas.

| Solución | Destinos | Posibles mejoras | Intervalo que impide la tercera mejora |
| --- | ---: | ---: | --- |
| 347 | 3 | 2 | Europa Septentrional pierde entre 1 y 5 puntos. |
| 459 | 3 | 2 | África Central pierde entre 3 y 10 puntos. |

«Efecto mariposa» exige cinco destinos con un cambio efectivo. «Todos ganamos» exige tres mejoras y ninguna pérdida. El banco inicial no permite esos dos resultados. El límite inferior de cero puede anular una pérdida, pero nunca convertirla en una mejora.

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

## 6. Comprobaciones al modificar el juego

- **Regiones y fronteras.** Los marcadores de `cMapa` siguen un orden distinto al de los identificadores de MySQL. El primero corresponde a la región 3. Si cambias una región, revisa también su nombre en `comprobarContinentes` y sus conexiones en `FRONTERAS`.
- **Partidas guardadas.** Si cambia la estructura de `estado_juego`, revisa `VERSION_JUEGO_MAPA` y la validación de `cargar`. Prueba a reabrir una partida anterior y comprueba que conserva las preguntas, las respuestas y la región activa.
- **Umbrales.** El final visual usa tres franjas y los logros de bienestar global tienen condiciones propias. Con un 70 % exacto, por ejemplo, el final visual es naranja. Comprueba los valores límite en las vistas y en `cLogros`.
- **Guardado y ranking.** Prueba dos ranuras del mismo jugador, reabre la primera y comprueba el progreso. Al terminar ambas, verifica que el ranking conserve una sola entrada y que resuelva los empates por duración.

## 7. Pruebas de una partida

Estos casos sirven para comprobar una instalación de pruebas con el banco inicial. Los valores del sorteo pueden variar. Para verificar un cálculo, usa los puntos aplicados que muestra el juego.

| Caso | Acción | Resultado esperado |
| --- | --- | --- |
| Primera entrada | Crear una partida en una ranura libre y abrir el trofeo. | Se obtiene «Un pequeño comienzo». La media inicial es 64,79 % redondeada a dos decimales. |
| Guardado parcial | Contestar dos preguntas, volver al menú y abrir esa ranura en **Continuar**. | Se conservan las dos respuestas y sigue pendiente la tercera pregunta de la región activa. |
| Cierre regional | Completar primero América del Norte. | Se genera un informe y se habilitan Centroamérica y Caribe, Europa Septentrional y Norte de Asia. |
| Persistencia del informe | Anotar el porcentaje de cierre y volver a consultar el informe tras un efecto externo. | El mapa refleja el cambio y el informe conserva la cifra de cierre. |
| Racha | Encadenar cuatro balances positivos, recargar en el mismo navegador y obtener otro positivo. | Se concede «En racha» una sola vez. Un balance cero intermedio reiniciaría la cuenta. |
| Segunda ranura | Crear otra partida en una ranura libre y volver a la primera. | Cada ranura recupera su propio mapa. El catálogo muestra los logros del identificador seleccionado. |
| Cierre global | Completar las 76 decisiones y consultar el ranking. | Aparecen el final, el porcentaje global y los logros obtenidos. La clasificación conserva la mejor partida del usuario. |

### Cómo contrastar la media con la base de datos

La consulta siguiente calcula el bienestar por partida desde los detalles regionales. En una partida finalizada con el banco inicial deben aparecer 19 regiones. La columna `puntuacion_record` solo tendrá valor si esa partida ocupa la entrada del jugador en la clasificación.

```sql
SELECT p.idPartida, p.ranura, p.estado,
       COUNT(*) AS regiones,
       ROUND(AVG(r.bienestar_actual), 2) AS media_regional,
       k.bienestar_global AS puntuacion_record
FROM PARTIDAS AS p
JOIN REGIONES_PARTIDA AS r ON r.idPartida = p.idPartida
LEFT JOIN RANKING AS k ON k.idPartida = p.idPartida
GROUP BY p.idPartida, p.ranura, p.estado, k.bienestar_global
ORDER BY p.idPartida DESC;
```

El `LEFT JOIN` mantiene visibles las partidas que no tienen una entrada en el ranking. Si un jugador termina dos partidas, se pueden comparar las dos medias y ver cuál conserva el récord.
