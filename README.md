# Prueba Técnica – Mini sistema de altas de usuarios

Sistema en **CodeIgniter 4** con dashboard para alta de usuarios y reportes. Incluye integración con API de código postal (Sepomex), exportación a Excel y validaciones en servidor.

## Requisitos

- PHP 8.0+ (recomendado 8.1+)
- MySQL 5.7+ / MariaDB
- Composer
- Extensiones PHP: intl, json, mbstring, mysqli

## Instalación

1. Clonar o copiar el proyecto.
2. Instalar dependencias:
   ```bash
   composer install
   ```
3. Configurar entorno:
   ```bash
   cp env .env
   ```
   Editar `.env` y configurar base de datos:
   - `database.default.hostname`
   - `database.default.database`
   - `database.default.username`
   - `database.default.password`
4. Generar clave de cifrado (opcional, para sesiones/encryption):
   ```bash
   php spark key:generate
   ```
5. Ejecutar migraciones:
   ```bash
   php spark migrate
   ```
6. Poblar tipos de usuario:
   ```bash
   php spark db:seed TiposUsuarioSeeder
   ```
7. Servidor de desarrollo:
   ```bash
   php spark serve
   ```
   Abrir en el navegador la URL indicada (por defecto `http://localhost:8080`).

## Estructura del proyecto

- **app/Controllers/** – `Home`, `Usuarios` (CRUD y exportación), `Api` (consulta CP).
- **app/Models/** – `TipoUsuarioModel`, `UsuarioModel`.
- **app/Services/** – `PasswordService` (contraseña 8 caracteres con mayúscula y especial), `SepomexService` (API código postal).
- **app/Views/** – Layout (header/footer), dashboard (`view_main`), vistas de usuarios (formulario, reportes, detalle, editar).
- **app/Database/Migrations/** – Tablas `tipos_usuario` y `usuarios`.
- **app/Database/Seeds/** – `TiposUsuarioSeeder` (Administrativos, Administrativos-Operativos, Operativos).

## Funcionalidad

- **Alta de usuario:** nombre, apellidos, sexo, correo, teléfono, dirección (CP, colonia, delegación/municipio, estado), tipo de usuario. Contraseña generada automáticamente (8 caracteres, al menos una mayúscula y un carácter especial).
- **Código postal:** al salir del campo CP se consulta `https://sepomex.nitrostudio.com.mx/api/20240120/cp/{cp}.json` y se rellenan colonia (select), delegación y estado.
- **Reportes:** listado con ID, nombre, correo, estatus; acciones Ver, Editar y Eliminar (soft: estatus a inactivo).
- **Exportar a Excel:** botón en reportes que descarga un `.xlsx` con el listado (PhpSpreadsheet).
- **Validación:** servidor con reglas de CodeIgniter; correo único en alta y en edición.
- **CSRF:** protección activa en formularios.

## Diagrama de base de datos

```
┌─────────────────────┐       ┌──────────────────────────────────────────────────────────┐
│   tipos_usuario     │       │                      usuarios                             │
├─────────────────────┤       ├──────────────────────────────────────────────────────────┤
│ id (PK, AI)         │◄──────│ tipo_usuario_id (FK)                                      │
│ nombre VARCHAR(64)  │       │ id (PK, AI), nombre, apellidos, sexo (ENUM), correo (UK), │
└─────────────────────┘       │ telefono, codigo_postal, colonia, delegacion_municipio,  │
                              │ estado, password_hash, estatus (activo/inactivo),          │
                              │ fecha_registro, created_at, updated_at                     │
                              └──────────────────────────────────────────────────────────┘
```

Solo dos tablas: `tipos_usuario` (catálogo) y `usuarios` (datos + dirección en columnas; sin tabla `colonias`).

## Licencia

MIT.
