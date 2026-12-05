# IronForge Fitness — Sitio Web Multilenguaje en Docker (Debian 13)

> *"Forja tu mejor versión, día tras día."*

Plataforma web responsiva para el gimnasio y centro de acondicionamiento **IronForge Fitness**, desplegada con contenedores Docker en Debian 13 (Trixie).

## Requerimientos cubiertos
- **Identidad visual:** Logotipo SVG propio de IronForge Fitness y eslogan corporativo.
- **Secciones y menú:** Acerca de, Planes y servicios (membresías mensuales y anuales, entrenamiento personalizado, clases grupales de funcional, spinning y box, y planes nutricionales), Horarios y entrenadores, Organigrama (`Director General -> Gerente de Operaciones -> Head Coach / Entrenadores -> Recepción y Atención a Socios`), Misión/Visión/Valores, Área de chat en vivo y Contacto / Inscripción a clase de prueba.
- **Soporte multilenguaje:**
  - **PHP 8.2 (Apache):** Portal web principal, catálogo de servicios, tabla de horarios y formulario de inscripción/contacto (`/api/contacto.php`).
  - **Python 3.12 (Flask + Gunicorn):** Microservicio del área de chat (`/api/python/chat`) y endpoint de estado (`/api/python/status`) enrutados detrás de Apache mediante proxy inverso.
- **Base de datos MySQL 8.0 + phpMyAdmin:** Persistencia en volumen Docker para `productos`, `horarios`, `chat_mensajes` y `contacto_mensajes` con codificación `utf8mb4`.
- **FTP y SFTP:** Acceso directo al directorio público del sitio (`php-app/public`) con UID sincronizado (`1001`) para evitar conflictos de permisos.

## Arquitectura Docker (ideal para tu reporte)

### 1. Redes separadas
El proyecto segmenta el tráfico en dos redes bridge independientes definidas en `docker-compose.yml`:
- **`frontend_net`:** Comunica `apache-php`, `python-api`, `ftp` y `sftp`.
- **`backend_db_net`:** Red exclusiva para datos que conecta únicamente a `apache-php`, `python-api`, `mysql` y `phpmyadmin`.

De esta forma, los contenedores de transferencia de archivos (`ftp` y `sftp`) están completamente aislados de `mysql` y no pueden acceder a la red interna de base de datos.

### 2. Protección de credenciales con `.env`
- Las contraseñas, usuarios y puertos se centralizan en `.env` (excluido de Git mediante `.gitignore`).
- El repositorio solo incluye la plantilla segura `.env.example`.

## Accesos y credenciales por defecto (`.env.example`)

| Servicio | Dirección / Puerto | Usuario | Contraseña |
| :--- | :--- | :--- | :--- |
| Sitio Web (IronForge Fitness) | `http://192.168.1.90` | — | — |
| phpMyAdmin | `http://192.168.1.90:8080` | `ironforge_user` (o `root`) | `IronForgePass2026` (o `IronForgeRoot2026`) |
| MySQL | `192.168.1.90:3306` (BD: `ironforge_db`) | `ironforge_user` | `IronForgePass2026` |
| FTP | `192.168.1.90:21` (pasivos `30000-30009`) | `ironforge_ftp` | `IronForgeFtp2026` |
| SFTP | `192.168.1.90:2222` | `ironforge_sftp` | `IronForgeSftp2026` |

## Despliegue en Debian 13 (`root`)

```bash
cd /srv/proyecto-web
git pull origin main
cp -n .env.example .env
docker compose down -v
docker compose up -d --build
docker ps
docker network ls
```
