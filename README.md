# PHP Design Patterns

Proyecto de ejemplo que muestra implementaciones de varios patrones de diseño en PHP.

**Características principales**
- Implementaciones de patrones creacionales, estructurales y principios SOLID.
- Código organizado en la carpeta `app/patterns` con submódulos por tipo de patrón.

**Estructura relevante**
- `app/patterns/creational/` — Abstract Factory, Builder, Factory, Prototype, Singleton.
- `app/patterns/structural/` — Adapter, Decorator, Facade.
- `app/patterns/solid/` — Ejemplos para DIP, ISP, LSP, OCP, SRP.
- `index.php` — punto de entrada de ejemplo.

**Requisitos**
- PHP 8+ (o la versión que uses localmente)
- Composer

**Autoload**
1. Hacer el autoload:

```bash
composer dump-autoload   
```

2. Abre `index.php` en un servidor local (por ejemplo `php -S localhost:8000`) o usa tu entorno habitual.

**Uso / Desarrollo**
- Explora los ejemplos en `app/patterns/` y ejecuta o incluye las clases desde `index.php`.
- Añade nuevas implementaciones siguiendo la estructura de carpetas.

**Archivos importantes**
- `composer.json` — dependencias y autoload.
- `vendor/` — dependencias instaladas por Composer (ignorado por `.gitignore`).

Si quieres, puedo crear ejemplos ejecutables o añadir instrucciones de pruebas. 