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


  <link rel="stylesheet" href="assets/css/estilo.css">
</head>

<body>
  <header class="encabezado fixed-top">
    <nav class="navbar navbar-light bg-light">
      <div class="container-fluid d-flex align-items-center">
        <img id="logoODA" src="assets/img/logoODA.png" alt="" style="height: 40px;">
        <form class="d-flex flex-grow-1 mx-3">
          <input class="form-control barrabusqueda" type="search" placeholder="Buscar" aria-label="Search">
          <button class="btn btn-warning ms-2" type="submit">

            <i id="iconobusqueda" class="fi fi-br-search"></i>




          </button>
        </form>


        <a href="#"><i class="bi bi-cart-fill imagen-carrito"></i></a>
        <a href="#"><i class="bi bi-person-circle imagen-usuario"></i></a>

      </div>
    </nav>
  </header>

  <main class="d-flex contenedordashboard">
    
    <div class="dashboard flex-shrink-0 p-3">
      <span class="titulod">Menú</span>
      <hr>
      <ul class="nav nav-pills flex-column mb-auto">
        <li>
          <a href="index.html" class="mi-enlace">
            <i class="iconos-menu fi-sr-home icon-flaticon"></i>Inicio
          </a>
        </li>
        <li>
          <a href="#" class="mi-enlace">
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
      
<section id="productos" class="py-5 text-center container">
  <div class="row py-lg-5">
    <div class="col-lg-6 col-md-8 mx-auto">
      <h2 class="fw-light">Productos</h2>
    </div>
  </div>

  <div class="container-fluid mt-4">
    <div class="row g-4 justify-content-center">

    
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/bag1.jpeg"
               class="card-img-top"
               alt="Bolso clásico"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Bolso Clásico</h5>
            <p class="card-text">Elegancia atemporal para cualquier ocasión.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,200</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-heart"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/bag2.jpeg"
               class="card-img-top"
               alt="Mochila urbana"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Urbana</h5>
            <p class="card-text">Práctica y moderna para tu día a día.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$950</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-heart"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/bag3.jpeg"
               class="card-img-top"
               alt="Bolso bandolera"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Bolso Bandolera</h5>
            <p class="card-text">Cómodo y compacto para tus salidas rápidas.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$830</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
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
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,480</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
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
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$720</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-heart"></i>
            </button>
          </div>
        </div>
      </div>


      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/bag6.jpeg"
               class="card-img-top"
               alt="Bolso de viaje"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Bolso de Viaje</h5>
            <p class="card-text">Amplio y ligero, perfecto para escapadas.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,050</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-heart"></i>
            </button>
          </div>
        </div>
      </div>


        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila1.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 1"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 1</h5>
            <p class="card-text">Diseño clásico para uso diario.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$850</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

     
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila2.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 2"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 2</h5>
            <p class="card-text">Con múltiples compartimentos.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$920</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

  
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila3.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 3"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 3</h5>
            <p class="card-text">Perfecta para la universidad.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,100</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>


      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila5.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 5"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 5</h5>
            <p class="card-text">Resistente al agua, ideal para el gym.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$780</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

  
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila6.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 6"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 6</h5>
            <p class="card-text">Amplio compartimento principal.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,150</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila7.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 6"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 7</h5>
            <p class="card-text">Amplio compartimento principal.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,150</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

     


      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila8.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 8"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 8</h5>
            <p class="card-text">Ideal para escapadas de fin de semana.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,250</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

   
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila9.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 9"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 9</h5>
            <p class="card-text">Con soporte ergonómico para espalda.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,100</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>


      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila10.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 10"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 10</h5>
            <p class="card-text">Compacta con múltiples bolsillos.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$880</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila11.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 11"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 11</h5>
            <p class="card-text">Estilo juvenil y resistente.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$760</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>

 
      <div class="col-lg-3 col-md-4 col-sm-6 col-12">
        <div class="producto card h-100">
          <img src="assets/img/Bolsos mochilas/mochila12.jpeg"
               class="card-img-top"
               alt="Mochila Modelo 12"
               style="max-width: 100%; height: auto;">
          <div class="card-body">
            <h5 class="card-title">Mochila Modelo 12</h5>
            <p class="card-text">Con puerto USB integrado.</p>
            <div class="d-flex justify-content-between align-items-center">
            </div>
          </div>
          <span class="precio h5 mb-0">C$1,300</span>
          <div class="card-footer d-flex justify-content-between bg-light">
            <button class="btn btn-primary btn-sm">Añadir al carrito</button>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
          </div>
        </div>
      </div>


       <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre1.jpeg"
           class="card-img-top"
           alt="Manos Libres 1"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 1</h5>
        <p class="card-text">Auricular Bluetooth compacto y ligero.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 450</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre2.jpeg"
           class="card-img-top"
           alt="Manos Libres 2"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 2</h5>
        <p class="card-text">Con micrófono integrado y gran autonomía.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 530</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre3.jpeg"
           class="card-img-top"
           alt="Manos Libres 3"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 3</h5>
        <p class="card-text">Resistente al sudor, ideal para deportistas.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 610</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre4.jpeg"
           class="card-img-top"
           alt="Manos Libres 4"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 4</h5>
        <p class="card-text">Con cancelación activa de ruido.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 780</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre5.jpeg"
           class="card-img-top"
           alt="Manos Libres 5"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 5</h5>
        <p class="card-text">Batería de larga duración y carga rápida.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 670</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre6.jpeg"
           class="card-img-top"
           alt="Manos Libres 6"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 6</h5>
        <p class="card-text">Diseño ergonómico y ajuste seguro.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 590</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>


  <div class="col-lg-3 col-md-4 col-sm-6 col-12">
    <div class="producto card h-100">
      <img src="assets/img/Bolsos mochilas/manolibre7.jpeg"
           class="card-img-top"
           alt="Manos Libres 7"
           style="max-width: 100%; height: auto;">
      <div class="card-body">
        <h5 class="card-title">Manos Libres 7</h5>
        <p class="card-text">Con estuche de carga y conexión multipunto.</p>
        <div class="d-flex justify-content-between align-items-center">
        </div>
      </div>
      <span class="precio h5 mb-0">C$ 820</span>
      <div class="card-footer d-flex justify-content-between bg-light">
        <button class="btn btn-primary btn-sm">Añadir al carrito</button>
        <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-heart"></i></button>
      </div>
    </div>
  </div>

    </div>
  </div>
</section>





    </div>
  </main>



  <footer class="bg-footer text-dark pt-5 pb-3">
    <div class="container">
      <div class="row">
        <div class="col col-lg-4">
          <h3>Oda a la moda</h3>
          <p>+15,000 envíos de experiencia en fragancias y accesorios</p>
          <p>¡Descubre la magia en nuestra tienda!</p>
        </div>
        <div class="col">
          <h4>Menú</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none text-dark">Inicio</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Servicios</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Productos</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Contacto</a></li>
          </ul>
        </div>
        <div class="col">
          <h4>Contacto</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none text-dark">Teléfono</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Email</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Ubicación</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Formulario</a></li>
          </ul>
        </div>
        <div class="col">
          <h4>Categorías</h4>
          <ul class="list-unstyled">
            <li><a href="#" class="text-decoration-none text-dark">Relojería</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Bolsos</a></li>
            <li><a href="#" class="text-decoration-none text-dark">Hogar</a></li>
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
      <p class="text-center text-dark">© 2025 Oda a la moda. Todos los derechos reservados.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>