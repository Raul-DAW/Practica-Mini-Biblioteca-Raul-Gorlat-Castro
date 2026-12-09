# Práctica MiniBiblioteca
-Alumno=>Raúl Gorlat Castro
-Curso=>2ºDAW
-URL Práctica=>raws.hopto.org
En esta práctica, se ha desarrollado una minibiblioteca en la que se pueden registrar libros y autores si eres administrador, no obstante si los permisos son de lector, no se podrá registrar ni libros ni autores y si inicias sesion, saldrá por pantalla el error 403

Instalación=>Pasos para poder revisar la práctica

Paso 1=>Clona el repositorio con el comando git clone y después, entra en la carpeta del proyecto e instala las dependencias de php con composer install
Paso 2=>Instalar las dependencias de JavaScript con npm install(es necesario ya que cuando en la práctica se realizaron los comandos composer require laravel/ui y php artisan ui bootstrap –auth y de forma auutomática, implementa javascript haciendo que sea necesario instalar dichas dependencias para la visualización del proyecto)
Paso 3=>Compilar los archivos del frontend: npm run build
Paso 4=>Crear el archivo .env ya que sin este archivo, no se guadaran los datos del usuario adminitrador. Para crearlo, se usará el archivo .env de ejemplo que se creo y se realizará con el comando cp .env.example .envy después se generará la clave de la aplicación:con el comando php artisan key:generate
Paso 5=>Crear una base de datos llamada biblioteca(Para crearla primero entras en mysql con sudo mysql o mysql -u root -p dependiendo de como lo esté configurado) y después dentro de la base de datos, ejecuta CREATE DATABASE IF NOT EXISTS biblioteca; y después crea un usuario para la aplicación con el comando:

CREATE USER IF NOT EXISTS 'bibliotecaUser'@'localhost'
IDENTIFIED BY 'Biblioteca.Psswrd_02';

y después será necesario darle permisos sobre la base de datos con el comando:

GRANT ALL PRIVILEGES ON biblioteca.*
TO 'bibliotecaUser'@'localhost';

y por último, aplicar los cambios con el comando FLUSH PRIVILEGES; Y SALIR DE MySQL con EXIT;

Paso 6=>Configurar en el archivo `.env` los datos de conexión con la base de datos y el idioma:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=bibliotecaUser
DB_PASSWORD=Biblioteca.Psswrd_02

APP_LOCALE=es
APP_FALLBACK_LOCALE=es


Paso 7=>Crear el usuario administrador. El administrador se crea mediante `AdminUserSeeder`y en  el archivo `.env` hay que configurar:
ADMIN_NAME=Administrador
ADMIN_EMAIL=admin@biblioteca.com
ADMIN_PASSWORD=contraseña_de_prueba
Después será necesario ejecutar las migraciones para crea las tablas de la aplicación a partir de las migraciones definidas en el proyecto "php artisan migrate" y  ejecutar el seeder para crear el usuario administrador con los datos configurados en el archivo .env.
php artisan db:seed

Paso 8=>Inicia sesión en el sitio web e ingresa el usuario y contraseña creados para pder acceder a /admin, /libro y /autor
Email: admin@biblioteca.com
Contraseña: contraseña_de_prueba
-Si se intenta acceder con una cuenta que no es un administrador, saldrá por pantalla el error 403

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
También se han añadido funciones de edición y eliminación de autores y libros(Dado en clase).

## Validaciones en la creación de libros y autores
En autor,  validan los siguientes campos:

- Nombre obligatorio, máximo 100 caracteres.
- Apellidos obligatorios, máximo 150 caracteres.
- Nacionalidad opcional, máximo 60 caracteres.
- Fecha de nacimiento opcional y anterior a la fecha actual.

El conjunto formado por nombre y apellidos no puede repetirse.

En libro, se validan los siguientes campos:

- Autor obligatorio.
- Título obligatorio, máximo 200 caracteres.
- ISBN obligatorio, único y formado por 10 o 13 dígitos sin guiones.
- Año de publicación entre 1000 y el año actual.
- Número de páginas opcional y mínimo 1.
- Sinopsis opcional, máximo 2000 caracteres.

Middleware=>La aplicación utiliza un middleware llamado AdminMiddleware para compruebar que el usuario autenticado tenga como role "admin" y sino, devuelve el error 403 .El alias `admin` está registrado en bootstrap/app.php y las rutas de administración utilizan:
Route::middleware(['auth', 'admin'])->group(function () {
    // Rutas de administración
});

Seguridad=>Archivos y carpetas como .env o /vendor no se incluyen en el repositorio para usar una buena praxis (además tienen datos confidenciales que no son recomendables subir a un repositorio). Dichos elementos están incluidos en .gitignore. para que no se suban.
