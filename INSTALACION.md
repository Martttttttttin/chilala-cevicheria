# 🦐 LA CHILALA CEVICHERÍA — Sistema de Ventas
## Guía de Instalación y Uso

---

## 📦 REQUISITOS

- **XAMPP** v7.4 o superior (incluye Apache + PHP + MySQL)
- Windows 7/10/11
- Descarga XAMPP: https://www.apachefriends.org/es/download.html

---

## ⚙️ INSTALACIÓN (5 pasos)

### Paso 1 — Instalar XAMPP
Descarga e instala XAMPP en `C:\xampp` (ruta recomendada).
Durante la instalación, marca ✅ Apache y ✅ MySQL.

### Paso 2 — Copiar la carpeta del proyecto
Copia la carpeta `chilala` completa a:
```
C:\xampp\htdocs\chilala\
```
La estructura debe quedar así:
```
C:\xampp\htdocs\chilala\
├── index.php          ← POS Principal
├── database.sql       ← Script de base de datos
├── INICIAR_SISTEMA.bat
├── css\style.css
├── includes\config.php
├── pages\
│   ├── historial.php
│   └── admin.php
└── api\
    ├── guardar_venta.php
    └── get_stats.php
```

### Paso 3 — Iniciar XAMPP
Abre el **Panel de Control de XAMPP** y haz clic en **Start** para:
- ✅ Apache
- ✅ MySQL

### Paso 4 — Crear la base de datos
1. Abre tu navegador y ve a: **http://localhost/phpmyadmin**
2. Haz clic en **"Nueva"** (columna izquierda)
3. Nombre: `chilala_db` → clic **Crear**
4. Haz clic en la pestaña **SQL**
5. Copia y pega todo el contenido del archivo `database.sql`
6. Clic en **Ejecutar** (botón derecho abajo)

¡Listo! La base de datos se crea con todos los platos del menú precargados.

### Paso 5 — Abrir el sistema
Ve a: **http://localhost/chilala/**

O haz doble clic en `INICIAR_SISTEMA.bat` para abrirlo automáticamente.

---

## 🖥️ USO DEL SISTEMA

### 🍽️ Nueva Venta (index.php)
1. Haz clic en los platos que eligió el cliente
2. Aparecen en el panel derecho con el precio sumado
3. Si el cliente quiere ceviche de entrada → suma automáticamente +S/.3
4. Si algo está mal → clic en ✕ rojo para eliminar ese producto
5. Checkbox "🛍️ Para Llevar" → suma +S/.1 al total
6. Clic en **✅ Confirmar Venta** → se guarda en historial

### 📊 Historial (pages/historial.php)
- Ver todas las ventas registradas con fecha y detalle
- Gráficos de ganancias: Hoy / Semana / Mes / Año
- Estadísticas en tiempo real (ganancia hoy, semana, mes)

### ⚙️ Administrar (pages/admin.php)
**Platos:** Agregar, editar o eliminar platos del menú
**Categorías:** Agregar, editar o eliminar categorías
- Puedes cambiar el orden de aparición en el menú
- El precio extra es para casos como "Ceviche Entrada +S/.3"

---

## 💾 EXPORTAR COMO EJECUTABLE (opcional)

Para distribuir el sistema sin que el usuario necesite configurar nada:

### Opción 1 — XAMPP Portable
1. Descarga **XAMPP Portable** desde PortableApps.com
2. Incluye la carpeta `chilala` dentro de `htdocs`
3. Crea un `.bat` para iniciar todo automáticamente (ya incluido)
4. Empaqueta todo en un ZIP o instala con **Inno Setup**

### Opción 2 — Laragon
**Laragon** (https://laragon.org) es más ligero que XAMPP.
1. Instala Laragon
2. Copia `chilala` a `C:\laragon\www\chilala\`
3. Laragon abre automáticamente el servidor al iniciar Windows

---

## 🔧 SOLUCIÓN DE PROBLEMAS

| Problema | Solución |
|----------|----------|
| Puerto 80 ocupado | En XAMPP Config → cambiar Apache a puerto 8080 |
| Puerto 3306 ocupado | En XAMPP Config → cambiar MySQL a 3307 y actualizar `config.php` |
| Página en blanco | Verificar que Apache esté corriendo en XAMPP |
| Error de BD | Verificar que MySQL esté corriendo y que importaste `database.sql` |

---

## 📞 SOPORTE
Creado con ❤️ para La Chilala Cevichería.
Sistema desarrollado en PHP + MySQL + XAMPP.
