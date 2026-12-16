# Configuración del catálogo público

La conexión PostgreSQL está en `controllers/bd.php`, mediante la función
`conectar_oll_BD()`. El catálogo usa la conexión del sistema de producción y
consulta `public.producto`. Para mostrar el nombre legible de la presentación
de venta, también consulta `public.unidad_medida` por el ID guardado en
`producto.js_configuracion_empaquetado.se_vende_por_unidad_medida_id`.

El host, puerto, base de datos, usuario y contraseña se pueden configurar en
Render mediante `PUB_DB_HOST`, `PUB_DB_PORT`, `PUB_DB_NAME`, `PUB_DB_USER` y
`PUB_DB_PASS`. El código trae host, puerto, base y usuario por defecto; la clave
se debe configurar como variable secreta en Render.

La API y el PDF comparten una caché del catálogo por instancia, guardada fuera
del directorio público. Por defecto se actualiza cada 600 segundos. Se puede
ajustar en Render con `CATALOG_CACHE_TTL_SECONDS` (entre 60 y 3600 segundos).
Si la base falla durante una actualización, se sirve la última copia disponible
por hasta 24 horas. En un despliegue con varias instancias, cada instancia
mantiene su propia copia temporal.

En `localhost`, `controllers/bd.php` puede leer `controllers/bd.local.php`.
Ese archivo está excluido de Git y no se usa en Render.

`producto.js_caracteristicas` acepta JSONB anidado. Ahí se pueden guardar las
características, los colores y si el producto aparece en los banners. Usa
`"destacado": true` para incluirlo y `false` para excluirlo. Ejemplo:

```json
{
  "destacado": true,
  "MEDIDAS": { "ALTO": "23 cm", "DIÁMETRO": "17 cm" },
  "CAPACIDAD": "5 L",
  "ATRIBUTOS": ["Tapa de color", "Práctico y resistente"],
  "colores": [
    { "nombre": "Azul", "rgb": "#3159b8", "imagen_url": "https://.../producto-azul.png" },
    { "nombre": "Rojo", "rgb": "#e52232", "imagen_url": "https://.../producto-rojo.png" }
  ]
}
```

La ficha pública transforma los pares clave/valor en una tabla y permite
agregar, quitar o anidar características sin modificar la vista web.

Los colores se leen de ese JSONB, sin consultar tablas de colores o stock. Para
que la foto cambie al elegir un color, guarda `imagen_url` para cada variante;
si falta, se conserva `producto.img_ruta`.

El enlace `Descargar catálogo PDF` genera `catalogo.php` dinámicamente con los
productos activos. Dompdf se instala durante la construcción de Docker con
Composer. Las imágenes remotas del PDF están limitadas a `res.cloudinary.com`.
