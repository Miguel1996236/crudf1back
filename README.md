# Backend API - Fórmula 1 CRUD

Backend API REST para el sistema de gestión de carros de Fórmula 1.

## 📖 Guía de Instalación

**Para instalar el sistema completo, consulta:** `INSTALACION.md`

## 🗄️ Base de Datos

El script SQL está en: **`database.sql`**

Para crear la base de datos:
1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Ve a la pestaña "Importar"
3. Selecciona el archivo `database.sql`
4. Haz clic en "Continuar"

## Estructura

```
crudf1Back/
├── api/
│   └── index.php          # Endpoint principal de la API
├── config/
│   └── config.php         # Configuración de BD y constantes
├── models/
│   ├── Database.php       # Conexión a la base de datos
│   ├── CarroModel.php     # Modelo de carros
│   ├── MarcaModel.php     # Modelo de marcas
│   └── ColorModel.php     # Modelo de colores
├── uploads/               # Carpeta para imágenes
├── database.sql           # Script SQL para crear la BD
├── .htaccess              # Configuración de Apache y CORS
├── INSTALACION.md         # Guía completa de instalación
└── README.md              # Este archivo
```

## Endpoints

### Carros
- `GET /api/carros` - Listar todos los carros
- `GET /api/carros?id=1` - Obtener un carro por ID
- `POST /api/carros` - Crear/Actualizar/Eliminar (según action)

### Marcas
- `GET /api/marcas` - Listar todas las marcas

### Colores
- `GET /api/colores` - Listar todos los colores

## Configuración

Edita `config/config.php` para ajustar:
- Credenciales de base de datos
- URL del API
- Directorio de uploads

## CORS

El API está configurado para aceptar peticiones desde `http://localhost`.
Para cambiar esto, edita el archivo `.htaccess` y `api/index.php`.

