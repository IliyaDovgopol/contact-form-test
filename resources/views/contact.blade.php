<!doctype html>
<html lang="uk">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @vite(['resources/css/app.css','resources/js/app.js'])
  <title>Надіслати резюме</title>
</head>
<body class="page-bg">

  <div class="overlay">
    <div class="modal">
      <button class="modal__close" aria-label="Закрити" type="button">×</button>

      <h1 class="modal__title">Надіслати резюме</h1>

      {{-- Vue form mounts here --}}
      <div id="contact-form-root" class="form-root"></div>
    </div>
  </div>

  <script>
    // просто закрытие модалки по крестику (локально)
    document.addEventListener('click', (e) => {
      if (e.target.closest('.modal__close')) {
        document.querySelector('.overlay')?.classList.toggle('overlay--hidden');
      }
    });
  </script>
</body>
</html>
