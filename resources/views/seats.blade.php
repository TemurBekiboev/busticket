<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AvtoTicket – Выбор мест</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f6f9fc;
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background: #fff;
      border-bottom: 1px solid #e6e6e6;
    }
    .navbar-left {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .navbar-left img {
      height: 28px;
    }

    .title {
      font-size: 32px;
      font-weight: bold;
      margin: 40px;
    }

    .trip-info {
      margin: 0 40px;
      color: #555;
      font-size: 14px;
    }

    /* Seat area */
    .seat-box {
      width: 100%;
      background: #fff;
      margin: 30px auto;
      padding: 40px;
      border-radius: 12px;
      border: 1px solid #e2e2e2;
    }

    .seat-grid {
      display: grid;
      grid-template-columns: repeat(13, auto);
      gap: 2px;
      justify-content: center;
    }

    .seat {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 14px;
      cursor: pointer;
      user-select: none;
      border: 2px solid transparent;
    }

    .free { background: #33c36f; color: white; }
    .reserved { background: #ffb357; color: white; }
    .busy { background: #9aa3ac; color: white; }
    .selected { background: #0094ff !important; }

    /* Legend */
    .legend {
      display: flex;
      gap: 25px;
      margin: 20px auto;
      width: 80%;
    }
    .legend-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 14px;
      color: #444;
    }
    .legend-color {
      width: 14px;
      height: 14px;
      border-radius: 3px;
    }

    /* Bottom bar */
    .bottom-bar {
      background: #fff;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      border-top: 1px solid #e6e6e6;
    }

    .next-btn {
      padding: 16px 40px;
      background: #3ab7ff;
      border: none;
      border-radius: 10px;
      color: white;
      cursor: pointer;
      font-size: 18px;
    }
    .seat-item {
    position: relative;
    width: 80px;      /* your seat icon size */
    height: 80px;
    display: inline-block;
}
.seat-item img {
    width: 100%;
    height: 100%;
    display: block;
}
    .seat-number {
    position: absolute;
    top: 50%;
    left: 55%;
    transform: translate(-50%, -55%);

    font-size: 15px;
    font-weight: 700;
    color: white;
    
}

  </style>
</head>
<body>
  <div class="navbar">
    <div class="navbar-left">
      <img src="https://upload.wikimedia.org/wikipedia/commons/3/3f/Bus-logo.png" alt="" />
      <span>Вернуться к списку рейсов</span>
    </div>
  </div>
  <div class="container">
  <div class="title">Выберите места</div>
  <div class="trip-info">7 декабря 2025, Время в пути - 12 ч. 15 мин.</div>

  <div class="seat-box">
    <div class="seat-grid container" id="seats">
      <div class="row">
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
        <div class="col">
          <div class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
          </div>
        </div>
      </div>
        
         {{-- <a class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">2</span>
        </a>
         <a class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">3</span>
        </a>
         <a class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">4</span>
        </a>
         <a class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
        </a>
         <a class="seat-item">
            <img src="{{asset('images/green seat.png')}}" alt="Схема мест" />
            <span class="seat-number">1</span>
        </a> --}}
    </div>

  </div>

  <div class="legend">
    <div class="legend-item"><div class="legend-color" style="background:#ffb357"></div> Резерв</div>
    <div class="legend-item"><div class="legend-color" style="background:#9aa3ac"></div> Занято</div>
    <div class="legend-item"><div class="legend-color" style="background:#33c36f"></div> Свободно</div>
    <div class="legend-item"><div class="legend-color" style="background:#0094ff"></div> Выбрано</div>
  </div>

  <div class="bottom-bar">
    <div>Цена за 1 билет: <b>59000 сум</b></div>
    <button class="next-btn">Далее</button>
  </div>
  </div>

  {{-- <script>
    const seatContainer = document.getElementById("seats");

    // Same seat numbers
    const seats = [
      47,45,41,37,33,29,25,21,17,13,
      48,46,42,38,34,30,26,22,18,14,
      51,50,44,40,36,32,28,20,16,12,
      49,43,39,35,31,27,19,15,11,7,
      5,1,6,2,8,4,3
    ];

    const reserved = [4,3];
    const busy = [5,1,9,7,11,8,14,18,10,6,12];

    seats.forEach(num => {
      const div = document.createElement("div");
      div.className = "seat free";
      if (reserved.includes(num)) div.className = "seat reserved";
      if (busy.includes(num)) div.className = "seat busy";
      div.textContent = num;
      div.onclick = () => {
        if (!div.classList.contains("free")) return;
        div.classList.toggle("selected");
      };
      seatContainer.appendChild(div);
    });
  </script> --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
