# DESARROLLO HUMANO Y SOSTENIBLE
## Grupo 5

### ¿Qué es?
Un juego donde tendrás que solucionar los problemas de sostenibilidad que presenta el mundo,
dividido en distintas regiones. 

### ¿Cómo funciona?
Tus decisiones tendrán consecuencias positivas, negativas o ambas a la vez sobre las regiones,
según la opción que elijas para solucionar un problema.

### Abrir el proyecto en XAMPP

- Juego y guía en [juego/](juego/).
- Panel de administración en [administracion/](administracion/).

El juego y el panel comparten la conexión. Después de clonar, copia
administracion/config/configDB.example.php a administracion/config/configDB.php.
La plantilla apunta a la base local impacto_global de XAMPP. Ajusta la copia
local si usas otros datos de conexión. Los scripts SQL están en administracion/sql/.
Los relatos se leen desde juego/api/informes/relatos.json y sus imágenes se
guardan en juego/img/relatos/.
