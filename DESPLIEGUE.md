# Despliegue del tema «Pueblo y Educación 2027»

Guía operativa para publicar el rediseño en `editorialpueblo.com` sin perder el contenido actual.

- **Paquete:** `pueblo-educacion-2027.zip`
- **Tema:** `pueblo-educacion-2027` · versión 1.7.2
- **Requisitos:** WordPress 6.5 o superior, PHP 8.0 o superior. Probado en WordPress 7.1.5 y PHP 8.5.
- **Opcionales:** WooCommerce (fichas heredadas) y MailPoet (boletín). El catálogo principal es externo y el tema funciona sin WooCommerce.
- **Alcance:** tema clásico de WordPress. No requiere Node, Vite ni Elementor para las plantillas nuevas.

## 1. Antes de tocar producción

1. Trabaja primero en un **staging** clonado de producción (misma versión de WordPress, plugins y PHP).
2. Haz copia de seguridad completa: base de datos, `wp-content/uploads`, `wp-content/themes` y `wp-content/plugins`.
3. Anota los ajustes que no viven en el tema: menús, página de inicio, página de entradas, tienda, listas de MailPoet y reglas de redirección.
4. Comprueba el plugin de seguridad y el de caché. En producción las rutas de assets aparecen ofuscadas (`/core/modules/...`, `/lib/js/...`); el tema genera sus URLs con `get_template_directory_uri()`, pero hay que verificar que CSS, JS y fuentes devuelvan 200.
5. No actualices plugins ni WordPress en la misma ventana de publicación. Un cambio por vez.

## 2. Instalación del tema

### Opción A: desde el escritorio

1. Entra en `Apariencia → Temas → Añadir nuevo → Subir tema`.
2. Selecciona `pueblo-educacion-2027.zip`, pulsa **Instalar** y después **Activar**.
3. Si el servidor limita la subida, descomprime el ZIP en `wp-content/themes/` y activa el tema desde `Apariencia → Temas`.

### Opción B: por FTP/SSH

```bash
cd /ruta/a/wordpress/wp-content/themes
unzip pueblo-educacion-2027.zip
# Activar en Apariencia → Temas o con WP-CLI:
wp theme activate pueblo-educacion-2027
wp rewrite flush
```

Al activarse por primera vez, el tema crea el tipo de contenido **Servicios** y siembra cinco servicios de ejemplo: Edición y diseño, Ilustración, Impresión, Contenidos digitales y Comercio exterior. Solo lo hace si no existe ninguno y no sobrescribe servicios existentes. También registra el tipo de contenido **Ofertas**, pero **no publica ofertas de ejemplo**: las ofertas las crea el equipo editorial.

Si la instalación ya tenía los cuatro servicios anteriores, añade **Comercio exterior** a mano en `Servicios → Añadir servicio` y completa los detalles breves de los demás. El tema no modifica contenido existente.

Después de activar, abre `Ajustes → Enlaces permanentes` y pulsa **Guardar** para refrescar las reglas de URL.

## 3. Configuración mínima

### 3.1 Lectura y portada

- `Ajustes → Lectura → Una página estática`: selecciona **Inicio** como portada y **Voces y saberes** como página de entradas.
- La portada se renderiza con `front-page.php`. El contenido del editor de la página **Inicio** no se usa: los textos se editan en el Personalizador.
- La página de entradas se renderiza con `home.php`; su contenido de editor tampoco se usa. El título y la introducción salen de la propia página.

### 3.2 Menús

En `Apariencia → Menús`, crea o revisa:

| Ubicación | Nombre sugerido | Enlaces |
|---|---|---|
| `Principal` | Principal | La editorial, Catálogo (`https://catalogo.epe.gemined.cu/`), Servicios (`/#servicios`), Ofertas de negocio (`/ofertas/`), Voces y saberes |
| `Pie: explora` | Pie: explora | Catálogo, Servicios, Ofertas de negocio, Voces y saberes |
| `Pie: editorial` | Pie: editorial | La editorial, Contacto, Distribución |

