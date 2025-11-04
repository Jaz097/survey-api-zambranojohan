<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

<p align="center">
  <h1><b>SURVEY API</b></h1>
  <h3>Autor: <b> Ing.Johan Andres Zambrano Briones </b></h3>
</p>


##  Descripción del proyecto

**Survey API** es una aplicación **RESTful** desarrollada con **Laravel 12** que permite gestionar encuestas, preguntas y respuestas mediante un sistema de autenticación segura con **Laravel Sanctum**.  
Está diseñada bajo principios de **arquitectura limpia**, **modularidad** y **buenas prácticas**, priorizando la claridad, el mantenimiento y la reutilización del código (principio **DRY**).

El sistema incluye operaciones para un flujo de encuestas:
- Registro e inicio de sesión de usuarios.  
- Creación y administración de encuestas y preguntas.  
- Registro de respuestas por usuario.  
- Reportes estadísticos con cache mediante **Redis**.  
- Automatización de tareas con **comandos Artisan personalizados**.  
- Registro de eventos en **logs del sistema**.

##  Entorno y tecnologías utilizadas

| Componente | Detalle |
|-------------|----------|
| **Framework** | Laravel 12 |
| **Lenguaje** | PHP 8.3 |
| **Servidor local** | Laragon (Apache + PHP + MySQL) |
| **Base de datos** | MySQL 8.4.3 |
| **Cache** | Redis (phpredis driver) |
| **Autenticación** | Laravel Sanctum |
| **Editor de código** | Visual Studio Code |
| **Cliente de pruebas** | Thunder Client / Postman |
| **Control de versiones** | Git & GitHub |
| **Sistema operativo** | Windows 10 (Entorno de desarrollo) |

##  Instrucciones para instalación y ejecución

Los siguientes pasos a continuación para instalar y ejecutar correctamente el proyecto Survey API – Laravel 12 en tu entorno local.

=> 1 Clonar el repositorio
Clona el proyecto desde GitHub con los siguientes comandos:

    git clone https://github.com/Jaz097/survey-api-zambranojohan.git
    cd survey-api-zambranojohan

=> 2 Instalar dependencias del proyecto
Instala todas las dependencias PHP necesarias utilizando Composer:

    composer install

Si el proyecto utiliza dependencias frontend, puedes instalarlas de forma opcional con:

    npm install && npm run build

Configurar el entorno de ejecución
Copia el archivo base de entorno y renómbralo:
cp .env.example .env

Luego, configura las credenciales de conexión a la base de datos MySQL en el archivo .env:
DB_DATABASE=survey_api
DB_USERNAME=root
DB_PASSWORD=

=> 3 Configura también Redis si está disponible:

    CACHE_DRIVER=redis
    REDIS_CLIENT=phpredis

Genera la clave de aplicación necesaria para Laravel con el siguiente comando:

    php artisan key:generate

=> 4 Ejecutar las migraciones de base de datos
Crea todas las tablas requeridas ejecutando:

    php artisan migrate

Si deseas agregar datos de ejemplo, puedes hacerlo opcionalmente con:

    php artisan db:seed

=> 5 Iniciar el servidor local
Ejecuta el servidor integrado de Laravel mediante el siguiente comando:

    php artisan serve

<img width="634" height="160" alt="image" src="https://github.com/user-attachments/assets/4079456d-f3b2-4a5f-a941-966aabb3fa20" />


Por defecto, la aplicación estará disponible en la dirección:
http://127.0.0.1:8000

=> 6 Verificación de Redis (opcional)
Si utilizas Redis como sistema de cache, asegúrate de que el servicio esté activo en tu entorno local, por ejemplo en Laragon o desde la consola, ejecutando:

    redis-server

Luego puedes comprobar la conexión desde Tinker:

    php artisan tinker

    Cache::put('test_redis', 'Redis funcionando', 10);
    Cache::get('test_redis');

=> 7 Pruebas finales
Para verificar el correcto funcionamiento del proyecto, realiza las siguientes acciones:

*Registra un usuario nuevo usando el endpoint /api/register

*Inicia sesión con /api/login

*Crea una encuesta con /api/surveys

*Añade preguntas usando /api/surveys/{id}/questions

*Envía respuestas con /api/surveys/{id}/answers

*Genera reportes mediante /api/reports/survey/{id}

