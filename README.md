# 📐 Baldor

Aplicación web para aprender álgebra al estilo del _Álgebra de Baldor_: temas, ejercicios y seguimiento del progreso del estudiante. Construida con **Laravel + React (Inertia)**. Proyecto personal **en desarrollo**.

![Estado](https://img.shields.io/badge/Estado-En%20desarrollo-yellow?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-19-4169E1?style=flat-square&logo=postgresql&logoColor=white)
![Tests](https://img.shields.io/badge/Tests-Pest-F28D1A?style=flat-square)

---

## 🚧 Estado del proyecto

Baldor está en construcción. Ya cuenta con autenticación, configuración de usuario, modelo de datos para temas, ejercicios e intentos, un inicio conectado a la base de datos y el ciclo completo de estudio: el estudiante entra a un tema, resuelve ejercicios de opción múltiple, avanza entre ejercicios y temas, y su progreso queda guardado.

También cuenta con pruebas automatizadas para los controladores de temas y ejercicios, la navegación, la validación de respuestas, el registro de intentos y el seguimiento del progreso, además de integración continua en GitHub Actions que ejecuta todas las comprobaciones contra una base PostgreSQL real.

El contenido de álgebra todavía está en desarrollo y los datos actuales son de demostración.

> Nota sobre el contenido: este repositorio no incluye material del libro. Los temas y ejercicios que se agreguen serán propios, inspirados en el estilo de enseñanza de Baldor.

**Hecho**

- [x] Portada con descripción de la app.
- [x] Registro, inicio y cierre de sesión.
- [x] Recuperación de contraseña (rutas y pantallas listas).
- [x] Configuración de cuenta: perfil, seguridad y apariencia (modo claro/oscuro).
- [x] Interfaz completamente en español.
- [x] Modelo de datos: temas, ejercicios y progreso por usuario.
- [x] Conectar el inicio a la base de datos.
- [x] Inicio del estudiante con tres bloques: continuar donde lo dejó, progreso general y temas.
- [x] Navegación desde el inicio hacia la última actividad del estudiante.
- [x] Mensaje de felicitación en el inicio cuando se completan todos los ejercicios.
- [x] Vista de un tema con su descripción, barra de progreso y lista de ejercicios.
- [x] Vista de un ejercicio de opción múltiple.
- [x] Resolver ejercicios: validación de la respuesta, registro del intento y mensaje de resultado.
- [x] Limpiar el mensaje de resultado al seleccionar otra opción.
- [x] Evitar envíos duplicados mientras se procesa una respuesta.
- [x] Mensajes de error claros si falla el envío de una respuesta (validación, servidor o conexión).
- [x] Marca "Ya resuelto" en los ejercicios que el estudiante ya acertó.
- [x] Navegación entre ejercicios: botones "Ejercicio anterior" y "Siguiente ejercicio".
- [x] Navegación entre temas: "Siguiente tema" al terminar un tema y regreso al inicio al terminar el último.
- [x] Pruebas automatizadas para temas, ejercicios, navegación, progreso y guardado de intentos.
- [x] Análisis estático y comprobaciones de calidad integrados en un solo comando.
- [x] Configuración de PostgreSQL como base de datos del proyecto.
- [x] Integración continua con GitHub Actions y PostgreSQL.
- [x] Protección para que las pruebas nunca se ejecuten sobre la base de datos de desarrollo.

**Pendiente**

- [ ] Contenido real de álgebra (temas y ejercicios propios).
- [ ] Envío real de correos para recuperar la contraseña.
- [ ] Logo e imágenes definitivas.
- [ ] Página "Acerca de".

---

## ¿Qué hace esta app?

Los usuarios pueden registrarse, iniciar sesión y entrar a su **inicio**, que muestra:

1. **Continuar donde lo dejaste:** acceso directo al último ejercicio en el que hubo actividad (o una invitación a empezar por el primer tema si es un usuario nuevo). Cuando el estudiante completa todos los ejercicios, este bloque se convierte en un mensaje de felicitación.
2. **Progreso general:** barra de porcentaje, ejercicios resueltos y temas completados.
3. **Temas:** tarjetas con el estado de cada tema (sin empezar, en curso o completado) y su avance.

Desde el inicio pueden abrir un tema y ver:

- Su descripción y su barra de progreso.
- La lista de ejercicios, cada uno marcado como **resuelto** o **pendiente**.

Al abrir un ejercicio eligen una de las opciones y pulsan **Revisar respuesta**: la app guarda el intento y muestra si fue correcto o no. Se pueden hacer varios intentos, y un ejercicio cuenta como resuelto cuando se acierta al menos una vez.

Al seleccionar otra opción, el mensaje del resultado anterior se limpia para evitar mostrar información desactualizada. Mientras se envía una respuesta, el botón se deshabilita para evitar envíos duplicados. Si el envío falla, se muestra un mensaje según el tipo de problema: respuesta no válida, error del servidor o falta de conexión.

### Navegación

- **Ejercicio anterior:** está disponible en todos los ejercicios menos en el primero de cada tema.
- **Siguiente ejercicio:** aparece al acertar o cuando el ejercicio ya estaba resuelto, así que quien repasa no tiene que responder de nuevo para avanzar.
- **Siguiente tema:** en el último ejercicio de un tema, el botón lleva al siguiente tema.
- **Volver al panel principal:** en el último ejercicio del último tema, el botón lleva al inicio.
- **Ya resuelto:** los ejercicios que el estudiante ya acertó llevan esta marca. Se pueden volver a practicar y la respuesta correcta no se muestra.

Desde la configuración pueden editar su perfil, cambiar la contraseña y elegir la apariencia de la interfaz.

Es un proyecto personal de práctica: el objetivo es construir una plataforma de estudio completa con Laravel y React, paso a paso.

---

## Stack técnico

| Capa                 | Tecnología                                                    |
| -------------------- | ------------------------------------------------------------- |
| Backend              | PHP 8.3+ · Laravel 13                                         |
| Autenticación        | Laravel Fortify (registro, login, recuperación de contraseña) |
| Frontend             | React 19 · TypeScript · Inertia.js 3                          |
| Estilos              | Tailwind CSS 4 · componentes Radix UI · iconos Lucide         |
| Rutas tipadas        | Laravel Wayfinder                                             |
| Base de datos        | PostgreSQL                                                    |
| Herramientas         | Vite · Laravel Pint · PHPStan                                 |
| Pruebas              | Pest                                                          |
| Integración continua | GitHub Actions                                                |

---

## Decisiones técnicas destacadas

**Aplicación sin API separada.** Inertia conecta Laravel con React: las rutas y la autenticación viven en Laravel y las pantallas son componentes de React, sin construir una API REST aparte.

**Ejercicios de opción múltiple.** Cada ejercicio guarda sus opciones (en una columna JSON) y su respuesta correcta. La respuesta correcta nunca se envía al navegador: solo se compara en el servidor al recibir el intento, y se valida que la opción enviada sea una de las opciones del ejercicio.

**Navegación por posición.** El ejercicio anterior, el siguiente y el siguiente tema se calculan en el servidor según el campo `position` y nunca según el `id`, y un ejercicio nunca enlaza con otro de un tema distinto. Al navegador solo se envía lo necesario para armar los enlaces.

**Progreso calculado en el servidor.** Un ejercicio cuenta como resuelto cuando el propio usuario tiene al menos un intento correcto. Los intentos de otros usuarios y los intentos incorrectos no cuentan.

**Rutas tipadas.** Laravel Wayfinder genera funciones de TypeScript a partir de las rutas de Laravel, por lo que los enlaces entre páginas (por ejemplo, del inicio a un tema o ejercicio) no dependen de textos escritos a mano.

**Interfaz en español.** El idioma de la app es `es`. Los textos se escriben con una función `t()` y sus traducciones viven en `lang/es.json`.

**Sistema de diseño propio.** Los colores (primario, acción `cta`, éxito, etc.) se definen como variables en `resources/css/app.css` con valores para modo claro y oscuro, y todos los componentes los reutilizan.

**Calidad automatizada.** El flujo de trabajo usa una rama por funcionalidad (`feature/...`). El comando `composer test` ejecuta las comprobaciones de formato de PHP (Pint), el análisis estático (PHPStan), las comprobaciones del frontend y las pruebas automatizadas (Pest). En GitHub Actions, cada push a `main` y cada pull request ejecutan además la compilación del frontend.

**Base de datos PostgreSQL.** La aplicación utiliza PostgreSQL como motor de base de datos. Laravel se conecta mediante el controlador `pgsql`, utilizando un usuario propio para la aplicación en lugar del superusuario de PostgreSQL. Las sesiones, la caché y las colas también usan la base de datos.

**Pruebas seguras.** Las pruebas usan una base de datos propia (`baldor_test`) y se detienen si detectan que no están en el entorno `testing` o que la base no termina en `_test`, para no borrar nunca los datos de desarrollo.

---

## Pruebas automatizadas

El proyecto cuenta con pruebas automatizadas desarrolladas con **Pest**.

Antes de ejecutar las pruebas, asegúrate de haber creado la base de datos `baldor_test` y configurado el archivo `.env.testing`.

La configuración de PHPUnit establece `baldor_test` como base de datos de pruebas. Además, `tests/TestCase.php` comprueba que las pruebas se ejecuten en el entorno `testing` y que el nombre de la base de datos termine en `_test`. Si estas condiciones no se cumplen, las pruebas se detienen por seguridad.

Cubren:

- Inicio de sesión (casos correctos e incorrectos).
- Registro de usuarios.
- Recuperación y restablecimiento de contraseña.
- Actualización del perfil.
- Cambio de contraseña.
- Acceso protegido al dashboard.
- Cálculo del progreso individual por usuario.
- Identificación de ejercicios resueltos, temas completados y última actividad.
- Aviso de "todo completado" en el inicio.
- Acceso protegido a las vistas de temas y ejercicios.
- Visualización de ejercicios y sus opciones de respuesta.
- Validación de respuestas enviadas.
- Registro de intentos correctos e incorrectos.
- Protección de la respuesta correcta para que no se envíe al navegador.
- Verificación de que un ejercicio pertenezca al tema correspondiente.
- Ejercicio anterior y siguiente: orden por posición, sin cruzar de tema y con `null` en los extremos.
- Siguiente tema: orden por posición y `null` en el último tema.
- Marca de ejercicio resuelto: solo cuenta un intento correcto del propio usuario.

Para ejecutar las verificaciones de calidad y las pruebas:

```bash
composer test
```

Este comando ejecuta:

1. Limpieza de la configuración de Laravel.
2. Comprobación del formato PHP con Laravel Pint.
3. Análisis estático con PHPStan.
4. Comprobaciones del frontend.
5. Pruebas automatizadas con Pest.

### Integración continua

El flujo de trabajo de GitHub Actions (`.github/workflows`) se ejecuta en cada push a `main` y en cada pull request. Levanta un servicio de PostgreSQL con la base `baldor_test`, prepara la aplicación con `composer setup` y ejecuta `composer ci:check`, que además de las comprobaciones y las pruebas compila el frontend.

---

## Estructura del proyecto

```text
baldor/
├── app/
│   ├── Actions/            # Acciones de autenticación y usuarios
│   ├── Concerns/           # Reglas de validación reutilizables
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── TopicController.php      # Vista de un tema
│   │   │   ├── ExerciseController.php   # Vista de un ejercicio, navegación y guardado de intentos
│   │   │   └── Settings/                # Perfil y seguridad
│   │   ├── Middleware/     # Apariencia y datos compartidos con Inertia
│   │   └── Requests/       # Validación de formularios de configuración
│   ├── Models/             # User, Topic, Exercise, Attempt
│   └── Providers/
├── database/               # Migraciones, factories y seeders
├── lang/                   # Traducciones (es.json y archivos de Laravel)
├── resources/
│   ├── css/app.css         # Colores y estilos globales
│   └── js/
│       ├── components/     # Componentes reutilizables
│       ├── layouts/        # Layouts de app, autenticación y configuración
│       ├── lib/            # Utilidades (traducción)
│       ├── pages/          # welcome, dashboard, topics/, exercises/, auth/, settings/
│       └── types/          # Tipos de TypeScript
├── routes/                 # web.php y settings.php
├── tests/                  # Pruebas con Pest
└── .github/workflows/      # Integración continua
```

### Rutas principales

| Ruta                                            | Método | Qué hace                                                          |
| ----------------------------------------------- | ------ | ----------------------------------------------------------------- |
| `/dashboard`                                    | GET    | Inicio del estudiante                                             |
| `/temas/{tema}`                                 | GET    | Tema con su lista de ejercicios                                   |
| `/temas/{tema}/ejercicios/{ejercicio}`          | GET    | Ejercicio de opción múltiple con su navegación anterior/siguiente |
| `/temas/{tema}/ejercicios/{ejercicio}/intentos` | POST   | Guarda el intento y devuelve el resultado                         |

Todas requieren iniciar sesión y verificar el correo.

---

## Instalación local

**Requisitos:**

- PHP 8.3 o superior.
- Composer.
- Node.js (la integración continua usa la versión 22) y npm.
- PostgreSQL.
- Extensiones PHP: `pdo_pgsql`, `pgsql` e `intl`.

### Preparar PostgreSQL

Antes de ejecutar las migraciones, crea un usuario y una base de datos para Baldor.

Puedes hacerlo desde `psql` o desde pgAdmin. En `psql`, conectado como administrador de PostgreSQL, ejecuta:

```sql
CREATE USER baldor WITH PASSWORD 'CONTRASEÑA';

CREATE DATABASE baldor OWNER baldor;
CREATE DATABASE baldor_test OWNER baldor;
```

Sustituye `CONTRASEÑA` por una contraseña propia.

### Configurar la aplicación

```bash
# 1. Clonar el repositorio
git clone https://github.com/Khrisstopher/baldor.git
cd baldor

# 2. Preparar el archivo de entorno
copy .env.example .env      # Windows
cp .env.example .env        # macOS / Linux
```

Configura las variables de conexión a PostgreSQL en el archivo `.env`:

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=baldor
DB_USERNAME=baldor
DB_PASSWORD=TU_CONTRASEÑA
```

Sustituye `TU_CONTRASEÑA` por la contraseña que estableciste al crear el usuario de PostgreSQL.

### Configurar el entorno de pruebas

Baldor utiliza una base de datos independiente para ejecutar las pruebas automatizadas. Esto evita que las pruebas modifiquen los datos de desarrollo.

Crea un archivo llamado `.env.testing` en la raíz del proyecto, junto a `.env`, con la siguiente configuración:

```ini
APP_ENV=testing

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=baldor_test
DB_USERNAME=baldor
DB_PASSWORD=TU_CONTRASEÑA
```

Continúa con la instalación:

```bash
# 3. Instalar dependencias, generar la clave, migrar y compilar el frontend
composer setup

# 4. Cargar los datos de demostración
php artisan db:seed

# 5. Ejecutar en modo desarrollo
composer dev
```

`composer setup` ya ejecuta las migraciones, por eso las variables de conexión deben estar configuradas antes de lanzarlo. Los datos de demostración se cargan **una sola vez**; para reiniciar la base de datos desde cero usa `php artisan migrate:fresh --seed`.

### Usuario de demostración

Después de cargar los datos de demostración, puedes ingresar con:

- **Correo:** `test@example.com`
- **Contraseña:** `password`

Los datos de demostración incluyen seis temas con cinco ejercicios de relleno cada uno, y tres ejercicios del primer tema ya resueltos para el usuario de demostración, de modo que se vea el progreso en el inicio, los temas y los ejercicios. Los enunciados y las opciones serán reemplazados cuando se escriba el contenido real.

Abre la dirección que indique la terminal (normalmente `http://localhost:8000`) e inicia sesión con el usuario de demostración o crea tu propia cuenta desde la portada.

### Variables de entorno

| Variable        | Descripción                                                                                              |
| --------------- | -------------------------------------------------------------------------------------------------------- |
| `APP_NAME`      | Nombre de la app (`Baldor`)                                                                              |
| `APP_LOCALE`    | Idioma de la interfaz (`es`)                                                                             |
| `DB_CONNECTION` | Motor de base de datos (`pgsql`)                                                                         |
| `DB_HOST`       | Dirección del servidor PostgreSQL (normalmente `127.0.0.1`)                                              |
| `DB_PORT`       | Puerto de PostgreSQL (normalmente `5432`)                                                                |
| `DB_DATABASE`   | Nombre de la base de datos (`baldor`)                                                                    |
| `DB_USERNAME`   | Usuario de PostgreSQL para la aplicación (`baldor`)                                                      |
| `DB_PASSWORD`   | Contraseña del usuario de PostgreSQL                                                                     |
| `MAIL_MAILER`   | Con `log`, los correos (como el de recuperar contraseña) se guardan en `storage/logs` en vez de enviarse |

---

## Autor

**Cristofer Castro Arias**

[WhatsApp](https://wa.me/573005352422)

[YouTube](https://www.youtube.com/@KhrisstopherTube)

[Email](mailto:moralesk2026@outlook.com)

---
