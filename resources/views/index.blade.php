<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ODA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
  <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-rounded/css/uicons-bold-rounded.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Quicksand:wght@300..700&display=swap" rel="stylesheet">


  <link rel="stylesheet" href="assets/css/estilo.css">
</head>

<body>
  <header class="encabezado fixed-top">
    <nav class="navbar navbar-light bg-light">
      <div class="container-fluid d-flex align-items-center">
        <img id="logoODA" src="assets/img/logoODA.png" alt="" style="height: 40px;">
        <form class="d-flex flex-grow-1 mx-3">
          <input class="form-control barrabusqueda" type="search" placeholder="Buscar" aria-label="Search">
          <button class="btn ms-2" type="submit">

            <i id="iconobusqueda" class="fi fi-br-search"></i>

          </button>
        </form>


        <a href="#"><i class="bi bi-cart-fill imagen-carrito"></i></a>
        <div class="dropdown">

          <div class="dropdown">
            <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle imagen-usuario" style="font-size: 40px;"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 250px;">
              <form>
                <div class="mb-3">
                  <label for="emailDropdown" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" placeholder="ejemplo@gmail.com">
                </div>
                <div class="mb-3">
                  <label for="passwordDropdown" class="form-label">Password</label>
                  <input type="password" class="form-control" id="password">
                  <div id="passwordHelpBlock" class="form-text">
                    8-20 caracteres, letras y números, sin espacios ni símbolos.
                  </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Iniciar sesión</button>
              </form>
            </div>
          </div>



        </div>


        



      </div>
    </nav>
  </header>

  <main class="d-flex contenedordashboard">
    <div class="dashboard flex-shrink-0 p-3">
      <span class="titulod">Menú</span>
      <hr>
      <ul class="nav nav-pills flex-column mb-auto">
        <li>
          <a href="#" class="mi-enlace">
            <i class="iconos-menu fi-sr-home icon-flaticon"></i>Inicio
          </a>
        </li>
        <li>
          <a href="productos.html" class="mi-enlace">
            <i class="iconos-menu fi-sr-store-alt icon-flaticon"></i>Productos
          </a>
        </li>
        <li>
          <a href="#" class="mi-enlace">
            <i class="iconos-menu fi-sr-heart icon-flaticon"></i>Favoritos
          </a>
        </li>
        <li>
          <a href="#" class="mi-enlace">
            <i class="iconos-menu fi-sr-shopping-bag icon-flaticon"></i>Mis pedidos
          </a>
        </li>
        <li>
          <a href="#" class="mi-enlace">
            <i class="iconos-menu fi-sr-interrogation icon-flaticon"></i>Ayuda
          </a>
        </li>
      </ul>


    </div>

    <div class="flex-grow-1 p-4">


      <section class="hero-1 d-flex align-items-center justify-content-center text-white min-vh-100">
  <div class=" container text-center">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <img id="imageninicio"  src="assets/img/logoODA.png" alt="">
            <h1 class="display-4 fw-bold mb-3 parrafo-blanco">Oda a la Moda</h1>
            <p class="lead mb-4 parrafo-blanco">Descubre lo último en ropa, accesorios y estilo de vida. Todo lo que amas, en un solo
              lugar.</p>

          </div>
        </div>
    </div>
    </section>
