# SISTEMA DE INFORMACIÓN WEB – RESTAURANTE EL DORADO

## 1. Información general del proyecto

**Nombre del proyecto:** Desarrollo de un Sistema de Información para el Restaurante EL DORADO.

**Ubicación:** Espinar – Cusco, Perú.

**Institución:** Instituto de Educación Superior Tecnológico Público – Espinar.

**Carrera profesional:** Arquitectura de Plataformas y Servicios de Tecnologías de Información.

**Docente:** Ing. Juan Carlos Quirita Llasa.

**Desarrolladoras:**
- Delfina Taco Ancca.
- Wendy Lupaca Cárdenas.

## 2. Descripción del proyecto

El Sistema de Información Web del Restaurante EL DORADO es una aplicación desarrollada para mejorar y automatizar los procesos administrativos y operativos del restaurante, ubicado en la provincia de Espinar – Cusco.

El sistema permite centralizar la gestión de usuarios, pedidos, mesas, productos, categorías, insumos, ventas, boletas, comandas de cocina y actividades de limpieza.

Su implementación busca reducir los errores ocasionados por los registros manuales, agilizar la atención al cliente, mejorar el control de inventario y facilitar la administración de las operaciones del restaurante.

## 3. Objetivo del sistema

Desarrollar un sistema de información web que permita optimizar la gestión de pedidos, inventario, ventas y reportes del restaurante EL DORADO, mediante la automatización de sus principales procesos y el control de acceso según los roles de cada trabajador.

## 4. Tecnologías utilizadas

Las principales tecnologías y herramientas utilizadas en el desarrollo del sistema son:

| Tecnología | Descripción |
|---|---|
| PHP 8.2 | Lenguaje de programación del backend. |
| Laravel | Framework utilizado para desarrollar la aplicación web. |
| MySQL | Sistema gestor de base de datos relacional. |
| Blade | Motor de plantillas para las interfaces. |
| HTML5 | Estructura de las páginas web. |
| CSS3 | Diseño y estilos de las interfaces. |
| JavaScript | Funcionalidades e interacciones de la aplicación. |
| Bootstrap | Framework para el diseño adaptable. |
| Composer | Administrador de dependencias de PHP. |
| XAMPP | Entorno de servidor local. |
| Visual Studio Code | Editor de código fuente. |

## 5. Arquitectura del sistema

El proyecto está desarrollado utilizando el patrón de arquitectura MVC (Modelo-Vista-Controlador) proporcionado por Laravel.

Sus principales componentes son:

- **Modelos:** Representan las entidades y permiten interactuar con la base de datos mediante Eloquent ORM.
- **Vistas:** Presentan las interfaces del sistema mediante Blade, HTML, CSS y JavaScript.
- **Controladores:** Reciben las solicitudes, validan los datos y coordinan las operaciones del sistema.
- **Rutas:** Definen las direcciones de acceso a los diferentes módulos.
- **Migraciones:** Definen la estructura de las tablas de la base de datos.
- **Seeders:** Permiten insertar datos iniciales y registros de prueba.

## 6. Módulos del sistema

El sistema cuenta con los siguientes módulos:

### 6.1 Administración

- **Dashboard General:** Presenta información resumida e indicadores de las operaciones del restaurante.
- **Personal y Roles:** Permite administrar los trabajadores, sus cuentas y los roles asignados.
- **Reportes de Ventas:** Permite consultar información de ventas e ingresos del restaurante.

### 6.2 Catálogo e inventario

- **Categorías:** Permite registrar, editar y administrar las categorías de los productos.
- **Productos y Stock:** Permite gestionar los productos, sus precios y existencias.
- **Insumos de Cocina:** Permite administrar y controlar los insumos utilizados en la preparación de los alimentos.

### 6.3 Operación de salón

- **Plano de Mesas:** Permite visualizar la distribución y disponibilidad de las mesas.
- **Tomar Pedido:** Permite registrar los pedidos de los clientes, seleccionando mesas, productos y cantidades.
- **Pedidos Activos:** Permite consultar y realizar el seguimiento de los pedidos registrados.

### 6.4 Área de producción

- **KDS Comandas Cocina:** Permite visualizar las comandas recibidas y actualizar los estados de preparación de los pedidos.

### 6.5 Caja y facturación

- **Cobrar / Registrar Venta:** Permite registrar las ventas, calcular los importes y realizar el cobro correspondiente.
- **Boletas Emitidas:** Permite consultar las boletas generadas y revisar los detalles de las ventas.

### 6.6 Mantenimiento y salón

- **Módulo de Limpieza:** Permite registrar y consultar las novedades y actividades relacionadas con la limpieza del restaurante.

## 7. Roles y permisos de usuario

El sistema implementa cinco roles de usuario, cada uno con permisos específicos para garantizar el correcto funcionamiento y la seguridad de la información.

| Rol | Responsabilidades principales |
|---|---|
| Administrador | Gestiona usuarios, roles, productos, categorías, insumos, inventario y reportes. Tiene acceso a la administración general. |
| Mozo | Gestiona las mesas, registra pedidos y consulta los pedidos activos. |
| Cocinero | Visualiza las comandas y actualiza los estados de preparación de los pedidos. |
| Cajero | Registra ventas, realiza cobros y consulta las boletas emitidas. |
| Limpieza | Gestiona y consulta las actividades y novedades relacionadas con la limpieza del restaurante. |

