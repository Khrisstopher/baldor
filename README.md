# 📐 Baldor

Aplicación web para practicar álgebra por temas, con ejercicios de opción múltiple, explicaciones paso a paso y seguimiento del progreso del estudiante. Construida con **Laravel + React (Inertia)**. Proyecto personal de aprendizaje.

![Estado](https://img.shields.io/badge/Estado-En%20producci%C3%B3n-brightgreen?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-19-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-Pest-F28D1A?style=flat-square)

> Nota sobre el contenido: este repositorio no incluye material del libro _Álgebra_ de Baldor. Los temas y ejercicios son propios, inspirados en su estilo de enseñanza.

---

## 🌐 Demo

**🔗 [Visitar Baldor](https://baldor-1vor.onrender.com/)**

La aplicación está desplegada en **Render** y utiliza **PostgreSQL alojado en Neon** como base de datos.

> Nota: el servicio utiliza el plan gratuito de Render, por lo que puede tardar unos segundos en responder después de un periodo de inactividad.

---

## 🖼️ Capturas de pantalla

|         Inicio del estudiante          |                       Resolver un ejercicio                       |
| :------------------------------------: | :---------------------------------------------------------------: |
| ![Inicio](docs/capturas/01-inicio.gif) | ![Resolver un ejercicio](docs/capturas/02-resolver-ejercicio.gif) |

|      Navegación entre ejercicios y temas       |            Menú lateral con temas             |
| :--------------------------------------------: | :-------------------------------------------: |
| ![Navegación](docs/capturas/03-navegacion.gif) | ![Menú lateral](docs/capturas/04-sidebar.gif) |

|          Vista de un tema          |               Modo claro y oscuro               |
| :--------------------------------: | :---------------------------------------------: |
| ![Tema](docs/capturas/05-tema.gif) | ![Apariencia](docs/capturas/06-modo-oscuro.gif) |

---

## ✨ Qué hace

- Registro, inicio de sesión, recuperación de contraseña por correo y configuración de cuenta (perfil, seguridad y apariencia clara/oscura).
- **Inicio** con tres bloques: continuar donde lo dejaste, progreso general y temas.
- **Temas** con descripción, barra de progreso y lista de ejercicios resueltos y pendientes.
- **Ejercicios de opción múltiple** con fórmulas matemáticas (KaTeX), varios intentos, mensaje de resultado y explicación paso a paso.
- **Navegación** entre ejercicios (anterior y siguiente) y entre temas, con marca "Ya resuelto".
- **Menú lateral** con todos los temas y ejercicios para saltar directamente a cualquiera.
- Interfaz completamente en español.

Un ejercicio cuenta como resuelto cuando el estudiante acierta al menos una vez.

---

## 🧠 Retos resueltos

| Reto                                                   | Solución                                                                                                                                          |
| ------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| Que la respuesta correcta no llegue al navegador       | Se compara solo en el servidor, que además valida que la opción enviada sea una de las opciones del ejercicio.                                    |
| Mostrar fórmulas de álgebra con claridad               | KaTeX: enunciados, opciones y explicaciones se escriben en LaTeX entre signos de dólar, por ejemplo `$x^2 + 3x$`.                                 |
| Navegar entre ejercicios y temas sin errores           | Anterior, siguiente y siguiente tema se calculan por `position`, nunca por `id`, y no cruzan de un tema a otro.                                   |
| Progreso correcto para cada estudiante                 | Un ejercicio se marca como resuelto solo con un intento correcto del propio usuario.                                                              |
| Enviar respuestas sin duplicados ni mensajes obsoletos | Botón deshabilitado mientras se envía, resultado limpiado al cambiar de opción y mensajes claros ante errores de validación, servidor o conexión. |
| Que las pruebas no borren los datos de desarrollo      | Base propia (`baldor_test`) y una protección que detiene las pruebas si el entorno o la base no son los esperados.                                |
| Pasar de SQLite a PostgreSQL                           | Usuario propio para la app, pruebas contra PostgreSQL real e integración continua en GitHub Actions.                                              |
| Recuperación de contraseña con correos reales          | Envío por SMTP con Brevo.                                                                                                                         |
| Enlaces entre páginas sin textos escritos a mano       | Laravel Wayfinder genera funciones de TypeScript a partir de las rutas.                                                                           |
| Una sola aplicación sin construir una API aparte       | Inertia conecta Laravel con React: rutas y autenticación en Laravel, pantallas en React.                                                          |

---

## 🧱 Stack técnico

| Capa                 | Tecnología                                            |
| -------------------- | ----------------------------------------------------- |
| Backend              | PHP 8.3+ · Laravel 13 · Laravel Fortify               |
| Frontend             | React 19 · TypeScript · Inertia.js 3                  |
| Estilos              | Tailwind CSS 4 · componentes Radix UI · iconos Lucide |
| Matemáticas          | KaTeX                                                 |
| Rutas tipadas        | Laravel Wayfinder                                     |
| Base de datos        | PostgreSQL (Neon)                                     |
| Correo               | Brevo (SMTP)                                          |
| Calidad              | Pest · Laravel Pint · PHPStan                         |
| Integración continua | GitHub Actions                                        |
| Contenedores         | Docker                                                |
| Despliegue           | Render                                                |

---

## ☁️ Despliegue

La aplicación está desplegada utilizando:

- **Render:** alojamiento de la aplicación mediante Docker.
- **Neon:** base de datos PostgreSQL administrada.
- **GitHub:** repositorio y código fuente del proyecto.

El despliegue se realiza desde la rama `main`. Render construye la imagen Docker utilizando el `Dockerfile` del repositorio.

Las credenciales y variables de entorno de producción se configuran directamente en Render y no se almacenan en el repositorio.

---

## 📁 Estructura

```text
baldor/
├── app/
│   ├── Http/Controllers/   # Inicio, temas, ejercicios y configuración
│   └── Models/             # User, Topic, Exercise, Attempt
├── database/               # Migraciones, factories y seeders (contenido)
├── resources/js/
│   ├── components/         # Componentes reutilizables (incluye las fórmulas)
│   ├── layouts/            # Estructuras de página
│   └── pages/              # Inicio, temas, ejercicios, autenticación y ajustes
├── routes/                 # Rutas web y de configuración
├── tests/                  # Pruebas con Pest
├── docs/capturas/          # Capturas del README
└── .github/workflows/      # Integración continua
```

---

## 🚀 Instalación local

**Requisitos:** PHP 8.3+, Composer, Node.js (la CI usa la 22) y npm, PostgreSQL, y las extensiones PHP `pdo_pgsql`, `pgsql` e `intl`.

### 1. Preparar PostgreSQL

En `psql` (o pgAdmin), como administrador:

```sql
CREATE USER baldor WITH PASSWORD 'CONTRASEÑA';

CREATE DATABASE baldor OWNER baldor;
CREATE DATABASE baldor_test OWNER baldor;
```

### 2. Configurar la aplicación

```bash
git clone https://github.com/Khrisstopher/baldor.git
cd baldor

copy .env.example .env      # Windows
cp .env.example .env        # macOS / Linux
```

En `.env`, configura la base de datos:

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=baldor
DB_USERNAME=baldor
DB_PASSWORD=TU_CONTRASEÑA
```

### 3. Entorno de pruebas

Crea un archivo `.env.testing` junto a `.env`:

```ini
APP_ENV=testing

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=baldor_test
DB_USERNAME=baldor
DB_PASSWORD=TU_CONTRASEÑA
```

### 4. Instalar y ejecutar

```bash
composer setup          # dependencias, clave, migraciones y frontend
php artisan db:seed     # datos de demostración (una sola vez)
composer dev            # modo desarrollo
```

Abre `http://localhost:8000` e ingresa con el usuario de demostración (`test@example.com` / `password`) o crea tu propia cuenta.

---

## ✅ Pruebas y calidad

```bash
composer test
```

Ejecuta, en orden: limpieza de la configuración, formato con Pint, análisis estático con PHPStan, comprobaciones del frontend y pruebas con Pest. Las pruebas cubren autenticación, configuración de cuenta, progreso, navegación, validación de respuestas y la protección de la respuesta correcta.

La integración continua (GitHub Actions) se ejecuta en cada push a `main` y en cada pull request: levanta PostgreSQL, prepara la app con `composer setup` y corre `composer ci:check`, que además compila el frontend.

---

## ✍️ Agregar contenido

Los temas y ejercicios viven en `database/seeders/`. Cada ejercicio tiene enunciado, cuatro opciones, la respuesta correcta y una explicación. Las fórmulas se escriben con LaTeX entre `$...$`, y la respuesta debe ser **idéntica** a una de las opciones. Para cargar los cambios usa `php artisan migrate:fresh --seed`.

---

## Autor

**Cristofer Castro Arias**

[WhatsApp](https://wa.me/573005352422)

[YouTube](https://www.youtube.com/@KhrisstopherTube)

[Email](mailto:moralesk2026@outlook.com)