<section class="container mt-4">
        <h2 class="categori fw-bold mb-3">Categorías</h2>
        <div class="row g-3">
          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="card py-5">
              <img src="assets/img/Cat_Relojería.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Relojería</h5>
                <p class="card-text">Descubre la diversidad de modelos disponibles.</p>
                <a href="#" class="btn">Haz clíck aquí</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="card py-5">
              <img src="assets/img/Cat_Bolsos_Mochilas.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Bolsos/Mochilas</h5>
                <p class="card-text">Tenemos +10 modelos disponibles para ti.</p>
                <a href="categoria-bolso.html" class="btn">Haz clíck aquí</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="card py-5">
              <img src="assets/img/Cat_AlHogar.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Artículos del hogar</h5>
                <p class="card-text">Encontrarás diversos recursos para embellecer tu hogar.</p>
                <a href="#" class="btn">Haz clíck aquí</a>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-12">
            <div class="card py-5">
              <img src="assets/img/perfume1.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Perfumeria</h5>
                <p class="card-text">Encontrarás diversos recursos para el mejor olor.</p>
                <a href="#" class="btn">Haz clíck aquí</a>
              </div>
            </div>
          </div>
        </div>
      </section>



     <section class="container mt-5">

      <h2 class="categori fw-bold mb-3">Nuevos productos</h2>
  
  <div class="row g-4">
    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
      <div class="producto card h-100">
        <img src="assets/img/Bolsos mochilas/bag3.jpeg"
             class="card-img-top"
             alt="Bolso bandolera"
             style="max-width: 100%; height: auto;">
        <div class="card-body">
          <h5 class="card-title">Bolso Bandolera</h5>
          <p class="card-text">Cómodo y compacto para tus salidas rápidas.</p>
        </div>
        <span class="precio h5 mb-0">C$830</span>
        <div class="card-footer d-flex justify-content-between bg-light">
          <button class="btn btn-sm">Añadir al carrito</button>
          <button class="btn btn-sm">
            <i class="bi bi-heart"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
      <div class="producto card h-100">
        <img src="assets/img/Bolsos mochilas/bag4.jpeg"
             class="card-img-top"
             alt="Bolso de cuero"
             style="max-width: 100%; height: auto;">
        <div class="card-body">
          <h5 class="card-title">Bolso de Cuero</h5>
          <p class="card-text">Material premium con acabado artesanal.</p>
        </div>
        <span class="precio h5 mb-0">C$1,480</span>
        <div class="card-footer d-flex justify-content-between bg-light">
          <button class="btn btn-sm">Añadir al carrito</button>
          <button class="btn btn-sm">
            <i class="bi bi-heart"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
      <div class="producto card h-100">
        <img src="assets/img/Bolsos mochilas/bag5.jpeg"
             class="card-img-top"
             alt="Bolso deportivo"
             style="max-width: 100%; height: auto;">
        <div class="card-body">
          <h5 class="card-title">Bolso Deportivo</h5>
          <p class="card-text">Resistente al agua, ideal para el gym.</p>
        </div>
        <span class="precio h5 mb-0">C$720</span>
        <div class="card-footer d-flex justify-content-between bg-light">
          <button class="btn btn-sm">Añadir al carrito</button>
          <button class="btn btn-sm">
            <i class="bi bi-heart"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>


     
      <section class="container mt-5">
  
          <h2 class="fw-bold mb-3">¿Por qué elegirnos?</h2>
        <div class="row text-center">
          <div class="col-md-4 mb-4">
            <i class="bi bi-truck fs-1 text-success"></i>
            <h5 class="my-2 título-negro">Envíos a todo el país</h5>
            <p>Recibe tus compras rápido y seguro donde estés.</p>
          </div>
          <div class="col-md-4 mb-4">
            <i class="bi bi-shield-check fs-1 text-success"></i>
            <h5 class="my-2 título-negro">Compra segura</h5>
            <p>Procesos protegidos, pago fácil y sin riesgos.</p>
          </div>
          <div class="col-md-4 mb-4">
            <i class="bi bi-arrow-repeat fs-1 text-success"></i>
            <h5 class="my-2 título-negro">Devoluciones fáciles</h5>
            <p>Garantía de satisfacción o te devolvemos tu dinero.</p>
          </div>
        </div>
      </section>

      <section class="container mt-5 mb-5">
        <h2 class="fw-bold mb-3">¿Cómo comprar?</h2>
        <div class="row g-4">
          <div class="col-md-4 text-center">
            <div class="p-4 border rounded">
              <i class="bi bi-search fs-1 text-warning"></i>
              <h5 class="mt-2 título-negro">1. Busca</h5>
              <p>Explora nuestro catálogo y elige tus productos favoritos.</p>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="p-4 border rounded">
              <i class="bi bi-cart-check fs-1 text-warning"></i>
              <h5 class="mt-2 título-negro">2. Compra</h5>
              <p>Agrega al carrito y confirma tu compra de forma segura.</p>
            </div>
          </div>
          <div class="col-md-4 text-center">
            <div class="p-4 border rounded">
              <i class="bi bi-box-seam fs-1 text-warning"></i>
              <h5 class="mt-2 título-negro">3. Recibe</h5>
              <p>¡Listo! Recibirás tus productos en la puerta de tu casa.</p>
            </div>
          </div>
        </div>
      </section>


      <section class="py-5 text-center bg-div rounded">
        <div class="container">
          <h2 class="fw-bold mb-3">¿Listo para renovar tu estilo?</h2>
          <p class="mb-4">
            Únete hoy y recibe un <span class="badge bg-badge">15% Dto.</span> en tu primera compra.
          </p>
          <a href="#" class="btn btn-lg">Comenzar ahora</a>
        </div>
      </section>
    </div>

   



  </main>



  <footer class="bg-footer  pt-5 pb-3">
    <div class="container">
      <div class="row">
        <div class="col col-lg-4">
          <h3>Oda a la moda</h3>
          <p class="text-footer">+15,000 envíos de experiencia en fragancias y accesorios</p>
          <p class="text-footer">¡Descubre la magia en nuestra tienda!</p>
        </div>
        <div class="col">
          <h4>Menú</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none  text-footer ">Inicio</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Productos</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Favoritos</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Mis pedidos</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Ayuda</a></li>
          </ul>
        </div>
        <div class="col">
          <h4>Contacto</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none  text-footer">Teléfono</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Email</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Ubicación</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Formulario</a></li>
          </ul>
        </div>
        <div class="col">
          <h4>Categorías</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none  text-footer">Relojería</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Bolsos/Mochilas</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Artículos del hogar</a></li>
            <li><a href="#" class="text-decoration-none  text-footer">Perfumería</a></li>
          </ul>
        </div>
        <div class="col col-lg-3">
          <h4>Redes sociales</h4>
          <a href="https://www.instagram.com/odaalamoda/" class="text-decoration-none text-dark"><i
              class="bi bi-instagram fs-2 me-3"></i></a>
          <a href="https://www.facebook.com/ODAALAMODA.ShoppingOnline" class="text-decoration-none text-dark"><i
              class="bi bi-facebook fs-2 me-3"></i></a>
          <a href="https://www.tiktok.com/@odaalamodanic" class="text-decoration-none text-dark"><i
              class="bi bi-tiktok fs-2 me-3"></i></a>
          <a href="https://api.whatsapp.com/send?phone=50581858795" class="text-decoration-none text-dark"><i
              class="bi bi-whatsapp fs-2 me-3"></i></a>
        </div>
      </div>
      <hr>
      <p class="text-center">© 2025 Oda a la moda. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>