# Práctica MiniBiblioteca
-Alumno=>Raúl Gorlat Castro
-Curso=>2ºDAW
En esta práctica, se ha desarrollado una minibiblioteca en la que se pueden registrar libros y autores si eres administrador, no obstante si los permisos son de lector, no se podrá registrar ni libros ni autores y si inicias sesion, saldrá por pantalla el error 403

Instalación=>Pasos para poder revisar la práctica

Paso 1=>Clona el repositorio con el comando git clone y después, entra en la carpeta del proyecto e instala las dependencias de php con composer install
Paso 2=>Instalar las dependencias de JavaScript con npm install(es necesario ya que cuando en la práctica se realizaron los comandos composer require laravel/ui y php artisan ui bootstrap –auth y de forma auutomática, implementa javascript haciendo que sea necesario instalar dichas dependencias para la visualización del proyecto)
Paso 3=>Compilar los archivos del frontend: npm run build
Paso 4=>Crear el archivo .env ya que sin este archivo, no se guadaran los datos del usuario adminitrador. Para crearlo, se usará el archivo .env de ejemplo que se creo y se realizará con el comando cp .env.example .envy después se generará la clave de la aplicación:con el comando php artisan key:generate
Paso 5=>Crear una base de datos llamada biblioteca y crear un usuario MySQL con permisos sobre dicha base de datos.

Después configurar en el archivo `.env` los datos de conexión:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=tuusuario_mysql
DB_PASSWORD=tucontraseña_mysql
```

También configurar el idioma:

```env
APP_LOCALE=es
APP_FALLBACK_LOCALE=es
```

## Usuario administrador

El administrador se crea mediante `AdminUserSeeder`.

En el archivo `.env` hay que configurar:

```env
ADMIN_NAME=Administrador
ADMIN_EMAIL=admin@biblioteca.com
ADMIN_PASSWORD=contraseña_de_prueba
```

Después ejecutar las migraciones:

```bash
php artisan migrate
```

Y ejecutar el seeder:

```bash
php artisan db:seed
```

## Credenciales de prueba

### Administrador

```text
Email: admin@biblioteca.com
Contraseña: contraseña_de_prueba
```

El administrador puede acceder a:

```text
/admin
/autor
/libro
```

### Usuario lector de prueba

```text
Email: lector@biblioteca.com
Contraseña: 12345678
```

Este usuario se utiliza para comprobar el funcionamiento del middleware de administración.

Si intenta acceder a:

```text
/admin
/autor
/libro
```

la aplicación devuelve:

```text
403 Acceso denegado
```

## Funcionalidades

La aplicación permite:

- Iniciar y cerrar sesión.
- Acceso exclusivo del administrador a la zona de administración.
- Crear autores.
- Listar autores.
- Crear libros.
- Listar libros.
- Relacionar cada libro con su autor.
- Validar los datos introducidos en los formularios.
- Mostrar mensajes de éxito y error.
- Mostrar el número de autores y libros en el panel de administración.
- Proteger las rutas mediante los middleware `auth` y `admin`.

También se han añadido funciones de edición y eliminación de autores y libros.

## Validaciones

### Autor

Se validan los siguientes campos:

- Nombre obligatorio, máximo 100 caracteres.
- Apellidos obligatorios, máximo 150 caracteres.
- Nacionalidad opcional, máximo 60 caracteres.
- Fecha de nacimiento opcional y anterior a la fecha actual.

El conjunto formado por nombre y apellidos no puede repetirse.

### Libro

Se validan los siguientes campos:

- Autor obligatorio.
- Título obligatorio, máximo 200 caracteres.
- ISBN obligatorio, único y formado por 10 o 13 dígitos sin guiones.
- Año de publicación entre 1000 y el año actual.
- Número de páginas opcional y mínimo 1.
- Sinopsis opcional, máximo 2000 caracteres.

## Middleware

La aplicación utiliza un middleware llamado:

```text
AdminMiddleware
```

Este middleware comprueba que el usuario autenticado tenga:

```text
role = admin
```

En caso contrario devuelve:

```text
403 Acceso denegado
```

El alias `admin` está registrado en:

```text
bootstrap/app.php
```

Las rutas de administración utilizan:

```php
Route::middleware(['auth', 'admin'])->group(function () {
    // Rutas de administración
});
```

## Seguridad

Los siguientes archivos y carpetas no se incluyen en el repositorio:

```text
.env
/vendor
/node_modules
```

Estos elementos están incluidos en `.gitignore`.

No se deben utilizar contraseñas personales o reales en las credenciales de prueba.

## Autor

Práctica desarrollada para el módulo DWES.