El orden del menú principal es **La editorial → Catálogo → Servicios → Ofertas de negocio → Voces y saberes**. El enlace **Catálogo** debe apuntar al catálogo digital externo, no a una página local de productos. El enlace **Servicios** debe apuntar a `/#servicios` (o a la URL completa de la portada con el ancla). **Ofertas de negocio** debe apuntar a `https://editorialpueblo.com/ofertas/`. Guarda `Ajustes → Enlaces permanentes` antes de crear el enlace para que el archivo responda con esa URL. El tema elimina el estado «página actual» de los enlaces con `#`, para que no se subraye Servicios en todas las páginas.

### 3.3 Personalizador

En `Apariencia → Personalizar → Tema Pueblo y Educación`:

- **Identidad y contacto:** correo, teléfono, dirección, URL de contacto, privacidad y redes sociales.
- **Portada: encabezado:** antetítulo, titular, cursiva, entradilla, botones, imagen, texto alternativo, etiqueta y tres cifras.
  - La cifra de años se calcula desde **1967**: en 2026 muestra **59**. Si una instalación anterior guardó `60+` o una cifra de fondo distinta en el Personalizador, actualízala o restablece ese campo.
- **Portada: catálogo:** antetítulo, titular, entradilla, botón, URL del catálogo, clave opcional de la API v1 y cantidad de títulos (3 a 10; por defecto 10). La cifra de obras se lee en vivo de la API. La estantería, los libros y la ficha usan esquinas rectas y un borde fino, en línea con el resto del tema. El botón y el aviso de destino viven dentro del panel azul del componente; en móvil pasan a una franja azul inferior. Si la instalación ya tenía guardada una entradilla anterior, actualízala o vacíala en el Personalizador: el texto por defecto no sobrescribe valores guardados.
- **Portada: propósito:** titular en tres partes, frase destacada, texto, enlace y cifra de fondo.
- **Portada: Infinity · innovación:** antetítulo, titular y cursiva, entradilla, URL base, tres proyectos (título, tipo/estado/detalle, descripción y URL), datos destacados del proyecto 1, cifras 07/04/02, antetítulo y detalle del catálogo, enlace «Ver los 7 proyectos», línea de otros proyectos, texto de cierre y correo de contacto con su texto de enlace. El proyecto 1 ocupa la vitrina azul; los proyectos 2 y 3 aparecen como fichas secundarias. Los proyectos con el título vacío no se muestran. Las URL por defecto son `/atomix/`, `/garabati/` y `/proyectos/voidcore/`; el catálogo completo, `/proyectos/`.
- **Página: La editorial:** antetítulo, frase de portada, entradilla, titular y texto de la historia, misión, visión, cita, direcciones (cargo y nombre de cada una) y cierre de trabajo. La plantilla `page-la-editorial.php` se aplica sola a la página con slug `la-editorial`; si la página usa otro slug, asígnale la plantilla **La editorial** en Atributos de página. Los nombres vacíos no se inventan: la mancheta publica solo el cargo hasta que se completen.
- **Portada: servicios:** antetítulo, titular y entradilla.
- **Portada: ofertas de negocio:** antetítulo, titular, entradilla, texto del enlace y número de ofertas en portada.
- **Portada: voces y saberes:** antetítulo, titular, enlace y número de historias.
- **Boletín:** textos, nota legal, ID de lista de MailPoet y mensaje de agradecimiento.
- **Pie de página:** lema y crédito inferior.

Las redes sociales vacías no se muestran. Por defecto solo están cargados Facebook y X; **no inventes cuentas**: completa Instagram y YouTube cuando el cliente entregue las URLs oficiales.

### 3.4 Servicios

En `Servicios → Añadir servicio`:

- Título y **Resumen** (extracto). El resumen es el texto que aparece en la portada.
- **Detalles del servicio:** icono (Edición y diseño, Ilustración, Impresión, Contenidos digitales o Comercio exterior), enlace y **Detalles breves**. Escribe un detalle por línea; se muestran como una lista corta bajo el resumen.
- Si el enlace se deja vacío, apunta a Contacto. El orden se cambia con `Atributos de página → Orden`.
- El contenido largo del servicio no se muestra en la portada; se usa si se enlaza a su ficha.

