# Entorno_01 — Sitio web / Panel de gestión

Descripción
- Proyecto web construido principalmente con PHP y recursos generados por Mobirise. Contiene páginas públicas, un sistema de login/roles y activos estáticos (CSS, JS, imágenes).
- Propósito: servir como sitio corporativo/portal con áreas privadas para distintos roles (Administrador, Auditor, Consultor, Editor) y paneles para gestión de contenido y archivos.

Características principales
- Páginas públicas y plantillas Mobirise: diseño responsivo con Bootstrap.
- Autenticación y roles: archivos de login y verificación en la carpeta `Login` y ficheros JSON con usuarios/credenciales.
- Gestión de contenido simple: carpetas para imágenes subidas y datos en JSON.

Estructura relevante del proyecto
- `index.php`, `index2.php` — entradas públicas del sitio.
- `datos.json`, `UandP.json` — datos y configuraciones almacenadas en JSON.
- `Actualizaciones/` — recursos y versión actual del sitio.
- `assets/` — CSS, JS, imágenes y librerías (Bootstrap, Mobirise, galerías, etc.).
- `Login/` — lógica de autenticación y páginas relacionadas:
  - `Login/index.php` — formulario de acceso.
  - `Login/procesar_login.php` — procesamiento de credenciales.
  - `Login/verificar_token.php` — verificación de sesiones/tokens.
  - `Login/consultor.php`, `Login/editor.php` — pantallas de panel según rol.
- `Info/`, `Planes/` — secciones del sitio con contenidos y activos propios.
- Carpetas de roles: `Login/Rol/` contiene subcarpetas como `Administrador`, `Auditor`, `Consultor`, `Editor`.

Archivos clave (ruta relativa)
- [index.php](index.php)
- [index2.php](index2.php)
- [datos.json](datos.json)
- [UandP.json](UandP.json)
- [Login/index.php](Login/index.php)
- [Login/procesar_login.php](Login/procesar_login.php)
- [Login/verificar_token.php](Login/verificar_token.php)

Requisitos
- Servidor web con PHP (recomendado PHP 7.4+).
- Acceso para subir archivos y permisos de escritura en las carpetas donde se almacenan imágenes o contenidos dinámicos.

Instalación / Despliegue
1. Copiar todo el contenido del repositorio al documento raíz del servidor web (por ejemplo, `public_html` o `www`).
2. Asegurar permisos de escritura en las carpetas que lo requieran (p. ej. `Login/Data/imagenes_subidas_inicio/`).
3. Revisar y actualizar los ficheros JSON de configuración/usuarios (`UandP.json`, `datos.json`) con datos reales.
4. Configurar el servidor para servir `index.php` como página de inicio.

Uso
- Acceder a la raíz del sitio en el navegador (p. ej. `https://midominio.com/`) para ver la página pública (`index.php`).
- Para áreas privadas, usar el formulario en [Login/index.php](Login/index.php). Los diferentes roles redirigen a paneles específicos dentro de `Login/`.

Cómo contribuir
- Hacer fork/branch, editar contenido o código PHP y enviar pull requests.
- Mantener la estructura de `assets/` y no sobrescribir recursos de Mobirise sin verificar compatibilidad.

Notas y recomendaciones
- Respaldar `UandP.json` y `datos.json` antes de hacer cambios en producción.
- Revisar `assets/` y `Actualizaciones/` para asegurar que las versiones de librerías (Bootstrap, Mobirise) sean coherentes.

Licencia
- Añadir licencia apropiada (p. ej. MIT) según política del proyecto.

Contacto
- Para soporte o dudas, editar el README con los datos de contacto del mantenedor del proyecto.
