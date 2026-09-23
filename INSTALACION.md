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
├── index.php          ← POS Principal (mesa / para llevar)
├── chilala_db.sql     ← Script ÚNICO de base de datos (instalación y actualización)
├── INICIAR_SISTEMA.bat
├── css\style.css
├── js\chart.min.js    ← Chart.js local (100% offline)
├── includes\
│   ├── config.php
│   └── sidebar.php
├── pages\
│   ├── historial.php
│   └── admin.php
└── api\
    ├── guardar_venta.php
    ├── estado_mesas.php
    ├── liberar_mesa.php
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
5. Copia y pega todo el contenido del archivo `chilala_db.sql`
6. Clic en **Ejecutar** (botón derecho abajo)

¡Listo! La base de datos se crea con todo el menú precargado y las **mesas 1–5** incluidas.

> **¿Ya tenías el sistema instalado antes?** No vuelvas a importar `chilala_db.sql`.
> El script es idempotente (`CREATE TABLE IF NOT EXISTS` + inserciones protegidas con
> `WHERE NOT EXISTS`), así que **puedes ejecutarlo sin miedo**: no borra ni duplica
> datos, solo agrega lo que faltara (tabla `mesas`, columnas nuevas de `ventas`).
> Ya no existe un `database_update.sql` separado: todo vive en `chilala_db.sql`.

### Paso 5 — Abrir el sistema
Ve a: **http://localhost/chilala/**

O haz doble clic en `INICIAR_SISTEMA.bat` para abrirlo automáticamente.

---

## 🖥️ USO DEL SISTEMA

### 🍽️ Nueva Venta (index.php)
1. Elige un modo en el menú lateral: **Venta en Mesa** o **Venta para Llevar**
2. **En mesa:** clic en el círculo de la mesa → se resalta en verde
3. Haz clic en los platos del menú (acordeón, una categoría expandida a la vez)
4. Aparecen en el panel derecho con el precio sumado en tiempo real
5. Si el cliente quiere ceviche de entrada → suma automáticamente +S/.3
6. En modo **para llevar**, el cargo de +S/.1 está marcado por defecto
7. Si algo está mal → clic en ✕ rojo para eliminar ese producto
8. **Mesa:** "Guardar Pedido" deja la mesa en OCUPADO; cuando el cliente paga
   entras a la mesa y clic en **Pagar Pedido** para cobrar y liberarla
9. **Para llevar:** "Guardar Pedido" registra la venta directo en el historial

### 📊 Historial (pages/historial.php)
- Ver todas las ventas pagadas (mesa y para llevar) con fecha y detalle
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
| Error de BD | Verificar que MySQL esté corriendo y que importaste `chilala_db.sql` |