### 3.5 Ofertas de negocio

En `Ofertas → Añadir oferta`:

- **Título** y **contenido** de la ficha. El **Resumen** (extracto) es el texto que aparece en las tarjetas de la portada y del archivo.
- **Imagen destacada** opcional, preferiblemente 1200 × 800 px (proporción 3:2). Sin imagen, la tarjeta se resuelve con tipografía y no queda un hueco vacío.
- **Datos de la oferta** (columna derecha):
  - **Tipo:** derechos y licencias, distribución y ventas, servicios editoriales, impresión y producción, comercio exterior u otra oferta.
  - **Vigencia:** fecha opcional. Se muestra como «Vigente hasta dd.mm.aaaa». Si se deja vacía, la tarjeta indica «Oferta abierta».
  - **Texto y enlace del botón:** si el enlace se deja vacío, el botón lleva a la página de Contacto. El texto predeterminado es «Quiero más información».
- Las **tres ofertas más recientes** aparecen en la portada, después de Servicios. Todas se listan en `/ofertas/` y cada una tiene su ficha propia. El número de la portada se cambia en `Personalizar → Portada: ofertas de negocio`.
- La fecha de vigencia **no oculta** la oferta automáticamente: sirve como información para el lector. Para retirar una oferta, cámbiala a **Borrador** o actualiza su vigencia.
- El tema no crea ofertas de ejemplo. La primera vez que se active el tipo de contenido, la sección de portada no se muestra hasta que exista al menos una oferta publicada.
- Añade el enlace **Ofertas de negocio** al menú Principal y al menú del pie; el tema no puede modificar los menús existentes de una instalación en producción.

### 3.6 Entradas y catálogo digital

- Las entradas usan `single.php`, `home.php`, `archive.php` y `search.php`. Conservan categorías, etiquetas, imagen destacada y extracto.
- El **catálogo principal es externo**: `https://catalogo.epe.gemined.cu/`. La portada consume su API y envía cada ficha a `/obra/{slug}/`.
- No hay que crear productos en WordPress para que aparezca la selección de la portada. Las fichas WooCommerce existentes se conservan, pero ya no alimentan la sección de catálogo de la home.

#### Cómo se elige la selección

En cada carga de la portada el tema lee el fondo editorial completo, lo baraja y toma la cantidad configurada. Por defecto son **10 títulos**, repartidos en dos filas de cinco. La selección **no se guarda en caché**: cambia en cada visita. Lo que sí se cachea es el fondo completo, para no consultar la API en cada página.

El número se cambia en `Personalizar → Portada: catálogo → Libros en portada` (entre 3 y 10). También se puede fijar desde un plugin o mu-plugin:

```php
add_filter( 'pueblo_catalog_featured_limit', function () {
    return 8;
} );
```

La estantería muestra una ficha con la **sinopsis** de la obra. Al elegir un libro, este sale de su lugar y la ficha aparece al lado. Al pasar al anterior o al siguiente, el libro actual **vuelve primero a la estantería** y después se saca el nuevo. En móvil la ficha ocupa el componente y se recorre con los mismos botones.

Los diez títulos de respaldo están en `pueblo_catalog_fallback_items()` y solo se usan si la API no responde. Si necesitas una selección fija por slug, puedes sustituir la selección con el filtro `pueblo_catalog_random_items` desde un plugin o mu-plugin; el valor recibido incluye `items`, `total`, `source` y `updated`.

#### API, clave y caché

La documentación viva está en `https://catalogo.epe.gemined.cu/api/docs` y el contrato OpenAPI en `https://catalogo.epe.gemined.cu/api/openapi.json`.

