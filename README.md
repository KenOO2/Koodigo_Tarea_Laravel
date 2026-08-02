# 🇸🇻 Catálogo Turístico de El Salvador — Laravel MVC

Aplicación web desarrollada en **Laravel** que permite explorar destinos turísticos de El Salvador, ver el detalle de cada uno y enviar un formulario de contacto solicitando más información.

Este proyecto fue construido con fines educativos para demostrar la implementación del **patrón arquitectónico MVC (Modelo-Vista-Controlador)**, usando un archivo JSON como fuente de datos en lugar de una base de datos tradicional.

---

## 🐳 Instalación y ejecución (con Docker)

Este proyecto está **dockerizado**, por lo que no necesitas instalar PHP, Composer ni un servidor web en tu máquina — solo necesitas tener [Docker](https://www.docker.com/products/docker-desktop/) instalado y corriendo.

### 1. Clonar el repositorio

```bash
git clone https://github.com/KenOO2/Koodigo_Tarea_Laravel.git
cd Koodigo_Tarea_Laravel
```

### 2. Levantar los contenedores

```bash
docker-compose build
docker-compose up -d
```

Esto construye e inicia dos contenedores:
- **app**: PHP 8.3 + Composer, donde corre la aplicación Laravel.
- **webserver**: Nginx, que sirve la aplicación en el puerto `8080`.

### 3. Configurar el entorno de Laravel

Si es la primera vez que levantas el proyecto y la carpeta `src/.env` no existe:

```bash
docker-compose exec app cp .env.example .env
docker-compose exec app php artisan key:generate
```

### 4. Ajustar permisos (si es necesario)

En algunos sistemas (especialmente Windows con Docker Desktop), es necesario dar permisos de escritura a Laravel:

```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### 5. Acceder a la aplicación

Abre tu navegador en:

```
http://localhost:8080
```

---

## 🧩 Flujo MVC implementado

Este proyecto sigue el ciclo de vida estándar de una petición HTTP en Laravel:

```
Usuario solicita una URL
        ↓
routes/web.php  →  decide qué controlador atiende la petición
        ↓
Controlador  →  solicita los datos al Modelo
        ↓
Modelo (app/Models/Lugar.php)  →  lee y transforma storage/app/data/lugares.json
        ↓
Controlador  →  envía los datos a una Vista
        ↓
Vista (Blade)  →  genera el HTML final
        ↓
Respuesta HTML enviada al navegador
```

### 🗂️ Componentes por capa

**Modelo — `app/Models/Lugar.php`**
Clase encargada de leer el archivo `storage/app/data/lugares.json` y transformarlo en arrays de PHP. Expone dos métodos:
- `Lugar::todos()` — obtiene la lista completa de lugares turísticos.
- `Lugar::buscarPorId($id)` — busca un lugar específico por su identificador.

**Rutas — `routes/web.php`**

| Método | URI | Acción |
|---|---|---|
| GET | `/lugares` | Lista todos los lugares turísticos |
| GET | `/lugares/{id}` | Muestra el detalle de un lugar específico |
| GET | `/contacto` | Muestra el formulario de contacto |
| POST | `/contacto` | Procesa el envío del formulario |

**Controladores**
- `app/Http/Controllers/LugarController.php` — coordina el listado (`index`) y detalle (`show`) de lugares, obteniendo los datos del Modelo y entregándolos a la Vista correspondiente.
- `app/Http/Controllers/ContactoController.php` — muestra el formulario (`create`) y valida/procesa su envío (`store`), usando las reglas de validación de Laravel.

**Vistas — `resources/views/`**
- `layouts/app.blade.php` — plantilla base compartida por toda la aplicación.
- `lugares/index.blade.php` — listado de destinos turísticos.
- `lugares/show.blade.php` — detalle de un destino específico.
- `contacto/create.blade.php` — formulario de contacto, con manejo de errores de validación y mensaje de confirmación.

**Fuente de datos — `storage/app/data/lugares.json`**
Archivo JSON con datos de prueba de 5 destinos turísticos reales de El Salvador, cada uno con título, departamento, categoría, precio de entrada, descripción y horario.

---

## 📸 Capturas de pantalla

### Listado de lugares turísticos
![Listado de lugares](docs/screenshots/01-Listado-lugares.png)

### Detalle de un lugar turístico
![Detalle de lugar](docs/screenshots/02-Detalle-lugar.png)

### Formulario de contacto enviado con éxito
![Confirmación de contacto](docs/screenshots/03-Frmulario-contacto.png)

---

## 🛠️ Tecnologías utilizadas

- **Laravel 13** (PHP 8.3)
- **Docker & Docker Compose**
- **Nginx** como servidor web
- **Blade** como motor de plantillas
- Archivos **JSON** como fuente de datos

---

👤 Autor

Kevin Ortez

Proyecto desarrollado como tarea evaluada para la academia Kodigo, sobre el patrón arquitectónico MVC en Laravel.

🤖 Nota sobre el uso de IA

Para el desarrollo de este proyecto se utilizó Claude AI (Anthropic) como agente de asistencia y guía pedagógica: se empleó para explicar los conceptos de MVC, enrutamiento, controladores y modelos en Laravel, así como para generar y depurar el código paso a paso, incluyendo la configuración del entorno con Docker. Todo el código fue implementado, ejecutado, probado y comprendido por el autor durante el proceso.