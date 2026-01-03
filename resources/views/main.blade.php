<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>AvtoTicket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
<div class="overlay"></div>

{{-- <div class="header d-flex justify-content-between align-items-center bg-white shadow-sm rounded">
  <div class="d-flex align-items-center gap-2">
    <img src="{{asset('images/logo.jpg')}}" width="200">
    <h4 class="m-0">AvtoTicket</h4>
  </div>
  <ul class="nav gap-3">
    <li class="nav-item"><a class="nav-link" href="#">О нас</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Вопрос / Ответ</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Восстановление билетов</a></li>
    <li class="nav-item"><a class="nav-link" href="#">Русский</a></li>
  </ul>
</div> --}}

<div class="header d-flex justify-content-between align-items-center bg-white shadow-sm rounded px-3">
    
    <div class="d-flex align-items-center gap-2">
        <img src="{{asset('images/logo.jpg')}}" width="200">
        <h4 class="m-0">AvtoTicket</h4>
    </div>

    <!-- Desktop Menu -->
    <ul class="nav gap-3 d-none d-md-flex">
        <li class="nav-item"><a class="nav-link" href="#">О нас</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Вопрос / Ответ</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Восстановление билетов</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Русский</a></li>
    </ul>

    <!-- Hamburger Button (Mobile) -->
    <div class="hamburger d-md-none" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

<!-- Mobile Menu -->
<div class="mobile-menu bg-white shadow-sm rounded" id="mobileMenu">
    <a href="#">О нас</a>
    <a href="#">Вопрос / Ответ</a>
    <a href="#">Восстановление билетов</a>
    <a href="#">Русский</a>
</div>

<div class="container text-center" style="position:relative; z-index:10; margin-top:120px;">
  <h1 class="fw-bold">Ежедневные рейсы автобусов по Узбекистану</h1>
  <p class="mt-3">Мы предлагаем популярные маршруты по всем областям. Самарканд, Джиззах, Бухара</p>

  <div class="row justify-content-center mt-5 g-3 search-container">
    <div class="col-md-3">
      <button class="my_form_btn form-control"><p class="my_form_btn_p">Откуда</p></button>
    </div>
    <div class="col-md-3">
      <input type="text" class="form-control" placeholder="Куда">
    </div>
    <div class="col-md-3">
      <input type="date" class="form-control">
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100 search-btn">Начать поиск</button>
    </div>
  </div>

  <div class="row mt-5 g-4">
    <div class="col-md-4">
      <div class="footer-box">
        <h5 class="fw-bold">Как купить билет?</h5>
        <p class="mt-2">Мы подготовили для вас несколько полезных видео-уроков</p>
        <button class="btn btn-outline-primary">Посмотреть видео-уроки</button>
      </div>
    </div>

    <div class="col-md-4">
      <div class="footer-box">
        <h5 class="fw-bold">Восстановление билетов</h5>
        <p class="mt-2">Потеряли билет? Можно восстановить прямо на сайте!</p>
        <button class="btn btn-outline-primary">Восстановление билетов</button>
      </div>
    </div>

    <div class="col-md-4">
      <div class="footer-box">
        <h5 class="fw-bold">+ (998) 71 207 87 00</h5>
        <p class="mt-2">Возникла проблема? Свяжитесь с техподдержкой 8:00-20:00</p>
        <button class="btn btn-outline-primary">Позвонить</button>
      </div>
    </div>
  </div>
</div>

</body>

<script src="{{ asset('js/index.js') }}"></script>
</html>
