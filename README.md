# Papelería · Backend (API REST)

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white) ![PHP 8.2](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat&logo=php&logoColor=white) ![Sanctum](https://img.shields.io/badge/Sanctum-F05340?style=flat&logo=laravel&logoColor=white) ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white) ![API REST](https://img.shields.io/badge/API_REST-0D9488?style=flat&logo=fastapi&logoColor=white)

API REST para el sistema de una **papelería**, desarrollada con **Laravel** y autenticación por tokens con **Laravel Sanctum**. Da servicio al [frontend en React](https://github.com/wiberhase/frontend-papeleria).

## Arquitectura

```mermaid
flowchart LR
  F["Frontend React<br/>frontend-papeleria"] -->|"HTTP · JSON"| R["Rutas /api"]
  R --> C["Controladores"]
  R -.->|"login / logout"| S["Laravel Sanctum<br/>tokens"]
  C --> M["Modelos Eloquent<br/>Category · Product · Cotizacion · User"]
  M --> D[("MySQL")]
```

## Endpoints principales

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/api/login` | Inicio de sesión (devuelve token) |
| GET | `/api/productos` | Lista de productos |
| POST | `/api/productos` | Crear producto |
| PUT | `/api/productos/{id}` | Actualizar producto |
| DELETE | `/api/productos/{id}` | Eliminar producto |
| POST | `/api/productos/{id}/click` | Registrar visitas a un producto |
| POST | `/api/cotizaciones` | Crear una cotización |
| GET | `/api/user` | Usuario autenticado *(Sanctum)* |
| POST | `/api/logout` | Cerrar sesión *(Sanctum)* |

## Modelo de datos

`Category` · `Product` · `Cotizacion` · `User`

## Tecnologías

- PHP 8.2 + Laravel
- Laravel Sanctum (autenticación con tokens)
- MySQL (Eloquent ORM y migraciones)

## Cómo ejecutarlo

```bash
composer install
cp .env.example .env        # configura la base de datos
php artisan key:generate
php artisan migrate
php artisan serve           # API en http://localhost:8000/api
```

## Autor

**José Francisco Torres Blanquel** · Estudiante de Ingeniería en TI (UPVT) · [Portafolio](https://wiberhase.github.io) · [LinkedIn](https://www.linkedin.com/in/josefranciscotorresblanquel/)
