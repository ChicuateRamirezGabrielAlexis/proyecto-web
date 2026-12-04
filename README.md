# Proyecto Web Multilenguaje en Docker (Debian 13)

Sitio web responsivo desplegado en contenedores Docker con:
- **Apache + PHP 8.2** (puerto `80`)
- **Python 3.12 + Flask** (microservicio de chat en `/api/python/chat` y estado en `/api/python/status`)
- **MySQL 8.0** (puerto `3306`) + **phpMyAdmin** (puerto `8080`)
- **FTP (`vsftpd`)** (puerto `21`, pasivos `30000-30009`)
- **SFTP (`atmoz/sftp`)** (puerto `2222`)

## Accesos y credenciales

| Servicio | Dirección / Puerto | Usuario | Contraseña |
| :--- | :--- | :--- | :--- |
| Sitio Web | `http://192.168.1.90` | — | — |
| phpMyAdmin | `http://192.168.1.90:8080` | `webuser` (o `root`) | `webpass123` (o `rootpassword123`) |
| MySQL | `192.168.1.90:3306` (BD: `proyecto_web`) | `webuser` | `webpass123` |
| FTP | `192.168.1.90:21` | `webuser` | `webpass123` |
| SFTP | `192.168.1.90:2222` | `webuser` | `webpass123` |

## Despliegue en Debian 13 (`root`)

```bash
cd /srv/proyecto-web
git pull origin main
docker compose down
docker compose up -d --build
docker ps
```