- **Con clave (recomendado):** `GET https://catalogo.epe.gemined.cu/api/v1/obras?limit=100&offset=0`, con cabecera `X-API-Key`. La respuesta es `{ data, meta }` y el total viene en `meta.total`.
- **Sin clave o si v1 falla:** `GET https://catalogo.epe.gemined.cu/api/catalog?limit=100&offset=0`. La respuesta es `{ items, total }`. Es el endpoint público que ya usa el sitio del catálogo y no requiere autenticación.
- **Crear la clave:** en el panel del catálogo, `https://catalogo.epe.gemined.cu/admin/api-keys`. Crea una clave de solo lectura y cópiala. El límite documentado es de **120 peticiones por minuto**.
- **Configurarla en WordPress:** en `Personalizar → Portada: catálogo → Clave de la API del catálogo`, o mejor en `wp-config.php` para no guardarla en la base de datos:

```php
define( 'PUEBLO_CATALOG_API_KEY', 'tu-clave-aqui' );
```

- El normalizador acepta ambos esquemas y usa `titulo`, `slug`, `sinopsis`, `generos`, `nivelEducativo`, `autores`, `isbn`, `portadaUrl`, `portadaAutoGenerada` y los formatos (`formatos` en v1; `pdfDisponible`, `epub2Disponible`, `epub3Disponible`, `audioDisponible` en el endpoint público). Los campos ausentes usan valores por defecto.
- Si `portadaAutoGenerada` es verdadero, el tema no muestra la portada SVG de la API: dibuja su portada tipográfica. Cuando exista una portada real, la usa como imagen.
- La consulta tiene un tiempo máximo de **5 segundos**. El **fondo completo** se guarda en `pueblo_catalog_pool_v4` durante **6 horas**; se conserva una copia de seguridad de **7 días** en `pueblo_catalog_pool_v4_stale` para servirla si la API cae, y un respaldo local de **15 minutos** si no hay ninguna copia. La selección de diez se baraja después y no se cachea.
- Al guardar el Personalizador se borra la caché automáticamente. Para refrescarla a mano:

```bash
wp transient delete pueblo_catalog_pool_v4
wp transient delete pueblo_catalog_pool_v4_stale
```

- Para probar la API desde el servidor:

```bash
curl -s 'https://catalogo.epe.gemined.cu/api/catalog?limit=5'
curl -s -H "X-API-Key: $PUEBLO_CATALOG_API_KEY" 'https://catalogo.epe.gemined.cu/api/v1/obras?limit=5'
curl -s -H "X-API-Key: $PUEBLO_CATALOG_API_KEY" 'https://catalogo.epe.gemined.cu/api/v1/stats'
```

- El host y la URL base se pueden cambiar con el filtro `pueblo_catalog_base_url`. La URL del botón final se edita en el Personalizador. No publiques la clave en el repositorio ni en capturas de pantalla.

#### Enlaces externos

- Cada título enlaza a `https://catalogo.epe.gemined.cu/obra/{slug}/`.
- El botón **Explorar todo el catálogo** enlaza a la URL del Personalizador o, si está vacía, a la base del catálogo. Está integrado en el panel azul de la estantería, junto al aviso de que el destino es `catalogo.epe.gemined.cu`; en móvil ocupa una franja azul al pie del componente.
- Verifica que el catálogo externo tenga SSL válido y que sus fichas respondan 200 antes de publicar.

## 4. WooCommerce: legado y venta

WooCommerce ya **no es necesario** para el catálogo de la portada. El tema conserva las plantillas de producto y carrito para no romper el contenido existente.

### Si conservas las fichas antiguas

1. Revisa si esas fichas siguen siendo útiles. Si el catálogo externo es la fuente única, redirige las URLs de producto con 301 al catálogo o a la búsqueda.
2. Si las mantienes, asígnales imagen destacada de al menos **620 × 900 px**. Sin imagen, el tema dibuja una portada CSS.
3. No actives el modo **Próximamente** mientras la tienda esté visible: WooCommerce sustituiría el archivo por una pantalla de espera.
4. Si no hay venta online, deja los productos sin precio: la ficha muestra **Consultar disponibilidad** y enlaza a Contacto.

### Si más adelante se activan precios

- Al tener precio y stock, la ficha muestra precio y botón de compra de WooCommerce.
- El icono de carrito aparece en la cabecera **solo cuando el carrito tiene productos**. El carrito y el checkout son páginas estándar de WooCommerce; pruébalos con un pedido real antes de publicar ventas.
- Configura pasarela, correos, impuestos y páginas de política antes de abrir.
- La portada seguirá mostrando la selección externa: WooCommerce no la reemplaza.

