# Guía de Instalación - Fórmula 1 CRUD

Esta guía te ayudará a instalar el sistema completo (Frontend + Backend) en tu servidor local.

## 📋 Requisitos Previos

Antes de comenzar, asegúrate de tener instalado:

- **XAMPP** (o WAMP/LAMP/MAMP) con:
  - PHP 7.4 o superior
  - MySQL/MariaDB
  - Apache
  - Extensión cURL habilitada
  - mod_rewrite habilitado

## 📦 Paso 1: Descargar los Archivos

1. Descarga o clona el proyecto completo
2. Debes tener dos carpetas:
   - `crudf1` (Frontend)
   - `crudf1Back` (Backend)

## 📁 Paso 2: Copiar Archivos

### Frontend
Copia la carpeta `crudf1` a:
```
C:\xampp\htdocs\crudf1\
```

### Backend
Copia la carpeta `crudf1Back` a:
```
C:\xampp\htdocs\crudf1Back\
```

## 🗄️ Paso 3: Crear la Base de Datos

### Opción A: Usando phpMyAdmin (Recomendado)

1. Abre tu navegador y ve a: `http://localhost/phpmyadmin`
2. Haz clic en la pestaña **"Importar"**
3. Haz clic en **"Seleccionar archivo"**
4. Busca y selecciona el archivo: `crudf1Back/database.sql`
5. Haz clic en **"Continuar"** o **"Ejecutar"**
6. ¡Listo! La base de datos se creará automáticamente con datos de ejemplo

### Opción B: Usando la línea de comandos MySQL

1. Abre la terminal/consola
2. Navega a la carpeta del backend:
   ```bash
   cd C:\xampp\htdocs\crudf1Back
   ```
3. Ejecuta el script SQL:
   ```bash
   mysql -u root -p < database.sql
   ```
   (Si no tienes contraseña, usa: `mysql -u root < database.sql`)

### Opción C: Copiar y pegar en phpMyAdmin

1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Haz clic en **"SQL"** en el menú superior
3. Abre el archivo `database.sql` con un editor de texto
4. Copia todo el contenido
5. Pégalo en el área de texto de phpMyAdmin
6. Haz clic en **"Continuar"**

## ⚙️ Paso 4: Configurar el Backend

1. Abre el archivo: `crudf1Back/config/config.php`
2. Verifica o ajusta las siguientes configuraciones:

```php
define('DB_HOST', 'localhost');    // Host de MySQL
define('DB_USER', 'root');          // Usuario de MySQL
define('DB_PASS', '');              // Contraseña de MySQL (vacía por defecto en XAMPP)
define('DB_NAME', 'formula1_db');   // Nombre de la base de datos
```

**Si tu MySQL tiene contraseña**, cambia `DB_PASS`:
```php
define('DB_PASS', 'tu_contraseña');
```

3. Verifica que las URLs estén correctas:
```php
define('API_URL', 'http://localhost/crudf1Back/');
define('UPLOAD_URL', 'http://localhost/crudf1Back/uploads/');
```

## 🔧 Paso 5: Configurar el Frontend

1. Abre el archivo: `crudf1/assets/js/mantenimiento.js`
2. Verifica que la URL del API esté correcta (línea 1):
```javascript
const API_BASE_URL = 'http://localhost/crudf1Back/api/';
```

3. Si tu backend está en otro puerto o dominio, cámbialo:
```javascript
const API_BASE_URL = 'http://localhost:8080/crudf1Back/api/';
```

4. También verifica en:
   - `crudf1/index.php` - Variable `$apiUrl`
   - `crudf1/mantenimiento.php` - Variable `$apiBase`

## 📁 Paso 6: Permisos de Carpetas

Asegúrate de que la carpeta `uploads` tenga permisos de escritura:

### En Windows (XAMPP):
- La carpeta `crudf1Back/uploads/` debe tener permisos de escritura
- Normalmente XAMPP ya los tiene configurados

### En Linux/Mac:
```bash
chmod 755 C:\xampp\htdocs\crudf1Back\uploads
```

## 🚀 Paso 7: Iniciar los Servicios

1. Abre el **Panel de Control de XAMPP**
2. Inicia **Apache**
3. Inicia **MySQL**

## ✅ Paso 8: Probar la Instalación

### Probar el Backend:
1. Abre tu navegador
2. Ve a: `http://localhost/crudf1Back/api/carros`
3. Deberías ver un JSON con los carros de ejemplo

### Probar el Frontend:
1. Ve a: `http://localhost/crudf1/`
2. Deberías ver la página principal con cards de carros
3. Ve a: `http://localhost/crudf1/mantenimiento.php`
4. Deberías ver la tabla de mantenimiento con DataTable

## 🐛 Solución de Problemas

### Error: "Error de conexión a la base de datos"
- Verifica que MySQL esté corriendo
- Revisa las credenciales en `config/config.php`
- Asegúrate de que la base de datos `formula1_db` exista

### Error: "404 Not Found" en el API
- Verifica que mod_rewrite esté habilitado en Apache
- Revisa el archivo `.htaccess` en `crudf1Back/`

### Error: "CORS" o "No se puede acceder al API"
- Verifica que la URL del API en el frontend sea correcta
- Revisa los headers CORS en `crudf1Back/api/index.php`

### Las imágenes no se muestran
- Verifica que la carpeta `uploads` exista en `crudf1Back/`
- Revisa los permisos de la carpeta
- Verifica la URL en `config/config.php` (UPLOAD_URL)

## 📝 Estructura Final

Después de la instalación, deberías tener:

```
C:\xampp\htdocs\
├── crudf1\              (Frontend)
│   ├── assets\
│   ├── index.php
│   └── mantenimiento.php
│
└── crudf1Back\          (Backend)
    ├── api\
    ├── config\
    ├── models\
    ├── uploads\
    └── database.sql
```

## 🎉 ¡Listo!

Si todo funciona correctamente, ya puedes usar el sistema. Los datos de ejemplo incluyen:
- 10 marcas de F1
- 10 colores
- 5 carros de ejemplo

¡Disfruta tu aplicación de Fórmula 1! 🏎️

