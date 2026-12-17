# Resumen del rediseño 2027

## Punto de partida

`editorialpueblo.com` funciona sobre WordPress con Hello Elementor, Elementor/Pro y WooCommerce, con buena parte del contenido todavía en modo demo. El diseño actual mezcla secciones de distintas épocas y depende del page builder. La propuesta de Figma plantea una identidad editorial más sobria, con azul tinta, papel, cursivas Newsreader y una retícula de catálogo.

## Qué se entregó

- Tema propio **`pueblo-educacion-2027`** (PHP clásico, sin dependencia de Node ni de Elementor para las plantillas nuevas).
- Portada completa: hero, selección del catálogo digital, propósito, Infinity · innovación, servicios, ofertas de negocio, voces y saberes, boletín y pie.
- **Catálogo externo integrado en la portada:** una estantería de diez libros elegidos al azar en cada visita, con portada tipográfica o imagen real cuando existe. Al abrir un libro sale de la estantería y aparece su ficha con la sinopsis; al pasar al siguiente, el libro actual vuelve primero a su lugar y después se saca el nuevo. Cada ficha enlaza a la obra y al catálogo completo. La estantería, los libros y la ficha usan esquinas rectas y un borde fino, sin radios, para integrarse con el resto del tema. El botón de explorar y el aviso de destino están dentro del panel azul; en móvil, en una franja azul al pie del componente.
- **API del catálogo actualizada:** usa la API v1 documentada en `/api/docs` (`X-API-Key`) y cae al endpoint público `/api/catalog` si no hay clave o si v1 falla. Se guarda el fondo completo de 69 obras durante 6 horas, con copia de 7 días; la selección de diez se baraja de nuevo en cada carga y nunca se guarda en caché. Si la API cae, hay diez fichas locales de respaldo.
- **Servicios ampliados a cinco:** Edición y diseño, Ilustración, Impresión, Contenidos digitales y Comercio exterior, con dos detalles breves por servicio.
- **La editorial** rediseñada como un pliego editorial: portada con la marca `1967—HOY`, historia en tres hitos (1967, 1971, hoy), misión y visión en una banda oscura, mancheta de las cinco direcciones y cierre de trabajo. Usa `page-la-editorial.php`, se aplica sola al slug `la-editorial` (o se asigna a mano como plantilla **La editorial**) y toma los textos del Personalizador. Los nombres de los directores están vacíos a propósito: la mancheta muestra solo los cargos hasta que el cliente los confirme, sin inventar personal.
- **Infinity · innovación** entre el propósito y los servicios: una vitrina comercial en un panel azul con ATOMIX como producto destacado (118 elementos, 5 modos, sin cuenta y funciona offline) y GARABATI y VOIDCORE como fichas secundarias. Encima, las cifras **07** proyectos, **04** en producción y **02** prototipos jugables; debajo, la síntesis «5 juegos + 2 plataformas en 6 áreas de experimentación», la línea «También» con Musicalilístico, CUENTAS, LEX y LIRA, el enlace al catálogo y el correo `infinity@epe.gemined.cu`. Los textos, descripciones, datos, cifras, URL y correo se editan en el Personalizador.
- Plantillas de blog, archivo, búsqueda, página, entrada, 404 y ficha de producto heredada de WooCommerce.
- Tipo de contenido **Servicios** con icono, resumen, detalles y enlace; cinco servicios iniciales.
- **Ofertas de negocio** con tipo, vigencia, botón configurable, archivo en `/ofertas/`, ficha propia y selección de las tres más recientes en la portada. No se siembran ofertas de ejemplo.
- Personalizador con textos, cifras, imagen del hero, datos de contacto, redes, boletín y pie.
- Formulario de boletín con nonce, honeypot, límite de frecuencia, integración MailPoet y respaldo por correo.
- Menú móvil accesible (foco atrapado, Escape, bloqueo de scroll), buscador, enlace de salto y foco visible.
- Sistema visual con contraste AA, fuentes locales, hero WebP y CSS/JS livianos.
- `screenshot.png` 1200 × 900 y `DESPLIEGUE.md` con el procedimiento completo.

## Decisiones importantes

- **El catálogo vive fuera del WordPress.** La portada consume la API del catálogo y envía a `catalogo.epe.gemined.cu`; no se duplican fichas ni se depende de WooCommerce para mostrar libros.
- **Dos esquemas, un mismo componente.** Con clave se usa `/api/v1/obras` (`{ data, meta }`); sin clave se usa `/api/catalog` (`{ items, total }`). El normalizador comparte campos y tolera diferencias entre ambos.
- **Selección aleatoria, no volcado de datos.** La portada baraja el fondo editorial disponible y muestra diez títulos por defecto (entre 3 y 10 desde el Personalizador). La selección cambia en cada visita; el orden no se cachea.
- **Portadas tipográficas, salvo cuando hay una real.** La API puede devolver marcadores SVG base64; si `portadaAutoGenerada` es verdadero, el tema dibuja su portada CSS. Si existe una portada real, la muestra como imagen.
- **Contenido preservado.** `page.php` mantiene `the_content()`, por lo que las páginas legales y de contacto de Elementor no se borran ni se reescriben.
- **Portada editable sin builder.** Los textos de la home viven en el Personalizador; los servicios y las ofertas, en sus CPT.
- **Ofertas con fecha informativa.** La vigencia se muestra al lector, pero no oculta la oferta automáticamente; el equipo editorial decide cuándo pasarla a borrador.
- **SEO intacto.** Se conservan Yoast, títulos, canonical y estructura de URLs. El tema no genera duplicados de contenido.
- **Sin cuentas inventadas.** Solo se cargaron Facebook y X, las cuentas verificables. Instagram y YouTube quedan vacíos hasta que el cliente los entregue.

