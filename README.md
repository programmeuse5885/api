# 🕯️ Proyecto Laravel — API

Este proyecto forma parte de una práctica académica enfocada en la creación de una API en Laravel para gestionar productos artesanales como velas y jabones.
La API permite realizar operaciones CRUD (crear, consultar, actualizar y eliminar) sobre productos y sus categorías, ideal para integrarse con tiendas, inventarios o aplicaciones frontend.

---

## ⚙️ Requisitos

- PHP >= 8.1
- Laravel 10.x
- Composer  
- MySQL
- Blade (Motor de plantillas)
- Bootstrap

---

## 🏗️ Estructura del proyecto

```text
api-laravel
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── CategoriesController.php   # Controlador para categorías
│   │           ├── MaterialsController.php    # Controlador para materiales
│   │           └── SuppliersController.php     # Controlador para proveedores
│   └── Models/
│       ├── Category.php                      # Modelo para categorías
│       ├── Material.php                       # Modelo para materiales
│       └── Supplier.php                        # Modelo para proveedores
└── routes/
    └── api.php                             # Rutas API del sistema


```
---


## 📝 Licencia

Este proyecto es de código abierto y está disponible bajo la Licencia MIT.

---

## 👤 Autor

Rocío Carolina Chávez Servín

GitHub: @programmeuse5885

---

## 📧 Contacto

Si tienes preguntas o sugerencias, no dudes en abrir un issue en el repositorio.

---

⭐️ Si este proyecto te fue útil, considera darle una estrella en GitHub
