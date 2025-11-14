# Asignación 1: Fundamentos de Laravel - Rutas, Controladores y Vistas<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>



## 📋 Información del Proyecto<p align="center">

<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>

**Estudiante:** Raul Arias  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>

**Curso:** Desarrollo Web con Laravel  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>

**Fecha:** Noviembre 2025  <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>

**Repositorio:** [https://github.com/Raul123ia/P1](https://github.com/Raul123ia/P1)</p>



---## About Laravel



## 🎯 Objetivo de la AsignaciónLaravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:



Esta primera asignación tiene como objetivo familiarizarse con el patrón fundamental de Laravel para manejar solicitudes web, aprendiendo a:- [Simple, fast routing engine](https://laravel.com/docs/routing).

- [Powerful dependency injection container](https://laravel.com/docs/container).

- Definir rutas en el archivo `routes/web.php`- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.

- Crear controladores para manejar la lógica de negocio- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).

- Conectar rutas con métodos de controladores- Database agnostic [schema migrations](https://laravel.com/docs/migrations).

- Pasar datos desde controladores a vistas- [Robust background job processing](https://laravel.com/docs/queues).

- Crear vistas Blade para presentar información al usuario- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).



Esta secuencia representa la base operativa de la mayoría de las aplicaciones Laravel.Laravel is accessible, powerful, and provides tools required for large, robust applications.



---## Learning Laravel



## 📝 Descripción del ProyectoLaravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.



Este proyecto implementa dos rutas funcionales en Laravel:You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.



### 1. Ruta Estática de Bienvenida (`/bienvenida`)If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

Una página que muestra un mensaje de bienvenida estático utilizando:

- **Ruta:** `/bienvenida`## Laravel Sponsors

- **Controlador:** `PaginaController@bienvenida`

- **Vista:** `resources/views/bienvenida.blade.php`We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).



### 2. Ruta Dinámica de Saludo (`/saludo/{nombre}`)### Premium Partners

Una página que acepta un parámetro variable en la URL y muestra un saludo personalizado:

- **Ruta:** `/saludo/{nombre}`- **[Vehikl](https://vehikl.com)**

- **Controlador:** `PaginaController@saludo`- **[Tighten Co.](https://tighten.co)**

- **Vista:** `resources/views/saludo.blade.php`- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**

- **Ejemplo:** Al visitar `/saludo/Raul`, la página muestra "Hola, Raul"- **[64 Robots](https://64robots.com)**

- **[Curotec](https://www.curotec.com/services/technologies/laravel)**

---- **[DevSquad](https://devsquad.com/hire-laravel-developers)**

- **[Redberry](https://redberry.international/laravel-development)**

## 🏗️ Estructura del Proyecto- **[Active Logic](https://activelogic.com)**



```## Contributing

p1/

├── app/Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

│   └── Http/

│       └── Controllers/## Code of Conduct

│           └── PaginaController.php      # Controlador principal

├── resources/In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

│   └── views/

│       ├── bienvenida.blade.php         # Vista estática## Security Vulnerabilities

│       └── saludo.blade.php             # Vista dinámica

├── routes/If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

│   └── web.php                          # Definición de rutas

├── screenshots/                         # Capturas de pantalla## License

└── README.md                            # Este archivo

```The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


---

## 🔧 Implementación Técnica

### 1. Controlador (PaginaController.php)

El controlador `PaginaController` fue creado con el comando Artisan:

```bash
php artisan make:controller PaginaController
```

**Contenido del controlador:**

```php
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaginaController extends Controller
{
    /**
     * Muestra la vista de bienvenida estática
     */
    public function bienvenida()
    {
        return view('bienvenida');
    }

    /**
     * Muestra un saludo personalizado con el nombre proporcionado
     *
     * @param string $nombre
     * @return \Illuminate\View\View
     */
    public function saludo($nombre)
    {
        return view('saludo', ['nombre' => $nombre]);
    }
}
```

**Explicación:**
- El método `bienvenida()` simplemente retorna la vista `bienvenida.blade.php`
- El método `saludo($nombre)` captura el parámetro de la URL y lo pasa a la vista como un array asociativo

---

### 2. Rutas (routes/web.php)

Las rutas fueron definidas en el archivo `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;

Route::get('/', function () {
    return view('welcome');
});

// Ruta estática de bienvenida
Route::get('/bienvenida', [PaginaController::class, 'bienvenida']);

// Ruta dinámica de saludo con parámetro
Route::get('/saludo/{nombre}', [PaginaController::class, 'saludo']);
```

**Explicación:**
- `Route::get()` define una ruta que responde a peticiones HTTP GET
- El primer parámetro es la URI (`/bienvenida` o `/saludo/{nombre}`)
- El segundo parámetro es un array que especifica el controlador y el método a ejecutar
- `{nombre}` es un parámetro de ruta que captura cualquier valor de la URL

---

### 3. Vistas Blade

#### Vista de Bienvenida (bienvenida.blade.php)

Esta vista muestra un mensaje estático con un diseño moderno que incluye:
- Gradiente de fondo morado
- Tarjeta centrada con animación de entrada
- Logo de Laravel estilizado
- Mensaje de bienvenida
- Información técnica sobre la ruta, controlador y vista utilizada

#### Vista de Saludo (saludo.blade.php)

Esta vista muestra un saludo personalizado con:
- Gradiente de fondo rosa
- Emoji animado (👋)
- Nombre del usuario extraído de la URL
- Uso de la sintaxis Blade `{{ $nombre }}` para mostrar el parámetro
- Información técnica sobre el parámetro recibido

**Código Blade relevante:**
```blade
<p class="greeting">Hola,</p>
<h1 class="name">{{ $nombre }}</h1>
```

---

## 🚀 Instalación y Ejecución

### Requisitos Previos
- PHP >= 8.1
- Composer
- Laravel 11.x

### Pasos para Ejecutar el Proyecto

1. **Clonar el repositorio:**
```bash
git clone https://github.com/Raul123ia/P1.git
cd P1
```

2. **Instalar dependencias:**
```bash
composer install
```

3. **Configurar el archivo .env:**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Iniciar el servidor de desarrollo:**
```bash
php artisan serve
```

5. **Acceder a las rutas:**
- Bienvenida: http://127.0.0.1:8000/bienvenida
- Saludo: http://127.0.0.1:8000/saludo/{nombre}

---

## 📸 Capturas de Pantalla

### Ruta de Bienvenida

![Página de Bienvenida](screenshots/captura1-bienvenida.png)

*Captura de la página `/bienvenida` mostrando el mensaje estático de bienvenida.*

---

### Ruta de Saludo Dinámica

![Saludo Personalizado](screenshots/captura2-saludo-raul.png)

*Captura de la página `/saludo/{nombre}` mostrando el saludo personalizado dinámico.*

---

## 🔍 Análisis y Reflexión

### ¿Cómo funciona el flujo de una solicitud en Laravel?

1. **Usuario accede a una URL** (ej: `/saludo/Raul`)
2. **El enrutador** (`routes/web.php`) captura la solicitud y la dirige al controlador correspondiente
3. **El controlador** (`PaginaController@saludo`) procesa la lógica y prepara los datos
4. **La vista** (`saludo.blade.php`) recibe los datos y genera el HTML
5. **Laravel devuelve** la respuesta HTTP al navegador del usuario

### Ventajas del patrón MVC en Laravel

- **Separación de responsabilidades:** La lógica de negocio (controlador) está separada de la presentación (vista)
- **Reutilización de código:** Los métodos del controlador pueden ser utilizados por múltiples rutas
- **Mantenibilidad:** Es fácil localizar y modificar componentes específicos
- **Escalabilidad:** La estructura permite agregar nuevas funcionalidades sin afectar el código existente

### Conceptos Aprendidos

1. **Rutas:** Definir endpoints y conectarlos con controladores
2. **Controladores:** Organizar la lógica de la aplicación en métodos reutilizables
3. **Vistas Blade:** Crear plantillas HTML dinámicas con sintaxis simplificada
4. **Parámetros de Ruta:** Capturar valores variables de la URL
5. **Paso de datos:** Enviar información desde el controlador a la vista

---

## 🛠️ Tecnologías Utilizadas

- **Laravel 11.x** - Framework PHP
- **Blade** - Motor de plantillas
- **PHP 8.1+** - Lenguaje de programación
- **Composer** - Gestor de dependencias
- **Artisan** - Interfaz de línea de comandos de Laravel

---

## 📚 Recursos Adicionales

- [Documentación oficial de Laravel](https://laravel.com/docs)
- [Laracasts - Video Tutoriales](https://laracasts.com)
- [Laravel Routing](https://laravel.com/docs/routing)
- [Laravel Controllers](https://laravel.com/docs/controllers)
- [Blade Templates](https://laravel.com/docs/blade)

---

## 👨‍💻 Autor

**Raul Arias**  
Estudiante de Desarrollo Web  
GitHub: [@Raul123ia](https://github.com/Raul123ia)

---

## 📄 Licencia

Este proyecto es parte de una asignación académica.

---

## 📝 Notas Finales

Este proyecto demuestra la comprensión de los fundamentos de Laravel, incluyendo el enrutamiento, los controladores y las vistas Blade. La implementación exitosa de rutas estáticas y dinámicas establece una base sólida para proyectos más complejos en el futuro.

**Fecha de entrega:** Noviembre 2025  
**Estado:** ✅ Completado
