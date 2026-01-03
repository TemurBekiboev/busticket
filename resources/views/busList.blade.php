<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AvtoTicket – Выберите рейс</title>

    <!-- BOOTSTRAP -->
    <link href="{{ asset('css/bus.css')}}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
   
</head>
<style>
    
</style>
<body>

<!-- HEADER (reuse your header here) -->
<div class="header d-flex justify-content-between align-items-center bg-white shadow-sm rounded p-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <img src="{{asset('images/logo.jpg')}}" width="180">
    </div>

    <ul class="nav gap-3 d-none d-md-flex"> 
        <li class="nav-item"><a class="nav-link" href="#">О нас</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Вопрос / Ответ</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Восстановление билетов</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Русский</a></li>
    </ul>
</div>


<div class="container">

    <!-- Back -->
    <a href="/" class="text-decoration-none d-flex mb-3 border border-1 rounded" style="width:220px; font-size:.875rem; padding:12px 20px; text-align:center; font-weight:500; color:#333;">
        <i class="bi bi-arrow-left"></i>
        <span style="margin-left:5px">Вернуться на главную</span>
    </a>


    <!-- Filters row -->
    <div class="row g-2 mb-4 search-container">
        <div class="col-md-3">
      <input type="text" class="form-control" placeholder="Город Ташкент, Ташкент">
    </div>
    <div class="col-md-3">
      <input type="text" class="form-control" placeholder="Бухарская область, Гиждуван">
    </div>
    <div class="col-md-3">
      <input type="date" class="form-control" placeholder="2025-12-03">
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100 search-btn">Начать поиск</button>
    </div>
    </div>


    <!-- Title -->
    <h2 class="fw-bold mb-3">Выберите рейс</h2>


    <!-- Date Tabs -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <div class="date-tab">2 декабря <br>14 рейс</div>
        <div class="date-tab active">3 декабря <br>15 рейс</div>
        <div class="date-tab">4 декабря <br>15 рейс</div>
        <div class="date-tab">5 декабря <br>15 рейс</div>
        <div class="date-tab">6 декабря <br>15 рейс</div>
    </div>


    <!-- Table -->
    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered route-table">
            <thead>
                <tr>
                    <th>Отправление</th>
                    <th>Прибытие</th>
                    <th>Название рейса</th>
                    <th>Мест</th>
                    <th>Тариф(сум)</th>
                    <th>Модель автобуса</th>
                </tr>
            </thead>

            <tbody>
                {{-- @foreach($routes as $r)
                <tr>
                    <td>{{ $r->departure_time }}<br><small>{{ $r->departure_date }}</small></td>
                    <td>{{ $r->arrival_time }}<br><small>{{ $r->arrival_date }}</small></td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->seats }}</td>
                    <td>{{ number_format($r->price, 0, '.', ' ') }}</td>
                    <td>{{ $r->bus_model }}</td>
                </tr>
                @endforeach --}}

                  
                <tr>
                    <td>08:00<br><small>2025-12-03</small></td>
                    <td>15:30<br><small>2025-12-03</small></td>
                    <td>Ташкент - Бухара (55)515-05-05</td>
                    <td>44</td>
                    <td> 165000 </td>
                    <td>AllComfort YUTONG 51 NEW</td>
                </tr>
                <tr>
                    <td>08:00<br><small>2025-12-03</small></td>
                    <td>15:30<br><small>2025-12-03</small></td>
                    <td>Ташкент - Бухара (55)515-05-05</td>
                    <td>44</td>
                    <td> 165000 </td>
                    <td>AllComfort YUTONG 51 NEW</td>
                </tr>
                <tr>
                    <td>08:00<br><small>2025-12-03</small></td>
                    <td>15:30<br><small>2025-12-03</small></td>
                    <td>Ташкент - Бухара (55)515-05-05</td>
                    <td>44</td>
                    <td> 165000 </td>
                    <td>AllComfort YUTONG 51 NEW</td>
                </tr>
                <tr>
                    <td>08:00<br><small>2025-12-03</small></td>
                    <td>15:30<br><small>2025-12-03</small></td>
                    <td>Ташкент - Бухара (55)515-05-05</td>
                    <td>44</td>
                    <td> 165000 </td>
                    <td>AllComfort YUTONG 51 NEW</td>
                </tr>
                <tr>
                    <td>08:00<br><small>2025-12-03</small></td>
                    <td>15:30<br><small>2025-12-03</small></td>
                    <td>Ташкент - Бухара (55)515-05-05</td>
                    <td>44</td>
                    <td> 165000 </td>
                    <td>AllComfort YUTONG 51 NEW</td>
                </tr>
                {{-- @endforeach --}}
            </tbody>

        </table>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
