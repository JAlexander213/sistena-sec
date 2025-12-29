APP LARAVEL -- GESTION DE CALIFICACIONES -- 

Esta es una aplicacion hecha en laravel la cual tiene como objetivo optimizar el proceso se entrega de calificaciones
y gestion de alumnos en las secundarias.

Laravel es un framework de php que ayuda a un desarrollo mas rapido y eficiente pero usando una arquitectura MVC
la cual es Modelo | Vista | Controlador, donde modelo se refiere a una entidad ligada a la base de datos, vista es
la forma en la que se renderiza y visualizan los datos y controlador donde se maneja la logica.

Framework es un entorno de trabajo sobre un lenguaje el cual te permite herramientas como clases ya listas
para utilizar en tu proyecto, sirve mucho para extender logica, hacer clases hijas y trabajar con metodos ya hechos.

Un modelo tambien se refiere a una clase pero principalmente en tecnicas avanzadas de desarrollo de software,
se refiere a una clase vacia la cual tiene atributos referentes a una tabla de la base de datos y metodos por los
cuales es mas facil mantener el codigo y reducir las lineas de codigo, es fundamental en esta arquitectura.

Se tienen que crear las migraciones correspondientes para el desarrollo de la aplicacion, es otra forma de crear
las tablas referentes a la bd, y es una forma de crear la tabla mediante sintaxis php, se usa "php artisan make:migration 'nombre'"
para crear la migracion y al final se usa php artisan migrate para ejecutar las migraciones.

Luego de esto se crean los modelos correspondientes a las tablas los cuales se llaman en programaciuon entidades y son referentes a la bd
ademas de esto se le agregan metodos simples para darle funcionalidad a cada entidad.

Un controlador es el que entra en contacto con las rutas para otorgar funcionalidad, pueden devolver vistas y funcionalidades, aunque
solo es el punto intermedio para la base de datos ya que realmente el que hace todo el trabajo es el servicio.

Un controlador es el que instancia una propiedad de la misma clase con un servicio para acceder a sus metodos.

El servicio es el que entra directamente en contacto con los modelos para hacer cambios con el ORM Eloquent de Laravel a la base de datos
en lugar de hacer las tipicas consultas como SELECT * FROM... Y ahorra mucho tiempo usar un ORM.

Se le puede mandar variables como objetos, arrays, funciones a las vistas para renderizarlas, como mandar una lista de resultados
directamente de la bd al servicio y del servicio al controlador y retornar una vista y una variable que contenga ese valor (k, v).

Hacer un foreach directamente en una vista blade para renderizar una fila de resultados de forma facil, rapida y moderna, ya que 
ahorra demasiado tiempo de desarrollo.

## Módulos de la Aplicación

### 1. Autenticación y Usuarios
- **Descripción**: Maneja el login, registro y redirección según roles (admin, profesor, tutor, alumno). Incluye sistema de restablecimiento de contraseña con códigos enviados por email.
- **Rutas principales**:
  - `GET /login` - Muestra formulario de login.
  - `POST /login` - Procesa login y redirige según rol.
  - `POST /logout` - Cierra sesión.
  - `GET /forgot-password` - Formulario para restablecer contraseña.
  - `POST /forgot-password` - Envía código de verificación por email.
  - `GET /verify-code` - Formulario para ingresar código.
  - `POST /verify-code` - Verifica código.
  - `GET /reset-password` - Formulario para nueva contraseña.
  - `POST /reset-password` - Actualiza contraseña.
- **Controladores**: `AuthenticatedSessionController`, `ForgotPasswordController`.
- **Mail**: `ResetPasswordCode` - Envía códigos de restablecimiento usando configuración SMTP.
- **Relaciones**: Usuario tiene uno a uno con Alumno, Profesor o Tutor.

#### Cómo Funcionan los Nombres de Rutas y Vistas
En Laravel, los **nombres de rutas** (`route names`) son identificadores únicos asignados a las rutas usando el método `->name('nombre.ruta')`. Estos nombres permiten generar URLs dinámicas y redirecciones sin hardcodear paths, facilitando cambios en la estructura de URLs sin afectar el código. Por ejemplo, `route('password.forgot')` genera la URL para la ruta nombrada así, independientemente del path real.

Las **vistas** son archivos Blade ubicados en `resources/views/`, que se renderizan usando `view('ruta.a.vista')`. Los nombres de rutas y vistas no necesitan coincidir; el nombre de la ruta es para navegación y URLs, mientras que la vista es el archivo que se muestra al usuario. Esto permite flexibilidad: una misma vista puede ser usada por múltiples rutas, o una ruta puede cambiar su vista sin alterar el nombre.

#### Sistema de Verificación de Correo Electrónico para Restablecimiento de Contraseña
El sistema personalizado de restablecimiento de contraseña usa códigos enviados por email en lugar de enlaces, ideal para desarrollo local donde los enlaces pueden no funcionar. El flujo completo involucra las siguientes rutas y vistas:

1. **Solicitud de Restablecimiento**:
   - **Ruta**: `GET /forgot-password` (nombre: `password.forgot`)
   - **Controlador**: `ForgotPasswordController@showForgotForm`
   - **Vista**: `resources/views/auth/forgot-password.blade.php`
   - **Descripción**: Muestra formulario para ingresar email.