## 5. Boletín

- Instala y configura **MailPoet** si se usará el formulario.
- Crea una lista y copia su ID en `Personalizar → Boletín → ID de lista de MailPoet`. Si se deja vacío, el tema usa la primera lista disponible.
- Si MailPoet no está activo, el envío queda registrado en la opción `pueblo_newsletter_pending` y se avisa al correo del administrador. Revisa esos registros o instala MailPoet antes de difundir el formulario.
- El formulario tiene nonce, campo trampa y límite de frecuencia. No lo sustituyas por un iframe sin revisar privacidad y consentimiento.
- Prueba el alta con un correo real y confirma el mensaje de agradecimiento en `/#boletin`.

## 6. Contenido existente y Elementor

- El tema **no borra** páginas, entradas ni productos. `page.php` conserva `the_content()`.
- La página **La editorial** usa la plantilla del tema `page-la-editorial.php` (slug `la-editorial` o plantilla **La editorial** asignada a mano). El contenido del editor de esa página **no se muestra**: la historia, la misión, la visión y las direcciones se editan en `Personalizar → Página: La editorial`. El antiguo bloque exportado en `CONTENIDO-LA-EDITORIAL.html` queda solo como referencia; no hay que pegarlo. Conserva el contenido anterior como respaldo hasta validar los textos nuevos.
- Los nombres de las cinco direcciones están vacíos a propósito. Cárgalos en el Personalizador cuando el cliente los confirme; mientras tanto la página muestra los cargos, sin nombres inventados.
- Las páginas creadas con Elementor siguen usando su contenido. En ellas el tema omite el hero propio y deja el contenido a ancho completo para no duplicar títulos.
- Revisa una por una las páginas legales y de contacto antes de publicar. Si una página de Elementor se rompe por estilos del tema anterior, asígnale la plantilla **Predeterminada** o migra su contenido a bloques.
- No elimines la página de inicio antigua ni el árbol de Elementor hasta tener copia y redirecciones.
- Las páginas demo de la instalación actual (Home, páginas duplicadas, entradas de ejemplo) deben pasar a borrador o eliminarse con redirección 301.

## 7. Rendimiento, caché y seguridad

- Purga la caché de página, el CDN y OPcache después de activar o actualizar el tema.
- El tema carga CSS y JS con versión por `filemtime`; si el plugin de caché combina archivos, excluye `/wp-content/themes/pueblo-educacion-2027/assets/`.
- Las fuentes son locales (DM Sans y Newsreader); no dependen de Google Fonts.
- El hero tiene WebP de 1024 y 640 px con respaldo JPG. No subas un PNG de varios MB al Personalizador.
- Mantén HTTPS, actualiza WordPress/plugins en staging y revisa el registro de errores PHP después del cambio.

### Aviso sobre el plugin de seguridad

La instalación actual ofusca las rutas de assets. El tema no escribe rutas fijas de `wp-content`; usa `get_template_directory_uri()` y `get_theme_file_uri()`. Aun así:

1. Abre la portada y comprueba en la pestaña Red que `main.css`, `main.js`, las cuatro fuentes y el hero devuelven 200.
2. Si el plugin reescribe o bloquea la carpeta del tema, añade una exclusión para `wp-content/themes/pueblo-educacion-2027/assets/`.
3. Vuelve a probar el menú móvil y el buscador: si el JS se bloquea, el menú no abre.

## 8. SEO y redirecciones

- Yoast SEO se mantiene. No cambies la estructura de enlaces permanentes sin un mapa de redirecciones.
- Crea redirecciones 301 de las URLs antiguas y de las páginas demo a su equivalente nuevo. Prueba con `curl -I`.
- Verifica en Yoast: títulos, meta descripciones, canonical, sitemap y `noindex` de páginas demo.
- El 404 devuelve HTTP 404 real y muestra buscador y enlaces de recuperación.
- Envía el sitemap actualizado a Google Search Console después del despliegue.

## 9. Pruebas después de publicar

