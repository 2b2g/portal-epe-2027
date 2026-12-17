# WordPress local de Pueblo y Educación

Servidor de desarrollo en esta Mac para ver la portada y el tema `pueblo-educacion-2027` con los cambios aplicados.

## Direcciones

- Web: <http://localhost:8080>
- Administración: <http://localhost:8080/wp-admin>
- Usuario local: `admin` / `admin`

> Es un entorno de desarrollo. No lo publiques en internet ni reutilices estas credenciales en producción.

## Rutas

- WordPress: `~/Sites/epe-wordpress`
- Tema: `~/Documents/CODE/PORTAL EPE/pueblo-educacion-2027`
- En WordPress, el tema es un enlace simbólico al proyecto. Los cambios en PHP, CSS o JS se ven al recargar; no hay que copiar archivos.
- WP-CLI: `php ~/Sites/epe-wordpress-tools/wp-cli.phar`
- Registro del servidor: `~/Library/Logs/epe-wordpress.log`
- Errores: `~/Library/Logs/epe-wordpress-error.log`

## Arranque automático

El servidor se inicia al entrar en la sesión de macOS mediante el LaunchAgent:

`~/Library/LaunchAgents/com.epe.wordpress-local.plist`

Comandos útiles:

```bash
# Ver si está activo
launchctl print gui/$(id -u)/com.epe.wordpress-local | head

# Reiniciar
launchctl kickstart -k gui/$(id -u)/com.epe.wordpress-local

# Detener
launchctl bootout gui/$(id -u) ~/Library/LaunchAgents/com.epe.wordpress-local.plist

# Volver a cargar
launchctl bootstrap gui/$(id -u) ~/Library/LaunchAgents/com.epe.wordpress-local.plist

# Comprobar la web
curl -I http://localhost:8080/
```

Para desinstalarlo: detener con `bootout` y borrar el archivo `.plist`.

## Base de datos

Usa MySQL local, base `epe`, con el servicio de Homebrew:

```bash
brew services list | grep mysql
brew services start mysql
```

El servidor no arranca MySQL por sí solo; si MySQL está detenido, WordPress mostrará un error de conexión.

## Notas

- El servidor escucha solo en `127.0.0.1:8080`; no es accesible desde otros dispositivos.
- Si el puerto 8080 está ocupado, revisa con `lsof -nP -iTCP:8080 -sTCP:LISTEN`.
- Para ver cambios de CSS con caché del navegador, usa recarga forzada (`Cmd + Shift + R`).
- Para volver a sincronizar el tema desde el ZIP, no copies archivos encima: el enlace simbólico ya apunta al proyecto.
