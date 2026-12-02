================================================================================
GUIA DE DESPLIEGUE EN CPANEL - IBHUNTER (LARAVEL 10)
================================================================================

1. REQUISITOS DE PHP EN CPANEL (MultiPHP Manager)
--------------------------------------------------------------------------------
- Version de PHP requerida: PHP 8.1 o superior (recomendado PHP 8.2 o 8.3).
  (Nota: composer.json requiere "php": "^8.1").
- Extensiones PHP requeridas (verificar en Select PHP Version / PHP Extensions):
  * bcmath
  * ctype
  * curl
  * dom
  * fileinfo
  * filter
  * hash
  * json
  * mbstring
  * openssl
  * pcre
  * pdo
  * pdo_mysql
  * session
  * tokenizer
  * xml

2. ARQUITECTURA DE CARPETAS SEPARADAS EN CPANEL
--------------------------------------------------------------------------------
Para mayor seguridad, el nucleo de Laravel debe ir FUERA de public_html:

  /home/<usuario_cpanel>/
  ├── ibhunter_core/      <-- Todo el contenido del .zip EXCEPTO la carpeta public/
  └── public_html/        <-- Todo el contenido que estaba dentro de public/

Pasos:
a) Sube y descomprime el paquete .zip en /home/<usuario_cpanel>/ibhunter_core/.
b) Mueve todo el contenido de ibhunter_core/public/ hacia /home/<usuario_cpanel>/public_html/
   (incluyendo archivos ocultos como .htaccess).
c) Edita /home/<usuario_cpanel>/public_html/index.php y actualiza las rutas para
   apuntar a ibhunter_core:

   require __DIR__.'/../ibhunter_core/vendor/autoload.php';
   $app = require_once __DIR__.'/../ibhunter_core/bootstrap/app.php';

   Adicionalmente, antes de $kernel = $app->make(...), si es necesario enlazar
   public_path() a public_html, agrega:
   $app->usePublicPath(__DIR__);

3. CONFIGURACION DE .ENV Y COMANDOS INICIALES
--------------------------------------------------------------------------------
a) Copia .env.example a .env dentro de /home/<usuario_cpanel>/ibhunter_core/.
b) Configura las variables reales:
   - APP_URL=https://tudominio.com
   - DB_DATABASE, DB_USERNAME, DB_PASSWORD (MySQL local en 127.0.0.1)
   - MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS
   - GROQ_API_KEY y GROQ_MODEL (para el funcionamiento del chatbot)
c) Genera la clave de aplicacion (por SSH o Terminal de cPanel):
   php artisan key:generate
d) Optimiza caches en produccion:
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache

4. BASE DE DATOS MYSQL Y CREDENCIALES DE PRUEBA
--------------------------------------------------------------------------------
- Importa el archivo ibhunter_bd.sql desde phpMyAdmin en tu base de datos MySQL
  (codificacion utf8mb4_unicode_ci).
- Usuario administrador de prueba incluido en la tabla `users`:
  * Email: admin@ibhunter.test
  *Nota: Actualmente el sitio web publico no expone rutas de login o panel
   administrativo en routes/web.php; el esquema incluye las tablas base de Laravel.

5. ARCHIVOS EN STORAGE Y PERMISOS
--------------------------------------------------------------------------------
- Asegura permisos de escritura (775 o 755 segun configuracion de suPHP/LiteSpeed)
  en:
  * ibhunter_core/storage/
  * ibhunter_core/bootstrap/cache/
- ARCHIVO REQUERIDO PARA EL CHATBOT:
  ChatbotController.php lee el archivo:
  ibhunter_core/storage/app/chatbot/brochure.txt
  Asegurate de subir brochure.txt a esa ruta en el servidor, ya que no estaba
  presente en el entorno local al momento de empaquetar.

6. CRON JOBS
--------------------------------------------------------------------------------
- No se requieren Cron Jobs obligatorios actualmente (no hay tareas programadas
  activas ni colas asincronas configuradas; QUEUE_CONNECTION=sync).

7. INVENTARIO DE INTEGRACIONES Y SERVICIOS EXTERNOS
--------------------------------------------------------------------------------
- Groq API (Chatbot): POST https://api.groq.com/openai/v1/chat/completions
  Variables: GROQ_API_KEY, GROQ_MODEL (por defecto openai/gpt-oss-120b).
  Configurado en config/services.php -> services.groq.
- Correo SMTP (Formulario de contacto):
  EnvioController envia correos mediante Mail::to('alvaro2615ta@gmail.com').
  Requiere credenciales SMTP validas en .env (MAIL_*).
- CDNs en vistas Blade:
  Bootstrap 4.3.1, Font Awesome 5.15.4, Bootstrap Icons 1.11.3, jQuery 3.3.1,
  Popper 1.14.7 y Google Fonts.

8. NOTA SOBRE DEPENDENCIAS PHP (VENDOR)
--------------------------------------------------------------------------------
- Si al empaquetar no se pudo ejecutar "composer install --no-dev --optimize-autoloader"
  en tu equipo local por falta de PHP/Composer en la terminal, ejecutalo en el
  servidor (por Terminal de cPanel) o localmente antes de subir para excluir
  paquetes de desarrollo (phpunit, faker, ignition, etc.) y optimizar el autoloader.
================================================================================