- [ ] Portada en escritorio (1440 px) y móvil (390 px), sin scroll horizontal.
- [ ] Menú móvil: abre, bloquea el fondo, atrapa el foco, cierra con Escape y devuelve el foco al botón.
- [ ] Enlace **Servicios** lleva al ancla y no queda subrayado en otras páginas.
- [ ] Menú principal en el orden La editorial, Catálogo, Servicios, Ofertas de negocio, Voces y saberes.
- [ ] La editorial: portada, historia, misión/visión, cinco direcciones y cierre; sin nombres inventados; textos y nombres revisados en el Personalizador.
- [ ] Infinity · innovación: ATOMIX, GARABATI y VOIDCORE con sus descripciones, datos destacados, cifras 07/04/02, enlace al catálogo, línea «También» y correo de contacto; revisar que `/atomix/`, `/garabati/`, `/proyectos/voidcore/` y `/proyectos/` respondan y que el texto se lea en móvil.
- [ ] Ofertas: crear una oferta con tipo, vigencia y botón; aparece en la portada, en `/ofertas/` y en su ficha.
- [ ] Ofertas: si el botón no tiene URL, lleva a Contacto; si no hay vigencia, muestra «Oferta abierta».
- [ ] Ofertas: al despublicar la última oferta, la sección desaparece de la portada sin errores.
- [ ] Buscador: abre, enfoca el campo, envía y muestra resultados.
- [ ] Boletín: alta correcta, mensaje de agradecimiento y consentimiento visible.
- [ ] Catálogo de la portada: estantería de diez libros (o el límite elegido), ficha con sinopsis, navegación anterior/siguiente, cifra de obras y enlaces externos correctos.
- [ ] Probar teclado (`Tab`, `Enter`, `Escape`), foco visible y `prefers-reduced-motion`; cada libro debe volver a su lugar antes de sacar el siguiente.
- [ ] Probar la sección con la API caída (o el transient de respaldo): debe mostrar los diez títulos locales sin errores PHP.
- [ ] Ficha externa: abrir al menos tres enlaces `/obra/{slug}/` y comprobar que responden 200.
- [ ] Si se conservan fichas WooCommerce: portada, colección, referencia, CTA y volver al catálogo.
- [ ] Blog: tres tarjetas alineadas, sin flechas superpuestas, imágenes cargadas.
- [ ] Entrada: título, entradilla, imagen, etiquetas separadas con «·», compartir.
- [ ] Contacto y páginas legales de Elementor.
- [ ] Carrito/checkout solo si se activan ventas.
- [ ] 404 real con `?p=999999` o una URL inexistente; no debe devolver 200.
- [ ] Consola sin errores, fuentes y CSS sin 404, Lighthouse móvil y revisión WCAG AA.

## 10. Rollback

Si algo falla en producción:

1. Activa el tema anterior desde `Apariencia → Temas`.
2. Purga caché y CDN.
3. Si el problema es de datos (menús, opciones, contenido), restaura la base de datos y `wp-content/uploads` de la copia previa.
4. Conserva el ZIP y los logs de la ventana de despliegue.

El tema no modifica la base de datos salvo las opciones propias (`pueblo_services_seeded`, `pueblo_newsletter_pending`), los transients `pueblo_catalog_pool_v4` y `pueblo_catalog_pool_v4_stale` y los servicios iniciales. Las ofertas se guardan como entradas del tipo `oferta` con sus metadatos; el tema no las siembra ni las borra. Desactivarlo no borra contenidos.

## 11. Contacto técnico

- Repositorio/entrega: `pueblo-educacion-2027.zip`
- Captura de tema: `screenshot.png` (1200 × 900)
- Página «La editorial»: `page-la-editorial.php` + `inc/editorial.php` (contenido en el Personalizador)
- Sección «Infinity · innovación»: `template-parts/home/innovation.php` + `inc/innovation.php`
- Referencia del texto anterior: `CONTENIDO-LA-EDITORIAL.html`
- Documento de análisis: `RESUMEN-2027.md`

Ante cualquier duda, no publiques directamente sobre producción: replica el cambio en staging y compara con esta lista.