== Consejo final: Utiliza Thunder Client o Postman para realizar las pruebas de los endpoints REST y validar los tokens generados por Laravel Sanctum.

## Ejemplo de endpoints

A continuación se presentan ejemplos de los principales endpoints de la API Survey API – Laravel 12, junto con sus métodos, rutas y respuestas esperadas.

==Registro de usuario
Método: POST
Ruta: /api/register
Cuerpo de la solicitud (JSON):
    {
    "name": "Johan Zambrano",
    "email": "johan@example.com
    ",
    "password": "12345678",
    "password_confirmation": "12345678"
    }
    Respuesta esperada (201 Created):
    {
    "message": "Usuario Registrado",
    "user": {
    "id": 1,
    "name": "Johan Zambrano",
    "email": "johan@example.com
    "
    },
    "token": "2|sometokenexample..."
    }

==Inicio de sesión
Método: POST
Ruta: /api/login
Cuerpo de la solicitud:
{
"email": "johan@example.com
",
"password": "12345678"
}
Respuesta esperada (200 OK):
{
"message": "Inicio de Sesión",
"user": {
"id": 1,
"name": "Johan Zambrano"
},
"token": "2|exampletoken..."
}

==Crear encuesta
Método: POST
Ruta: /api/surveys
Encabezado: Authorization: Bearer {token}
Cuerpo:
{
"title": "Satisfacción del cliente",
"description": "Encuesta sobre experiencia de atención",
"status": "active"
}
Respuesta esperada (201 Created):
{
"message": "Encuesta creada exitosamente",
"data": {
"id": 1,
"title": "Satisfacción del cliente",
"status": "active",
"created_by": 1
}
}

==Agregar preguntas a una encuesta
Método: POST
Ruta: /api/surveys/1/questions
Encabezado: Authorization: Bearer {token}
Cuerpo:
{
"text": "¿Cómo calificaría la atención recibida?",
"type": "rating"
}
Respuesta esperada:
{
"message": "Pregunta creada correctamente.",
"data": {
"id": 1,
"text": "¿Cómo calificaría la atención recibida?",
"type": "rating"
}
}

==Enviar respuestas
Método: POST
Ruta: /api/surveys/1/answers
Encabezado: Authorization: Bearer {token}
Cuerpo:
{
"answers": [
{
"question_id": 1,
"value": "5"
}
]
}
Respuesta esperada (201 Created):
{
"message": "Respuestas guardadas correctamente.",
"data": [
{
"user_id": 1,
"survey_id": 1,
"question_id": 1,
"value": "5"
}
]
}

==Obtener reporte de una encuesta
Método: GET
Ruta: /api/reports/survey/1
Respuesta esperada:
{
"message": "Reporte de la encuesta generado correctamente.",
"survey": {
"id": 1,
"title": "Satisfacción del cliente",
"description": "Encuesta sobre experiencia de atención"
},
"total_unique_users": 1,
"questions_report": [
{
"question_id": 1,
"question_text": "¿Cómo calificaría la atención recibida?",
"type": "rating",
"total_responses": 1,
"average_rating": 5
}
]
}

## Comando Artisan creado y cómo probarlo

El proyecto incluye un comando personalizado de Artisan que automatiza la desactivación de encuestas inactivas.

Nombre del comando:
    
    php artisan survey:deactivate-inactive

Funcionalidad:
Busca todas las encuestas activas que no hayan recibido nuevas respuestas en más de 30 días y las marca como “inactive”.
Además, registra un mensaje en el archivo de logs ubicado en storage/logs/laravel.log.

Ejemplo de ejecución en consola:
php artisan survey:deactivate-inactive

Salida esperada:
Desactivación de 2 encuestas por inactividad completada.
<img width="700" height="78" alt="image" src="https://github.com/user-attachments/assets/3c024b8a-133b-4f08-8c56-19d49e54ffec" />

Registro en logs:
[2025-11-01 22:04:58] local.INFO: Comando ejecutado: 2 encuestas desactivadas por inactividad.
<img width="1096" height="42" alt="image" src="https://github.com/user-attachments/assets/f8be91fc-95cf-4d8f-9691-0653155adde3" />

Este comando fue implementado en la clase DeactivateInactiveSurveys.php dentro de app/Console/Commands/ y se puede ejecutar manualmente o programar con Laravel Scheduler si se desea automatizar.
