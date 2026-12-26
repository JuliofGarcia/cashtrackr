# CashTrackr

Aplicación web SaaS desarrollada con **Laravel 13**, **MySQL 8.0** y **Vite**, ejecutada en un entorno de desarrollo contenedorizado con **Docker** y **Docker Compose**.

---

## Arquitectura del proyecto

El repositorio separa la infraestructura de Docker en la raíz y el código fuente de Laravel dentro de `src/`:

```text
cashtrackr/
├── Dockerfile        # Imagen PHP 8.3 CLI + extensiones, Composer y Node.js/npm
├── compose.yml       # Orquestación de servicios (app y db) y volúmenes
├── .gitignore        # Exclusiones globales del repositorio
├── README.md         # Documentación del proyecto
└── src/              # Código fuente de la aplicación Laravel
```

### Servicios en `compose.yml`

| Servicio | Contenedor | Imagen / Build | Puertos (Host → Contenedor) | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `app` | `saas_app` | `Dockerfile` (PHP 8.3 + Node.js) | `8002:8000`, `5174:5173` | Aplicación Laravel y servidor de desarrollo Vite |
| `db` | `saas_db` | `mysql:8.0` | `3310:3306` | Base de datos MySQL (`laravel_saas`) con volumen persistente |

---

## Requisitos previos

* [Docker](https://docs.docker.com/get-docker/)
* [Docker Compose](https://docs.docker.com/compose/)

---

## Instalación y puesta en marcha

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/JuliofGarcia/cashtrackr.git](https://github.com/JuliofGarcia/cashtrackr.git)
   cd cashtrackr
   ```

2. **Construir y levantar los contenedores:**
   ```bash
   docker compose up -d --build
   ```

3. **Instalar dependencias de PHP y Node.js:**
   ```bash
   docker compose exec app composer install
   docker compose exec app npm install
   ```

4. **Configurar variables de entorno:**
   ```bash
   cp src/.env.example src/.env
   ```
   Edita `src/.env` y configura la conexión interna a MySQL (usando la misma contraseña definida en `compose.yml`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=db
   DB_PORT=3306
   DB_DATABASE=laravel_saas
   DB_USERNAME=root
   DB_PASSWORD=tu_password
   ```

5. **Generar la clave de aplicación y ejecutar migraciones:**
   ```bash
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate
   ```

6. **Iniciar Vite (en una terminal aparte mientras desarrollas):**
   ```bash
   docker compose exec app npm run dev
   ```
   > Vite está configurado en `src/vite.config.js` para escuchar en el puerto interno `5173` y exponer los assets/HMR hacia `http://localhost:5174`.

---

## Accesos locales

* **Aplicación web:** `http://localhost:8002`
* **Servidor Vite:** `http://localhost:5174`
* **MySQL (cliente visual desde el host):** `127.0.0.1` · Puerto `3310` · Base de datos `laravel_saas`

---

## Comandos útiles

```bash
# Ver estado de los contenedores
docker compose ps

# Entrar a la terminal del contenedor app (para correr php artisan, composer o npm sin prefijo)
docker compose exec app bash

# Limpiar cachés de Laravel
docker compose exec app php artisan optimize:clear

# Corregir permisos de archivos generados desde Docker en Linux
sudo chown -R "$USER:$USER" src/

# Detener los contenedores conservando los datos de MySQL
docker compose down
```

---

## Estado actual del desarrollo

* [x] Entorno Docker configurado (PHP 8.3, Composer, Node.js y MySQL 8.0)
* [x] Instalación de Laravel en `src/`
* [x] Conexión a MySQL y migraciones iniciales ejecutadas
* [x] Configuración de Vite con HMR en el puerto `5174`
* [ ] Desarrollo de módulos y funcionalidades principales de CashTrackr