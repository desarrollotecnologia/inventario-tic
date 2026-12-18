# Módulo Actas (Entrega y Salida)

Documentación del flujo de trabajo, cambios incluidos y requisitos para desplegar o actualizar el módulo tras un `git pull`.

## Qué incluye este módulo

Nuevo módulo **Actas** en la portada y en la navegación (móvil y lateral), con dos submódulos:

| Submódulo | Ruta hub | Uso |
|-----------|----------|-----|
| Acta de Entrega | `/actas/entrega` | Entrega de equipos a persona/área |
| Acta de Salida | `/actas/salida` | Salida de equipos a terceros (diagnóstico/reparación, etc.) |

Ambos generan un **formato imprimible con dos copias** en la misma hoja (vista de navegador → Imprimir / PDF).

En cada listado hay **Búsqueda rápida** (destino y serial) y las acciones **Ver | Imprimir | Editar**. **Ver** abre una previsualización del formato tal como se imprime o se guarda en PDF.

### Commits de referencia

- `b0c7cfd` — *Agregar módulo Actas de entrega y salida con formato imprimible.*
- `337ef88` — *Agregar filtros por destino y serial en actas de entrega y salida.*
- `bfb1f76` — *Agregar pie de página con derechos de autor en el layout principal.*
- Esta actualización agrega **Volver al inicio**, la acción **Ver** y la documentación del flujo.

---

## Requisitos

### Software

| Requisito | Versión / notas |
|-----------|-----------------|
| PHP | `^8.3` (proyecto en 8.4) |
| Composer | dependencias Laravel 13 |
| Node.js + npm | para Vite / Tailwind |
| Base de datos | la misma del proyecto (PostgreSQL en producción; SQLite en pruebas) |

No se agregaron paquetes Composer/npm nuevos para Actas. La impresión usa la vista HTML del navegador (`window.print()`), no DomPDF/Chromium.

Las actualizaciones de filtros, **Ver** y **Volver al inicio** no crean tablas ni columnas nuevas. Si el módulo Actas ya está migrado, no hace falta una migración extra.

### Migraciones nuevas (obligatorias al instalar Actas por primera vez)

Tras el pull hay que ejecutar migraciones. Crean:

- Tabla `actas_entrega`
- Tabla `actas_salida`

Campos principales (ambas tablas):

- `ciudad`, `fecha`
- `representante`, `destino`, `proposito`
- `entregado_por_nombre`, `entregado_por_cargo`
- `recibido_por_nombre`, `recibido_por_documento`
- `equipos` (JSON: cantidad, descripción, marca, modelo, serial, observaciones)

### Assets frontend (obligatorio si no usas `npm run dev`)

El autocompletado de inventario y la previsualización **Ver** viven en `resources/js/app.js`. Hay que regenerar assets:

```bash
npm install
npm run build
```

O en desarrollo:

```bash
npm run dev
```

---

## Pasos después de `git pull`

```bash
git pull
composer install
npm install
npm run build
php artisan migrate
php artisan optimize:clear
```

Luego reinicia o recarga el servidor (`php artisan serve` / Laragon / Cloud).

`composer install` y `php artisan migrate` solo son necesarios si el entorno aún no tiene las dependencias o las tablas de Actas. **`npm run build` sí es obligatorio** en este pull, porque cambió `resources/js/app.js` (previsualización **Ver**).

Verificación rápida:

1. Abrir `/` → debe verse la tarjeta **Actas**.
2. En Actas, Relación Inventario, Traslados y Baja de Equipos → **← Volver al inicio**.
3. En Acta de Entrega o Acta de Salida → buscar por destino y por serial.
4. En la lista → **Ver** debe abrir la previsualización del formato con dos copias.
5. **Imprimir** debe abrir el formato completo con **Imprimir / PDF**.
6. Crear un acta de prueba → debe abrir el formato con dos copias e **Imprimir / PDF**.

Pruebas automatizadas:

```bash
php artisan test --compact tests/Feature/ActasTest.php
```

---

## Flujo de trabajo (usuario)

```text
Inicio / Nav → Actas
    ├─ ← Volver al inicio
    ├─ Acta de Entrega
    │     ├─ Búsqueda rápida (entregado a / serial)
    │     ├─ Lista de actas
    │     ├─ Ver → previsualización del formato
    │     ├─ Imprimir → formato completo
    │     ├─ Nueva / Editar
    │     └─ Formato imprimible (2 copias)
    └─ Acta de Salida
          ├─ Búsqueda rápida (destino / serial)
          ├─ Lista de actas
          ├─ Ver → previsualización del formato
          ├─ Imprimir → formato completo
          ├─ Nueva / Editar
          └─ Formato imprimible (2 copias)
```

### Búsqueda en el listado

En **Acta de Entrega** y **Acta de Salida** hay un bloque **Búsqueda rápida**:

- **Destino / Entregado a:** coincide con el campo `destino` (sin distinguir mayúsculas).
- **Serial:** busca en el JSON `equipos` de cada acta; aparece si cualquiera de sus equipos tiene ese serial.
- Los dos filtros se pueden combinar. **Limpiar** los quita. La paginación conserva el filtro.
- Bajo la cantidad de equipos se muestran los seriales de cada acta.

Implementación: `App\Models\Concerns\FiltraActasPorDestinoYSerial`. En PostgreSQL el serial se busca con `equipos::text ILIKE`; en SQLite/MySQL con `LIKE`.