Cada trabajador debe ingresar con sus propias credenciales. El sistema restringe el acceso a los módulos de acuerdo con el rol asignado.

## 8. Requisitos para la instalación

Para ejecutar el proyecto en un equipo local se necesitan los siguientes componentes:

- Windows 10 o Windows 11.
- PHP 8.2 o superior compatible con el proyecto.
- Composer.
- MySQL.
- XAMPP o un servidor local equivalente.
- Visual Studio Code (recomendado).
- Navegador web actualizado.

## 9. Instalación y configuración del proyecto

### Paso 1. Obtener el proyecto

Descargar o clonar el repositorio del proyecto y abrir la carpeta en Visual Studio Code.

### Paso 2. Instalar las dependencias

Abrir una terminal en la carpeta principal del proyecto y ejecutar:

```bash
composer install
```

### Paso 3. Configurar el archivo de entorno

Crear el archivo `.env` a partir del archivo `.env.example`:

```bash
copy .env.example .env
```

### Paso 4. Generar la clave de aplicación

Ejecutar el siguiente comando:

```bash
php artisan key:generate
```

### Paso 5. Configurar la base de datos

Crear una base de datos MySQL y configurar los siguientes valores en el archivo `.env`, utilizando los datos correspondientes al entorno local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistrst_dorado
DB_USERNAME=root
DB_PASSWORD=
```

**Nota:** El puerto, nombre de la base de datos y credenciales deben coincidir con la configuración de MySQL instalada en el equipo.

### Paso 6. Ejecutar las migraciones

Ejecutar:

```bash
php artisan migrate
```

El proyecto cuenta con seeders configurados para cargar los datos iniciales, ejecutar:

```bash
php artisan db:seed
```

### Paso 7. Iniciar el servidor

Ejecutar:

```bash
php artisan serve
```

### Paso 8. Acceder al sistema

Abrir el navegador y escribir:

```text
http://127.0.0.1:8000
```

El sistema mostrará la pantalla de inicio de sesión para ingresar con las credenciales de un usuario registrado.

**Importante:** Los comandos de migración y seeders deben ejecutarse según la configuración y los datos disponibles en el proyecto.

## 10. Usuarios y credenciales de acceso

El sistema cuenta con cinco perfiles de usuario. Para realizar las pruebas de funcionamiento, se deben utilizar cuentas previamente registradas y asignadas a cada rol.

5 ROLES EN TOTAL 
ROL N° 1 ADMINISTRADOR 
USUARIO 
admin@eldorado.com 
CONTRASEÑA 
admin123 
ROL N°2 MOZO 
USUARIO 
mozo@eldorado.com 
CONTRASEÑA 
123456 
ROL N°3 COCINERO 
USUARIO 
cocinero@eldorado.com 
CONTRASEÑA 
123456 
ROL N° 4 CAJERO 
USUARIO 
cajero@eldorado.com 
CONTRASEÑA 
123456 
ROL N° 5 LIMPIEZA 
USUARIO 
limpieza@eldorado.com 
CONTRASEÑA 
123456 

## 11. Seguridad del sistema

El sistema incorpora mecanismos de seguridad para proteger la información y controlar las operaciones realizadas por los usuarios.

Entre las principales medidas implementadas se encuentran:

- Autenticación mediante usuario y contraseña.
- Almacenamiento de contraseñas mediante Hash.
- Control de acceso mediante roles.
- Protección de rutas mediante middleware.
- Validación de datos en el servidor.
- Protección CSRF en formularios.
- Control de permisos para las operaciones del sistema.
- Protección de las credenciales y variables de entorno mediante el archivo `.env`.

## 12. Base de datos

El sistema utiliza MySQL como gestor de base de datos relacional para almacenar la información correspondiente a:

- Usuarios y roles.
- Mesas.
- Pedidos y detalles de pedidos.
- Productos y categorías.
- Insumos.
- Ventas y detalles de ventas.
- Boletas.
- Novedades de limpieza.

La estructura de la base de datos se administra mediante las migraciones de Laravel y los modelos Eloquent.

## 13. Pruebas y validaciones

Durante el desarrollo se consideran pruebas para verificar el correcto funcionamiento de los principales procesos:

- Inicio y cierre de sesión.
- Acceso según el rol del usuario.
- Registro y consulta de pedidos.
- Visualización de comandas en cocina.
- Actualización de estados de preparación.
- Registro de ventas y generación de boletas.
- Validación de existencias de productos e insumos.
- Consulta de reportes de ventas.
- Gestión de actividades de limpieza.

Para ejecutar las pruebas automatizadas de Laravel se utiliza:

```bash
php artisan test
```

## 14. Limitaciones del sistema

La versión desarrollada presenta las siguientes limitaciones:

- No incluye integración directa con SUNAT para la emisión de comprobantes electrónicos oficiales.
- No incorpora pasarelas de pago en línea.
- No cuenta con integración directa con plataformas externas de delivery.
- El funcionamiento depende de la disponibilidad del servidor y de la conexión de red configurada para el entorno de despliegue.

## 15. Mejoras futuras

Se consideran las siguientes mejoras para futuras versiones:

- Integración con SUNAT para comprobantes electrónicos.
- Incorporación de pasarelas de pago digitales.
- Integración con plataformas de delivery.
- Implementación de reservas de mesas en línea.
- Desarrollo de una aplicación móvil.
- Ampliación de las funcionalidades de reportes y estadísticas.