## Verificación local

Se probó sobre WordPress 7.1.5 / PHP 8.5 con el contenido de muestra: portada, editorial, blog, entrada, ofertas, archivo y ficha de oferta, contacto, búsqueda, catálogo, ficha, carrito, checkout, privacidad y 404. Todas las vistas responden 200 (el 404 responde 404 real), sin desbordamiento horizontal ni errores de consola. Se validaron menú móvil, buscador, boletín y enlaces internos.

La editorial se revisó a 1440, 1280, 1024, 900, 820, 768, 720, 601, 600, 480, 390, 360 y 320 px, sin desbordamiento horizontal; se comprobó la mancheta con nombres de prueba y se retiraron antes de cerrar. La página no presenta violaciones automáticas de axe con WCAG 2.2 AA a 1440, 390 y 320 px, salvo la incidencia preexistente de los enlaces de la estantería (`label-content-name-mismatch`). La portada se revisó en quince anchos, de 320 a 1440 px. La sección de catálogo se probó con datos en vivo (69 obras), con una respuesta v1 simulada —incluidos autores, ISBN, formatos y portada real— y con la API caída; en todos los casos renderiza sin avisos PHP. La estantería se revisó a 1440, 1024, 820, 768, 600, 390, 360 y 320 px, con ratón, teclado y `prefers-reduced-motion`; los diez enlaces de obra y el catálogo completo devuelven HTTP 200. La sección de ofertas se revisó con tres ofertas de muestra locales, en portada, archivo y ficha, a 1440 y 390 px. La sección Infinity · innovación se revisó a 1440, 1280, 1024, 900, 840, 820, 768, 721, 720, 601, 600, 480, 390, 360 y 320 px, sin desbordamiento; axe no reporta incidencias dentro de `#innovacion` a 1440, 390 y 320 px. La estantería se revisó con la ficha abierta y cerrada; el contenedor, los libros y la ficha tienen `border-radius: 0`. El botón y el aviso se probaron dentro del panel azul en escritorio y en la franja inferior móvil, con el enlace correcto al catálogo externo.

## Lo que falta del lado del cliente

1. Subir el ZIP y activar el tema en staging; revisar el aviso del plugin de seguridad sobre las rutas de assets.
2. Confirmar que `catalogo.epe.gemined.cu` será el dominio definitivo, que la API seguirá disponible y, si se usa v1, crear una clave en `/admin/api-keys` y configurarla en WordPress.
3. Validar el límite de títulos (3 a 10; por defecto 10) y el criterio de selección aleatoria con el equipo editorial.
4. Cargar fotos reales para el hero y las historias; las portadas del catálogo usan la imagen real cuando exista y, si no, la portada tipográfica del tema.
5. Configurar menús (La editorial, Catálogo, Servicios, Ofertas de negocio, Voces y saberes), página de inicio, página de entradas y lista de MailPoet.
6. Publicar las primeras ofertas reales y definir su vigencia y botón de contacto.
7. Completar redes sociales, datos de contacto y revisar las páginas legales con asesoría jurídica.
8. Definir el futuro de las fichas WooCommerce heredadas: conservarlas como archivo, redirigirlas al catálogo externo o retirarlas.
9. Crear redirecciones 301 de las URLs demo y enviar el sitemap actualizado.
10. Confirmar los nombres y cargos de las cinco direcciones y cargarlos en `Personalizar → Página: La editorial`; no se publican nombres inventados.
11. Revisar los textos, estados, descripciones y URL de ATOMIX, GARABATI y VOIDCORE, las cifras 07/04/02 y el correo de Infinity; confirmar que `https://infinity.epe.gemined.cu/` será la URL pública.

## Advertencias

- **La API del catálogo es un servicio externo.** Si cambia el contrato, el host o el SSL, la portada usa el respaldo local de diez títulos; revisa `pueblo_catalog_pool_v4` / `pueblo_catalog_pool_v4_stale` y los logs.
- **Las portadas SVG de la API no se muestran como si fueran fotos.** El tema detecta `portadaAutoGenerada` y dibuja su propia portada; en cuanto el catálogo tenga imágenes reales, las usa sin cambiar código.
- El plugin de seguridad de producción ofusca rutas; hay que comprobar CSS, JS, fuentes y hero después de publicar.
- La instalación local usa locale inglés; en producción el sitio debe estar en **español**.
- No se debe eliminar el tema anterior ni las páginas de Elementor hasta completar la copia de seguridad y las redirecciones.

El detalle operativo está en **`DESPLIEGUE.md`**.
