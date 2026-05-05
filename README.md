# Autocarga Automática
En esta práctica se estará realizando la implementación de la Carga Automática (Autoload) bajo el Estándar PSR-4 con Composer.

## Guía de instalación

Para ejecutar este proyecto se siguieron los siguientes pasos:

1. Asegurarse de tener Composer instalado.
2. Definir la estructura de carpetas como la mostrada a continuación: 
```plaintext
├── App
│   └── User.php
│
└── Database
    └── Models
        └── ProductModel.php
```
3. Crear el archivo `composer.json` y escribir el siguiente código
```json
{
    "autoload": {
        "psr-4" : {
            "App\\": "App/",
            "Database\\": "database/"
        }
    }
}
```
4. Ejecutar el comando `composer install` en la raíz del proyecto para instalar las dependencias.
5. Ejecutar  `composer dump-autoload`
6. Agregar en el Index.php `require vendor/autoload.php`

Esto configurará el autoloading de clases según el estándar PSR-4 definido en `composer.json`.

## Estructura de archivos

La estructura de archivos sigue el estándar PSR-4 para el autoloading de clases. A continuación, se muestra la relación entre los namespaces definidos y las carpetas físicas:

```plaintext
├── App/ (App\)
│   └── User.php
│        → App (namespace)
│
└── Database/ (Database\)
    └── Models/
        └── ProductModel.php
             → Database\Models (namespace)
```

- **Namespace `App\`**: Mapea a la carpeta `App/`
  - Contiene clases como `User.php` en `App/User.php`

- **Namespace `Database\`**: Mapea a la carpeta `Database/`
  - Subcarpeta `Models/`: Contiene modelos como `ProductModel.php` en `Database/Models/ProductModel.php`

Esta estructura permite una organización clara y facilita la carga automática de clases sin necesidad de incluir archivos manualmente.

## Pruebas de ejecución

<p align="center">
    <img src="Images/autoload.png">
    <img src="Images/ejecucion_autoload.png">
</p>

## Conclusiones Técnicas

Durante el desarrollo de este laboratorio, se observaron varias ventajas críticas en el uso de Composer y el estándar PSR-4:

 - **Mantenibilidad**: Permite agregar nuevas clases sin modificar archivos de configuración globales, facilitando la evolución del sistema.

- **Escalabilidad**: La estructura basada en PSR-4 permite que el proyecto crezca de manera ordenada sin afectar la organización existente.

- **Estandarización**: El uso de PSR-4 proporciona una convención clara y ampliamente adoptada, facilitando el trabajo colaborativo y la integración con frameworks y herramientas del ecosistema PHP.

- **Desacoplamiento**: Se elimina la necesidad de incluir archivos manualmente, reduciendo dependencias directas entre componentes y mejorando la modularidad.

- **Reducción de errores**: El autoloading automatizado minimiza errores humanos relacionados con rutas y carga de archivos.

## Footer
Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

Nombre: Jessica Zheng 8-1033-370

Correo: jessica.zheng@utp.ac.pa

Curso: Desarrollo de Software VII

Instructor del Laboratorio: Irina Fong

Fecha de ejecución: 06/05/2026