### Ver, imprimir y editar

| Acción | Qué hace |
|--------|----------|
| **Ver** | Abre un diálogo con iframe del formato (`?preview=1`). Muestra las dos copias sin la barra de herramientas. Desde ahí se puede **Imprimir / PDF** o **Cerrar**. Si JavaScript no carga, **Ver** abre el formato en modo previsualización. |
| **Imprimir** | Abre `/actas/{entrega\|salida}/{id}/formato` con Volver, Editar e Imprimir / PDF. |
| **Editar** | Abre el formulario para actualizar el acta. |

La previsualización usa `resources/views/actas/partials/previsualizacion.blade.php` y el manejador de `data-previsualizar-acta` en `resources/js/app.js`.

### Cómo llenar el formulario

1. **Ciudad** y **Fecha**.
2. **Representante Colbeef / Persona quien entrega**  
   - Se copia automáticamente a *Persona quien entrega*.  
   - *Cargo quien entrega* es fijo: `Coordinador TIC Colbeef SAS`.
3. **Destino / Persona quien recibe**  
   - En salida: empresa destino.  
   - En entrega: persona/área.  
   - Se copia automáticamente a *Persona quien recibe*.
4. **Propósito** (obligatorio en salida; opcional en entrega).
5. **CC quien recibe** (opcional).
6. **Equipos**  
   - Descripción, Marca, Modelo y Serial filtran el inventario al escribir.  
   - Al elegir un ítem se autocompletan los demás campos.  
   - Si el inventario no trae modelo, se usa la misma marca.  
   - Observaciones es texto libre (novedades).  
   - Se pueden agregar varias filas de equipos.

7. **Guardar e imprimir** → abre el formato; botón *Imprimir / PDF* o *Editar*.

### Inventario de origen del autocompletado

El catálogo une activos de:

- Equipos de cómputo  
- Celulares / tablets  
- Radios  
- Impresoras  
- Biométricos  
- Lectores de códigos de barras  

Implementación: `App\Support\ActaInventarioCatalogo`.

---

## Flujo técnico (código)

| Capa | Archivos clave |
|------|----------------|
| Rutas | `routes/web.php` (`modules.actas`, `actas.entrega.*`, `actas.salida.*`) |
| Hub | `ActasController` + `resources/views/actas/index.blade.php` |
| Entrega | `ActaEntregaController`, modelo `ActaEntrega`, vistas `resources/views/actas/entrega/` |
| Salida | `ActaSalidaController`, modelo `ActaSalida`, vistas `resources/views/actas/salida/` |
| Validación | `StoreActaEntregaRequest` / `StoreActaSalidaRequest` (+ Update*) |
| Reglas | `App\Support\ActaEquiposRules` |
| Formulario compartido | `resources/views/actas/partials/formulario.blade.php` |
| Impresión | `resources/views/actas/formato.blade.php` + `partials/documento.blade.php` |
| Previsualización | `resources/views/actas/partials/previsualizacion.blade.php` |
| Filtros | `app/Models/Concerns/FiltraActasPorDestinoYSerial.php` |
| JS | `resources/js/app.js` (sync firmas, dropdown inventario, diálogo **Ver**) |
| Nav / home | `modules-nav.blade.php`, `HomeController`, `home.blade.php` |
| Volver al inicio | `actas/index`, `relacion/index`, `traslados/index`, `bajas/index` |
| Tests | `tests/Feature/ActasTest.php` |

### Sincronización de campos (servidor + UI)

Al validar el request se fuerza:

- `entregado_por_nombre` = `representante`
- `entregado_por_cargo` = `Coordinador TIC Colbeef SAS`
- `recibido_por_nombre` = `destino`

La UI refleja lo mismo con campos de solo lectura.

---

## Diferencias Entrega vs Salida

| Aspecto | Acta de Salida | Acta de Entrega |
|---------|----------------|------------------|
| Título impreso | `ACTA DE SALIDA` | `ACTA DE ENTREGA` |
| Destino | Empresa (ej. LINEA DATASCAN) | Persona / área |
| Propósito | Obligatorio | Opcional |
| Texto intro | “…a la empresa {destino} {proposito}.” | “…a {destino} {proposito}.” |
| Formato visual | Misma plantilla, dos copias por hoja | Igual |

---

## Archivos tocados en el cambio

Instalación original del módulo:

- Controladores, modelos, factories, form requests y migraciones de Actas  
- `app/Support/ActaEquiposRules.php`, `ActaInventarioCatalogo.php`  
- Vistas bajo `resources/views/actas/`  
- `resources/js/app.js`, `routes/web.php`  
- Navegación y tarjeta en home  
- `tests/Feature/ActasTest.php`

Actualización de listados (filtros, **Ver**, **Volver al inicio**):

- `ActaEntregaController`, `ActaSalidaController` (`preview` en el formato)
- `app/Models/Concerns/FiltraActasPorDestinoYSerial.php`
- Índices de entrega y salida, `formato.blade.php`, `partials/previsualizacion.blade.php`
- `resources/views/actas/index.blade.php`, `relacion/index.blade.php`, `traslados/index.blade.php`, `bajas/index.blade.php`
- `resources/js/app.js`, `tests/Feature/ActasTest.php`, `docs/ACTAS.md`

No modifica tablas de inventario existentes; solo **lee** activos para el autocompletado y **escribe** en `actas_entrega` / `actas_salida`.
