<?php
// ===== CONEXIÓN Y CONSULTAS (siempre al inicio del archivo, antes de cualquier HTML) =====
require __DIR__ . '/config.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

$vista     = ($_GET['vista'] ?? 'productos') === 'pedidos' ? 'pedidos' : 'productos';
$buscar    = trim($_GET['q'] ?? '');
$categoria = (int)($_GET['categoria'] ?? 0);
$categorias = [];
$filas      = [];
$errorDB    = null;

if ($pdo === null) {
    $errorDB = 'No se pudo conectar a la base de datos. Revisa los datos en config.php.';
} else {
    try {
        if ($vista === 'productos') {
            $categorias = $pdo->query('SELECT id, nombre FROM categorias ORDER BY nombre')->fetchAll();

            $sql = 'SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, c.nombre AS categoria
                    FROM productos p
                    LEFT JOIN categorias c ON c.id = p.categoria_id
                    WHERE 1=1';
            $params = [];
            if ($buscar !== '') {
                $sql .= ' AND (p.nombre LIKE :q OR p.descripcion LIKE :q)';
                $params[':q'] = "%$buscar%";
            }
            if ($categoria > 0) {
                $sql .= ' AND p.categoria_id = :cat';
                $params[':cat'] = $categoria;
            }
            $sql .= ' ORDER BY p.nombre';

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $filas = $stmt->fetchAll();
        } else {
            $filas = $pdo->query(
                'SELECT pe.id, cl.nombre AS cliente, pe.fecha, pe.estado, pe.total
                 FROM pedidos pe
                 JOIN clientes cl ON cl.id = pe.cliente_id
                 ORDER BY pe.fecha DESC'
            )->fetchAll();
        }
    } catch (PDOException $ex) {
        $errorDB = 'No se pudieron consultar los datos. Verifica que las tablas existan.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/svg+xml" href="Imagenes/Favicon_io/favicon.ico">
  <title>ABEl_IS_AI | Desarrollo Web</title>
  <link rel="stylesheet" href="CSS/Main.css">

  <!-- Estilos de la sección de tienda (puedes moverlos a CSS/Main.css) -->
  <style>
    .store { max-width: 1000px; margin: 0 auto; padding: 64px 16px; }
    .store__tabs { display: flex; gap: 16px; margin: 24px 0 16px; }
    .store__tabs a { color: inherit; opacity: .6; text-decoration: none; padding-bottom: 4px; border-bottom: 2px solid transparent; }
    .store__tabs a.is-active { opacity: 1; border-bottom-color: currentColor; }
    .store__filters { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .store__filters input, .store__filters select {
      padding: 8px 12px; font: inherit; color: inherit;
      background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.2); border-radius: 6px;
    }
    .store__filters select option { color: #111; }
    .store__wrap { overflow-x: auto; border: 1px solid rgba(255,255,255,.15); border-radius: 8px; }
    .store table { width: 100%; border-collapse: collapse; }
    .store th, .store td { padding: 10px 14px; text-align: left; border-bottom: 1px solid rgba(255,255,255,.1); }
    .store th { background: rgba(255,255,255,.06); font-size: .8rem; text-transform: uppercase; opacity: .8; }
    .store small { opacity: .7; }
    .store__empty { padding: 24px; text-align: center; opacity: .8; }
    .store__error { padding: 16px; border: 1px solid #f87171; border-radius: 8px; color: #fca5a5; }
  </style>
</head>
<body>

  <div class="glitch-bg glitch-bg--page" aria-hidden="true"
     data-min-wait="2500" data-max-wait="6000"></div>

  <!-- ===== ENCABEZADO (aparece al pasar el banner, solo escritorio) ===== -->
  <header class="topbar">
    <div class="topbar__inner">
      <a class="topbar__logo" href="#inicio">ABEL_IS<span>_AI</span></a>
      <nav class="topbar__nav" aria-label="Principal">
        <a class="glitch glitch--hover" href="#sobre-mi" data-text="01_SOBRE_MÍ">01_SOBRE_MÍ</a>
        <a href="#proyectos">02_PROYECTOS</a>
        <a href="#contacto">03_CONTACTO</a>
      </nav>
    </div>
  </header>
 
  <!-- ===== MENÚ DE ACCESO RÁPIDO ===== -->
  <nav class="menu" aria-label="Acceso rápido">
    <button class="menu__btn" type="button" aria-expanded="false" aria-controls="menuPanel" aria-label="Abrir menú">
      <span></span><span></span><span></span>
    </button>
    <div class="menu__panel" id="menuPanel" hidden>
      <p class="menu__label">// MENÚ DE OPCIONES</p>
      <ul>
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#sobre-mi">Sobre mí</a></li>
        <li><a href="#proyectos">Mis proyectos</a></li>
        <li><a href="#tienda">Demo de tienda</a></li>
        <li><a href="#contacto">Contáctame</a></li>
      </ul>
    </div>
  </nav>

  <!-- ===== BANNER ===== -->
  <header class="banner" id="inicio">

    <img class="banner__bg" alt="" src="Imagenes/FondoFuturista.jpg">
    <img class="banner__person" alt="Abel" src="Imagenes/YoFuturista.png">

    <!-- Esquinas -->
    <span class="banner__corner banner__corner--tl"></span>
    <span class="banner__corner banner__corner--tr"></span>
    <span class="banner__corner banner__corner--bl"></span>
    <span class="banner__corner banner__corner--br"></span>

    <!-- Estado -->
    <span class="banner__status">DISPONIBLE</span>

    <!-- Navegación -->
    <nav class="banner__nav">
      <a href="#sobre-mi">01_SOBRE_MÍ</a>
      <a href="#proyectos">02_PROYECTOS</a>
      <a href="#contacto">03_CONTACTO</a>
    </nav>

    <!-- Contenido -->
    <div class="banner__content">
      <h1 class="banner__title hero">ABEL_IS<span>_AI</span></h1>
      <p class="banner__role h3">
        <b class="glitch glitch--loop" data-text="Mente creativa">Mente creativa</b> / Programador
      </p>
      <div class="banner__actions">
        <a class="btn btn--primary" data-text="Contactar" href="#contacto">Contactar</a>
        <a class="btn btn--secondary" data-text="Ver proyectos" href="#proyectos">
        <span class="glitch glitch--hover" data-text="Ver proyectos">Ver proyectos</span>
        </a>
      </div>
    </div>

    <!-- Versión -->
    <span class="banner__version">// VERSIÓN: 4.444</span>

  </header>

  <!-- ===== SOBRE MÍ ===== -->
  <section class="about" id="sobre-mi">
 
    <figure class="about__frame">
      <figcaption class="about__bar">
        <span>// FOTO_01</span>
        <span class="about__online">ONLINE</span>
      </figcaption>
      <img class="about__photo" alt="Abel Isai Vargas Rodríguez" src="Imagenes/Foto.jpeg">
      <span class="about__tick about__tick--l"></span>
      <span class="about__tick about__tick--r"></span>
    </figure>
 
    <div class="about__text">
      <p>Mi nombre es Abel Isai Vargas Rodríguez. Soy de Guadalajara, Jalisco. Tengo un título de ingeniero en desarrollo de software multiplataforma y dos títulos de técnico en programación.</p>
      <p>Lo que me apasiona de trabajar con la tecnología es toda la “magia” que existe detrás de una pantalla; ver cómo un simple botón puede llevar tantas líneas de código por detrás.</p>
      <p>Fuera de mi ámbito profesional, soy un catador de café no profesional, fan de las historias de ciencia ficción y fantasía. Disfruto de practicar skate o jugar videojuegos en mis tiempos libres.</p>
 
      <p class="about__tech-title">Tecnologías que he utilizado:</p>
      <div class="about__tags">
        <span class="tag tag--error">Laravel</span>
        <span class="tag tag--error">C++</span>
        <span class="tag tag--error">Python</span>
        <span class="tag tag--error">Java</span>
        <span class="tag tag--error">GitHub</span>
        <span class="tag tag--error">SQL</span>
        <span class="tag tag--error">MongoDB</span>
        <span class="tag tag--error">Android Studio</span>
        <span class="tag tag--error">Linux</span>
      </div>
    </div>
 
  </section>

  <!-- ===== MIS PROYECTOS ===== -->
  <section class="projects" id="proyectos">
    <h2 class="projects__title h1">
      <span class="projects__tag">&lt;H1&gt;</span>
      Mis proyectos
      <span class="projects__tag">&lt;/H1&gt;</span>
    </h2>
    <p class="projects__intro secundaria">Te muestro algunos de mis mejores trabajos y las tecnologías que utilicé para crearlos.</p>
 
    <div class="projects__grid">

      <article class="project">
        <img class="project__img" alt="Página web de BrewTrack" src="Imagenes/Proyectos/BrewTrack.png">
        <div class="project__body">
          <h3 class="project__name">BrewTrack</h3>
          <p class="project__desc">&gt; Página web que permite administrar el menú, los pedidos, los proveedores y los clientes de una cafetería, con un panel de control para el personal y un sistema de notificaciones para los pedidos. Cuenta
            con un sistema de blogs de bebidas con QR.
          </p>
          <div class="project__tags">
            <span class="tag tag--purple">Laravel</span>
            <span class="tag tag--purple">MongoDB</span>
            <span class="tag tag--purple">Stripe</span>
            <span class="tag tag--purple">CloudflareR2</span>
          </div>
          <div class="project__actions">
            <a class="btn btn--primary" href="https://qoffe-brew-track.vercel.app/" target="_blank" rel="noopener noreferrer">Visitar sitio</a>
          </div>
        </div>
      </article>

      <article class="project">
        <img class="project__img" alt="Página web de UrbantHat" src="Imagenes/Proyectos/UrbanHat.png">
        <div class="project__body">
          <h3 class="project__name">UrbanHat</h3>
          <p class="project__desc">&gt; Ecommerce de gorras urbanas con catálogo de productos filtrados por categorías, carrito de compras.
            El vendedor puede agregar, editar y eliminar productos, mientras que el cliente puede realizar compras, ver historial de pedidos y el estado de envío.
          </p>
          <div class="project__tags">
            <span class="tag tag--purple">Next.js</span>
            <span class="tag tag--purple">MongoDB</span>
            <span class="tag tag--purple">Cloudinary</span>
          </div>
          <div class="project__actions">
            <a class="btn btn--primary" href="https://urban-hat.josuem01.dev/" target="_blank" rel="noopener noreferrer">Visitar sitio</a>
          </div>
        </div>
      </article>

      <article class="project">
        <img class="project__img" alt="Página web de BenaProductions" src="Imagenes/Proyectos/BenaProductions.png">
        <div class="project__body">
          <h3 class="project__name">BenaProductions</h3>
          <p class="project__desc">&gt; Landing para mostrar trabajos de fotografía desde una galería manejada por el autor. 
            Cuenta con su espacio para mostrar los blog que se escriben en un CRM personalizado.</p>
          <div class="project__tags">
            <span class="tag tag--purple">HTML</span>
            <span class="tag tag--purple">CSS</span>
            <span class="tag tag--purple">JavaScript</span>
            <span class="tag tag--purple">Nunjucks</span>
            <span class="tag tag--purple">Sanity</span>
          </div>
          <div class="project__actions">
            <a class="btn btn--primary" href="https://benaproductions.vercel.app/" target="_blank" rel="noopener noreferrer">Visitar sitio</a>
          </div>
        </div>
      </article>

    </div>
  </section> 

  <!-- ===== DEMO: TIENDA CONECTADA A BASE DE DATOS (PHP + MySQL) ===== -->
  <section class="store" id="tienda">
    <h2 class="projects__title h1">
      <span class="projects__tag">&lt;H1&gt;</span>
      Demo de tienda
      <span class="projects__tag">&lt;/H1&gt;</span>
    </h2>
    <p class="projects__intro secundaria">Datos leídos en tiempo real desde una base de datos MySQL con PHP.</p>

    <div class="store__tabs">
      <a href="?vista=productos#tienda" class="<?= $vista === 'productos' ? 'is-active' : '' ?>">Productos</a>
      <a href="?vista=pedidos#tienda" class="<?= $vista === 'pedidos' ? 'is-active' : '' ?>">Pedidos</a>
    </div>

    <?php if ($errorDB): ?>
      <p class="store__error"><?= e($errorDB) ?></p>

    <?php elseif ($vista === 'productos'): ?>
      <form class="store__filters" method="get" action="#tienda">
        <input type="hidden" name="vista" value="productos">
        <input type="text" name="q" placeholder="Buscar producto..." value="<?= e($buscar) ?>" aria-label="Buscar producto">
        <select name="categoria" aria-label="Categoría">
          <option value="0">Todas las categorías</option>
          <?php foreach ($categorias as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $categoria === (int)$c['id'] ? 'selected' : '' ?>>
              <?= e($c['nombre']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button class="btn btn--secondary" type="submit">Buscar</button>
      </form>

      <div class="store__wrap">
        <?php if (!$filas): ?>
          <div class="store__empty">No se encontraron productos.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>ID</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
            </thead>
            <tbody>
              <?php foreach ($filas as $f): ?>
                <tr>
                  <td><?= (int)$f['id'] ?></td>
                  <td><strong><?= e($f['nombre']) ?></strong><br><small><?= e($f['descripcion']) ?></small></td>
                  <td><span class="tag tag--purple"><?= e($f['categoria']) ?></span></td>
                  <td>$<?= number_format((float)$f['precio'], 2) ?></td>
                  <td><?= (int)$f['stock'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>

    <?php else: ?>
      <div class="store__wrap">
        <?php if (!$filas): ?>
          <div class="store__empty">No hay pedidos registrados.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Estado</th><th>Total</th></tr>
            </thead>
            <tbody>
              <?php foreach ($filas as $f): ?>
                <tr>
                  <td>#<?= (int)$f['id'] ?></td>
                  <td><?= e($f['cliente']) ?></td>
                  <td><?= e(date('d/m/Y', strtotime($f['fecha']))) ?></td>
                  <td><span class="tag tag--purple"><?= e($f['estado']) ?></span></td>
                  <td>$<?= number_format((float)$f['total'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

   <!-- ===== MI FORMA DE TRABAJAR ===== -->
  <section class="workflow" id="proceso">
    <h2 class="workflow__title h1">Mi forma de trabajar <span class="workflow__mark">;</span></h2>
    <p class="workflow__intro secundaria">Así trabajaremos en tu proyecto.</p>
 
    <div class="workflow__grid">
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">Identificar</h3>
          <span class="step__num">00</span>
        </div>
        <p class="step__text">Planificamos tu proyecto con base en tus requerimientos y metas; qué es lo que se quiere lograr y cómo. Identificamos el tipo de página que necesitas.</p>
      </article>
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">Personalizar</h3>
          <span class="step__num">01</span>
        </div>
        <p class="step__text">Una vez definida la base de tu proyecto, la adecuamos a la personalidad de tu marca. Trabajamos los colores y el ambiente para entregarte un producto a tu medida.</p>
      </article>
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">Prototipar</h3>
          <span class="step__num">02</span>
        </div>
        <p class="step__text">Creamos en Figma un primer boceto no funcional de la página para recibir tu opinión sobre los detalles visuales. Plasmamos lo que imaginas.</p>
      </article>
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">
            <b class="glitch glitch--loop" data-text="Codificar">Codificar</b>
          </h3>
          <span class="step__num">03</span>
        </div>
        <p class="step__text">Con supervisión profesional y apoyo de herramientas de IA, programamos el diseño y lo convertimos en un sitio totalmente funcional, lo más fiel posible al prototipo.</p>
      </article>
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">Desplegar</h3>
          <span class="step__num">04</span>
        </div>
        <p class="step__text">Subimos la versión final del proyecto a un servidor público, con tu cuenta y tus datos, y te otorgamos el acceso total. Verificamos que todo funcione correctamente.</p>
      </article>
      <article class="step">
        <div class="step__head">
          <h3 class="step__title h2">Observar</h3>
          <span class="step__num">05</span>
        </div>
        <p class="step__text">Tienes 30 días de garantía después de la entrega. Si aparece algún error funcional, lo corregimos sin costo. La garantía no incluye cambios nuevos de diseño o contenido.</p>
      </article>
    </div> <!-- /workflow__grid -->

    <div class="workflow__cta">
      <a class="btn btn--primary"
         href="Documentos/ABEL_IS_AI%20Forma%20de%20trabajar.pdf"
         download="ABEL_IS_AI Forma de trabajar.pdf">
        Más detalles en este PDF
        <svg class="btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 3v12m0 0l-5-5m5 5l5-5M4 21h16"/>
        </svg>
      </a>
    </div>
  </section>
    
  <!-- ===== CTA WHATSAPP ===== -->
  <a class="cta" href="https://wa.me/523322412775" target="_blank" rel="noopener">
    <img class="cta__icon" alt="Ícono de WhatsApp" src="Imagenes/WhatsAppFuturista.png">
    <div class="cta__text">
      <h2 class="cta__title h1">¡Contáctame directamente aquí!</h2>
      <p class="cta__sub h3">Cotiza sin costo alguno.</p>
    </div>
  </a>

  <!-- ===== PREGUNTAS FRECUENTES ===== -->
  <section class="faq" id="faq">
  <h2 class="faq__title h1">
    <b class="glitch glitch--reveal" data-text="Preguntas frecuentes">Preguntas frecuentes</b>
  </h2>
    <div class="faq__list">
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Por qué mi negocio necesita una página web?</summary>
          <p class="faq__a">&gt; Una página web te permite presentar tus productos o servicios,
          fortalecer la imagen de tu negocio y llegar a nuevos clientes. Además, facilita que las personas conozcan tu propuesta y
          encuentren información sobre tu negocio en cualquier momento.
          </p>
        </details>
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Por qué elegirme como desarrollador de tu página web?</summary>
          <p class="faq__a">&gt; Trabajo personalmente en cada etapa del proyecto, desde la
            planificación hasta la entrega. Mi objetivo es crear páginas web
            atractivas, funcionales y fáciles de utilizar, cuidando los detalles
            y manteniendo una comunicación directa para adaptar el resultado
            a las necesidades de cada cliente.
          </p>
        </details>
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Utilizas inteligencia artificial en el desarrollo web?</summary>
          <p class="faq__a">&gt; Sí, utilizo herramientas de inteligencia artificial como apoyo para optimizar ciertas tareas y explorar soluciones. Sin embargo,
            cada proyecto requiere criterio humano, atención al detalle y pruebas para cuidar su funcionalidad, diseño y experiencia de uso. La IA no reemplaza la 
            creatividad ni el juicio humano: es una herramienta que ayuda a lograr resultados más rápidos y precisos.
          </p>
        </details>
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Qué tipos de páginas web desarrollas? </summary>
          <p class="faq__a">&gt; Desarrollo páginas web personalizadas para negocios, profesionales y proyectos personales. Desde sitios informativos y portafolios
            hasta páginas promocionales y catálogos, adapto cada proyecto a sus objetivos y necesidades. En esta misma página encontrarás las diferencias entre los 
            tipos de páginas web que desarrollo, para que elijas la más adecuada para tu negocio.
          </p>
        </details>
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Cuánto cuesta desarrollar una página web?</summary>
          <p class="faq__a">&gt; El costo depende del tipo de página, de su complejidad y de las funcionalidades que necesites. Podemos revisar tu idea y definir
            una propuesta acorde con los objetivos y el alcance de tu proyecto. Contáctame para solicitar una cotización.
          </p>
        </details>
        <details class="faq__item">
          <summary class="faq__q">&gt; ¿Mi página web funcionará en celulares y tabletas?</summary>
          <p class="faq__a">&gt; Sí, desarrollo interfaces adaptables a diferentes tamaños de pantalla para facilitar la navegación desde celulares, tabletas
            y computadoras. También considero la legibilidad, la organización del contenido y la facilidad de uso.
          </p>
        </details>
    </div>
  </section>

  <!-- ===== TIPOS DE PÁGINAS ===== -->
  <section class="tipos" id="tipos">
    <h2 class="tipos__title h1">Tipos de páginas</h2>
    <div class="carousel" role="region" aria-roledescription="carrusel" aria-label="Tipos de páginas" tabindex="0">
      <button class="carousel__arrow carousel__arrow--prev" type="button" aria-label="Anterior"></button>
      <article class="carousel__slide">
        <h3 class="carousel__name h2">Landing page</h3>
        <div class="carousel__info">
          <p class="carousel__text">Una landing page es una página web diseñada con el único objetivo de guiar a los usuarios hacia una acción específica, como registrarse, 
            comprar un producto o descargar un recurso. Se centra en la conversión y suele tener un diseño limpio y directo, con información clara y un llamado a la acción destacado.</p>
          <ul class="carousel__list">
            <li>Diseño adaptable a celular</li>
            <li>Llamado a la acción destacado</li>
            <li>Formulario o botón de contacto</li>
          </ul>
        </div>
        <div class="wire" aria-hidden="true"><i class="w-bar"></i><i class="w-line w-m"></i><i class="w-line w-s"></i><i class="w-cta"></i><i class="w-block"></i></div>
      </article>
      <article class="carousel__slide">
        <h3 class="carousel__name h2">Página corporativa</h3>
        <div class="carousel__info">
          <p class="carousel__text">Una página corporativa es el sitio que representa a la empresa y muestra su identidad, valores y servicios. Su objetivo principal no es vender directamente, 
            sino informar, posicionar la marca y generar credibilidad entre los usuarios.</p>
          <ul class="carousel__list">
            <li>Secciones de servicios y valores</li>
            <li>Apartado “Quiénes somos”</li>
            <li>Datos de contacto y ubicación</li>
          </ul>
        </div>
        <div class="wire" aria-hidden="true"><i class="w-bar"></i><i class="w-block"></i><div class="w-row"><i class="w-card"></i><i class="w-card"></i><i class="w-card"></i></div><i class="w-line w-l"></i><i class="w-line w-m"></i></div>
      </article>
      <article class="carousel__slide">
        <h3 class="carousel__name h2">Blog</h3>
        <div class="carousel__info">
          <p class="carousel__text">Un blog es una página donde se publican artículos de forma periódica para compartir conocimiento, atraer visitas y posicionar tu marca como experta en un tema.
            Es una forma excelente de expresar pensamientos y opiniones. 
          </p>
          <ul class="carousel__list">
            <li>Listado de artículos y categorías</li>
            <li>Página de lectura limpia</li>
            <li>Buscador y suscripción por correo</li>
          </ul>
        </div>
        <div class="wire" aria-hidden="true"><i class="w-bar"></i><div class="w-item"><i class="w-card"></i><div><i class="w-line w-l"></i><i class="w-line w-m"></i></div></div><div class="w-item"><i class="w-card"></i><div><i class="w-line w-l"></i><i class="w-line w-m"></i></div></div><div class="w-item"><i class="w-card"></i><div><i class="w-line w-l"></i><i class="w-line w-m"></i></div></div></div>
      </article>
      <article class="carousel__slide">
        <h3 class="carousel__name h2">Tienda en línea</h3>
        <div class="carousel__info">
          <p class="carousel__text">Una tienda en línea es una página donde puedes mostrar tu catálogo y vender productos por internet, con carrito de compras y métodos de pago. Funciona las 24 horas, desde cualquier lugar, y ofrece a los 
            compradores una experiencia cómoda, segura y rápida.
          </p>
          <ul class="carousel__list">
            <li>Catálogo con fotos y precios</li>
            <li>Carrito y proceso de compra</li>
            <li>Pagos en línea seguros</li>
          </ul>
        </div>
        <div class="wire" aria-hidden="true"><i class="w-bar"></i><div class="w-row"><i class="w-card"></i><i class="w-card"></i><i class="w-card"></i></div><div class="w-row"><i class="w-card"></i><i class="w-card"></i><i class="w-card"></i></div><i class="w-cta"></i></div>
      </article>
      <article class="carousel__slide">
        <h3 class="carousel__name h2">Portafolio</h3>
        <div class="carousel__info">
          <p class="carousel__text">Un portafolio es una página que reúne y presenta tus mejores trabajos (documentos, imágenes, videos, proyectos, presentaciones, etc.) para mostrar tu experiencia y atraer nuevos clientes o empleadores.
            Sirve como una carta de presentación ante tu público. 
          </p>
          <ul class="carousel__list">
            <li>Galería de trabajos destacados</li>
            <li>Sección sobre ti y tus habilidades</li>
            <li>Contacto directo</li>
          </ul>
        </div>
        <div class="wire" aria-hidden="true"><i class="w-bar"></i><div class="w-row w-row--2"><i class="w-card"></i><i class="w-card"></i><i class="w-card"></i><i class="w-card"></i></div></div>
      </article>
      <button class="carousel__arrow carousel__arrow--next" type="button" aria-label="Siguiente"></button>
      <div class="carousel__loading" aria-hidden="true">CARGANDO...
        <div class="carousel__track"><span class="carousel__fill"></span></div>
      </div>
    </div>
  </section>

  <!-- ===== CONTÁCTAME ===== -->
  <section class="contact" id="contacto">
    <h2 class="contact__title h1">
      <span class="contact__brace">{</span>
        <b class="glitch glitch--loop" data-text="Contáctame">Contáctame</b>
      <span class="contact__brace">}</span>
    </h2>
    <p class="contact__intro secundaria">¡No pierdas la oportunidad! Envíame un mensaje y trabajemos juntos.</p>
 
    <div class="contact__card">
      <div class="contact__bar">
        <span>// Formulario para proyectos</span>
        <span class="contact__online">ONLINE</span>
      </div>
 
      <form class="contact__form" id="contactForm" novalidate>
        <h3 class="contact__heading h3">¿Cuál es tu idea?</h3>
        <p class="contact__lead">Deja tu información y te respondo lo antes posible.</p>
 
        <div class="field">
          <label class="field__label" for="cNombre">&gt; Nombre</label>
          <input class="field__input" id="cNombre" name="nombre" type="text" placeholder="Tu nombre" autocomplete="name" aria-describedby="eNombre">
          <p class="field__error" id="eNombre" role="alert"></p>
        </div>
 
        <div class="field">
          <label class="field__label" for="cCorreo">&gt; Correo</label>
          <input class="field__input" id="cCorreo" name="correo" type="email" placeholder="tu@correo.com" autocomplete="email" aria-describedby="eCorreo">
          <p class="field__error" id="eCorreo" role="alert"></p>
        </div>
 
        <div class="field">
          <label class="field__label" for="cTipo">&gt; Tipo de proyecto</label>
          <select class="field__input" id="cTipo" name="tipo" required aria-describedby="eTipo">
            <option value="" disabled selected hidden>Selecciona una opción</option>
            <option>Landing page</option>
            <option>Página corporativa</option>
            <option>Blog</option>
            <option>Tienda en línea</option>
            <option>Portafolio</option>
            <option>Otro</option>
          </select>
          <p class="field__error" id="eTipo" role="alert"></p>
        </div>
 
        <div class="field">
          <label class="field__label" for="cPresupuesto">&gt; Presupuesto</label>
          <select class="field__input" id="cPresupuesto" name="presupuesto" required aria-describedby="ePresupuesto">
            <option value="" disabled selected hidden>Selecciona un rango</option>
            <option>Menos de $5,000 MXN</option>
            <option>$5,000 – $10,000 MXN</option>
            <option>$10,000 – $20,000 MXN</option>
            <option>Más de $20,000 MXN</option>
            <option>Aún no lo sé</option>
          </select>
          <p class="field__error" id="ePresupuesto" role="alert"></p>
        </div>
 
        <div class="field field--full">
          <label class="field__label" for="cHorario">&gt; Horario disponible para una cita</label>
          <select class="field__input" id="cHorario" name="horario" required aria-describedby="eHorario">
            <option value="" disabled selected hidden>Selecciona un horario</option>
            <option>Mañana (9:00 – 12:00)</option>
            <option>Tarde (12:00 – 17:00)</option>
            <option>Noche (17:00 – 20:00)</option>
            <option>Cualquier horario</option>
          </select>
          <p class="field__error" id="eHorario" role="alert"></p>
        </div>
 
        <div class="field field--full">
          <label class="field__label" for="cMensaje">&gt; Cuéntame sobre tu proyecto</label>
          <textarea class="field__input" id="cMensaje" name="mensaje" maxlength="500" placeholder="Escribe aquí..." aria-describedby="eMensaje"></textarea>
          <p class="field__error" id="eMensaje" role="alert"></p>
        </div>
        <p class="contact__count" aria-hidden="true">0/500</p>
 
        <button class="btn btn--secondary btn--block btn--upper contact__submit" type="submit">
  <span class="glitch glitch--hover" data-text="Enviar datos">Enviar datos</span>
</button>
        <p class="contact__status" role="status"></p>
      </form>
    </div>
  </section>
  
  <!-- ===== PIE DE PÁGINA ===== -->
  <footer class="footer">
    <div class="footer__inner">
 
      <div class="footer__brand">
        <p class="footer__logo hero">ABEL_IS<span>_AI</span></p>
        <p class="footer__about secundaria">Creo páginas web con ayuda de IA y supervisión profesional: más velocidad, mejor calidad y un costo accesible para tu negocio.</p>
      </div>
 
      <nav aria-label="Navegación del pie de página">
        <h2 class="footer__title h3">Navegación</h2>
        <ul class="footer__links">
          <li><a href="#inicio">Inicio</a></li>
          <li><a href="#sobre-mi">Sobre mí</a></li>
          <li><a href="#proyectos">Mis proyectos</a></li>
          <li><a href="#faq">Preguntas frecuentes</a></li>
          <li><a href="#contacto">Contáctame</a></li>
        </ul>
      </nav>
 
      <div>
        <h2 class="footer__title h3">Contacto</h2>
        <address class="footer__contact">
          <a href="mailto:aivargasrodriguez@gmail.com">aivargasrodriguez@gmail.com</a>
          <a href="https://wa.me/523322412775">33 2241 2775</a>
          <span>Guadalajara, Jalisco</span>
        </address>
        <div class="footer__social">
          <a href="#" target="_blank" rel="noopener" aria-label="Instagram"><img alt="Instagram" src="Imagenes/Instagram.png"></a>
          <a href="https://wa.me/523322412775" target="_blank" rel="noopener" aria-label="WhatsApp"><img alt="WhatsApp" src="Imagenes/WhatsApp.png"></a>
        </div>
      </div>
 
    </div>
 
    <div class="footer__legal">
      <small>© 2026 ABEL_IS_AI. Todos los derechos reservados.</small>
    </div>
  </footer>

<script type="module" src="JavaScript/Main.js"></script>

</body>
</html>
