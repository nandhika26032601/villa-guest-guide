  <link rel="stylesheet" href="{{ asset('guest-guide/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('guest-guide/guide.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet">
  <script>
      window.VILLA_GUIDE_CONFIG = {{ \Illuminate\Support\Js::from($guide) }};
  </script>
  <script src="{{ asset('guest-guide/jquery.min.js') }}"></script>
  <script src="{{ asset('guest-guide/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('guest-guide/guide.js') }}"></script>
  @stack('scripts')