2. **Envío del Código**:
   - **Ruta**: `POST /forgot-password` (nombre: `password.send.code`)
   - **Controlador**: `ForgotPasswordController@sendCode`
   - **Acción**: Valida email, genera código de 6 caracteres, lo guarda en cache por 10 minutos, envía email usando `ResetPasswordCode` Mailable, y redirige a verificación.

3. **Verificación del Código**:
   - **Ruta**: `GET /verify-code` (nombre: `password.verify`)
   - **Controlador**: `ForgotPasswordController@showVerifyForm`
   - **Vista**: `resources/views/auth/verify-code.blade.php`
   - **Descripción**: Formulario para ingresar el código recibido por email.

4. **Procesamiento de Verificación**:
   - **Ruta**: `POST /verify-code` (nombre: `password.verify.code`)
   - **Controlador**: `ForgotPasswordController@verifyCode`
   - **Acción**: Verifica código contra cache, si válido, permite acceso al reset y borra código de cache.

5. **Formulario de Nueva Contraseña**:
   - **Ruta**: `GET /reset-password` (nombre: `password.reset.form`)
   - **Controlador**: `ForgotPasswordController@showResetForm`
   - **Vista**: `resources/views/auth/reset-password.blade.php`
   - **Descripción**: Formulario para ingresar nueva contraseña y confirmación.

6. **Actualización de Contraseña**:
   - **Ruta**: `POST /reset-password` (nombre: `password.store`)
   - **Controlador**: `ForgotPasswordController@resetPassword`
   - **Acción**: Valida nueva contraseña, actualiza usuario, limpia sesión y redirige a login.

**Flujo de Seguridad**: Los códigos se almacenan en cache con expiración de 10 minutos. Para desarrollo local, el código también se muestra en sesión como demo. Los emails usan la configuración SMTP existente en `.env`.

### 2. Panel Admin
- **Descripción**: Gestión completa de usuarios, grupos, calificaciones y reportes.
- **Rutas principales**:
  - `/admin` - Dashboard admin.
  - `/admin/usuarios` - Lista y creación de usuarios.
  - `/admin/grupos` - Gestión de grupos y asignación de profesores.
  - `/admin/calificaciones` - Ver y editar calificaciones.
- **Controladores**: `UserController`, `GrupoController`, `ActivityController`.
- **Relaciones**: Grupos tienen muchos alumnos (N:M via `alumno_grupo`), profesores asignados via `grupo_profesor`.

### 3. Panel Profesor
- **Descripción**: Profesores ven sus materias, alumnos y calificaciones.
- **Rutas principales**:
  - `/profesor/home` - Dashboard profesor.
  - `/profesor/materias` - Lista de materias asignadas.
  - `/profesor/alumnos` - Alumnos por materia.
  - `/profesor/calificaciones/{alumno}/{materia}/{grupo}` - Editar calificaciones.
- **Controladores**: `ProfesorController`, `ProfesorMateriaController`.
- **Relaciones**: Profesores tienen muchas materias (N:M via `materia_profesor`), grupos via `grupo_profesor`.

### 4. Panel Tutor
- **Descripción**: Tutores ven alumnos de su grupo y generan boletas.
- **Rutas principales**:
  - `/tutor/home` - Dashboard tutor.
  - `/tutor/alumnos` - Lista de alumnos del grupo.
  - `/tutor/boleta/{alumno}` - Genera boleta de calificaciones.
- **Controladores**: `TutorController`.
- **Relaciones**: Tutores tienen un grupo (1:1), grupos tienen muchos alumnos.

### 5. Panel Alumno
- **Descripción**: Alumnos ven sus calificaciones (no implementado aún).
- **Rutas principales**: Pendiente.
- **Relaciones**: Alumnos tienen muchas calificaciones (1:N), pertenecen a grupos (N:M).

## Cómo se Imprime la Boleta
- La boleta se genera desde `/tutor/boleta/{alumno}`.
- El controlador `TutorController::boleta` obtiene calificaciones por materia y trimestre.
- Calcula promedios y lista materias reprobadas.
- La vista `boleta.blade.php` renderiza la tabla con asignaturas, trimestres y promedio.
- Incluye CSS para impresión automática al cargar la página.

## Relaciones de Base de Datos
- **Usuario (User)**: Base para todos los roles.
  - 1:1 con Alumno, Profesor, Tutor.
- **Alumno**: Pertenece a Usuario, tiene muchas Calificaciones, pertenece a muchos Grupos (N:M via `alumno_grupo`).
- **Profesor**: Pertenece a Usuario, imparte muchas Materias (N:M via `materia_profesor`), asignado a Grupos (N:M via `grupo_profesor`).
- **Tutor**: Pertenece a Usuario, asignado a un Grupo (1:1).
- **Grupo**: Tiene un Tutor, muchos Alumnos (N:M), muchos Profesores via Materias.
- **Materia**: Pertenece a un Grado, impartida por Profesores (N:M), en Grupos (N:M).
- **Calificacion**: Pertenece a Alumno, Materia, Grupo; tiene trimestre y calificación.
- **Actividad**: Registra acciones de usuarios para auditoría.