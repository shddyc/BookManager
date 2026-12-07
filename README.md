# BookManager

Aplicación de gestión de librería desarrollada en PHP 8 y MySQL, con modelos orientados a objetos, acceso a datos mediante PDO y una interfaz responsive basada en Bootstrap 5.

## Funcionalidades

- Dashboard con indicadores de tiendas y títulos.
- CRUD de tiendas, ajustado a las columnas de la tabla `tiendas`.
- CRUD de títulos, con selección de editoriales desde `publicadores`.
- Validación de campos y números no negativos, consultas preparadas y protección CSRF para formularios.
- Diseño adaptable con navegación entre Inicio, Tiendas y Títulos.

## Requisitos

- PHP 8.0 o posterior con las extensiones PDO, PDO MySQL y mbstring habilitadas.
- MySQL compatible con el esquema `dblibreria`.
- Navegador con acceso al CDN de Bootstrap 5.3 para cargar los estilos e iconos.

## Configuración local

1. Crea una base de datos MySQL llamada `dblibreria` (o define otro nombre en la configuración).
2. Importa [Base Datos Libreria.sql](./Base%20Datos%20Libreria.sql) con phpMyAdmin o el cliente MySQL.
3. Copia `config/database.local.example.php` como `config/database.local.php` y ajusta host, base, usuario y contraseña. Ese archivo está excluido de Git.
4. Alternativamente, define `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` en el entorno. Las variables de entorno tienen prioridad sobre el archivo local.
5. Inicia el servidor integrado desde la carpeta del proyecto:

   ```sh
   php -S localhost:8000
   ```

6. Abre `http://localhost:8000`.

Los valores predeterminados son `127.0.0.1`, `dblibreria`, usuario `root` y contraseña vacía; cámbialos según la instalación local.

## Publicación en InfinityFree

1. Crea una cuenta y sitio en InfinityFree y anota el host MySQL, nombre de la base de datos, usuario y contraseña que proporciona el panel.
2. Crea la base MySQL desde el panel y, desde phpMyAdmin, importa el esquema/datos de `Base Datos Libreria.sql`.
3. En el panel de archivos, sube el contenido del proyecto a `htdocs`. No subas `.git`, credenciales locales ni archivos que contengan contraseñas.
4. Si el hosting no permite configurar variables de entorno PHP, crea en el servidor `config/database.local.php` a partir de `config/database.local.example.php` y coloca ahí los datos remotos. No incluyas ese archivo en el repositorio.
5. Abre la URL asignada al sitio y verifica Inicio, Tiendas y Títulos.

La URL pública y las capturas del panel dependen de la cuenta que cree el propietario; no se incluyen valores inventados. Para el documento PDF solicitado, agrega la URL real, capturas propias del panel y una explicación breve de la separación entre configuración, modelos, vistas e interfaz.

## Estructura principal

```text
assets/css/             Estilos del dashboard
config/database.php     Conexión PDO
models/                 Modelos Tienda y Titulo
views/tiendas/          CRUD de tiendas
views/titulos/          CRUD de títulos
includes/               Inicialización, funciones y layout común
index.php               Inicio del dashboard
```
