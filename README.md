# Telat – Prueba Técnica

Mini sistema de altas de usuarios desarrollado con **CodeIgniter 4**, **Bootstrap 5** y **MySQL** para la prueba técnica del proceso de selección.

---

## Descripción

Dashboard que permite:

- Dar de alta usuarios con datos personales y dirección (con autocompletado por código postal).
- Ver reportes de usuarios con actualización en tiempo casi real (AJAX cada 10 s).
- Ver detalle, editar y desactivar usuarios (eliminación lógica).
- Exportar el reporte a Excel (.xlsx).

Incluye integración con la API [Sepomex (Nitro Studio)](https://sepomex.nitrostudio.com.mx/api/20240120/cp/) para obtener colonia, delegación y estado a partir del código postal.

---

## Requisitos

- **PHP** 8.0+ (recomendado 8.1+)
- **MySQL** 5.7+ o MariaDB
- **Composer**
- Extensiones PHP: `intl`, `json`, `mbstring`, `mysqli`

---

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/Zephyrea-Joshua/Telat-Prueba.git
cd Telat-Prueba
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar entorno

```bash
copy env .env
```

Editar `.env` y configurar la base de datos:

- `database.default.hostname` (ej. `localhost`)
- `database.default.database` (ej. `prueba_tecnica`)
- `database.default.username`
- `database.default.password`

### 4. Crear la base de datos (si no existe)

```bash
php spark db:create prueba_tecnica
```

### 5. Ejecutar migraciones

```bash
php spark migrate
```

### 6. Cargar tipos de usuario

```bash
php spark db:seed TiposUsuarioSeeder
```

### 7. Arrancar el servidor

```bash
php spark serve
```

Abrir en el navegador la URL que indique (por defecto `http://localhost:8080`).

---

## Uso

- **Dashboard:** pantalla inicial con enlaces a *Agregar Usuarios* y *Ver Reportes*.
- **Agregar usuario:** formulario con todos los campos; al escribir un código postal de 5 dígitos y salir del campo se rellenan colonia, delegación y estado. La contraseña se genera automáticamente y se muestra una vez al guardar.
- **Reportes:** tabla de usuarios con ID, nombre, correo y estatus; botones *Ver*, *Editar*, *Eliminar* (desactiva) y *Exportar a Excel*. La tabla se actualiza en segundo plano cada 10 segundos.

---

## Estructura del proyecto

| Ruta | Descripción |
|------|-------------|
| `app/Controllers/` | `Home`, `Usuarios` (CRUD, reportes, exportar), `Api` (código postal) |
| `app/Models/` | `TipoUsuarioModel`, `UsuarioModel` |
| `app/Services/` | `PasswordService`, `SepomexService` |
| `app/Views/` | Layout, dashboard, formulario, reportes, detalle, editar |
| `app/Database/Migrations/` | Tablas `tipos_usuario` y `usuarios` |
| `app/Database/Seeds/` | `TiposUsuarioSeeder` |

---

## Diagrama de base de datos

```
┌─────────────────────┐       ┌──────────────────────────────────────────────────────────┐
│   tipos_usuario     │       │                      usuarios                             │
├─────────────────────┤       ├──────────────────────────────────────────────────────────┤
│ id (PK, AI)         │◄──────│ tipo_usuario_id (FK)                                      │
│ nombre VARCHAR(64)  │       │ id (PK, AI), nombre, apellidos, sexo (ENUM), correo (UK), │
└─────────────────────┘       │ telefono, codigo_postal, colonia, delegacion_municipio,  │
                              │ estado, password_hash, estatus (activo/inactivo),         │
                              │ fecha_registro, created_at, updated_at                     │
                              └──────────────────────────────────────────────────────────┘
```

---

## Tecnologías

- **Backend:** CodeIgniter 4, PHP 8.x
- **Frontend:** HTML5, Bootstrap 5
- **Base de datos:** MySQL
- **Exportación:** PhpOffice PhpSpreadsheet
- **API externa:** [Sepomex (Nitro Studio)](https://sepomex.nitrostudio.com.mx/api/20240120/cp/{CP}.json)

---

## Documentación adicional

- [DOCUMENTACION.md](DOCUMENTACION.md) – Descripción técnica y guía para replicar o extender el sistema.

---

## Licencia

MIT.
