  <link rel="stylesheet" href="{{ asset('guest-guide/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('guest-guide/guide.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet">

  <style>
      .contact-working-shift {
          font-size: 12px;
          line-height: 1.6;
          margin-top: 3px;
      }

      .working-days {
          opacity: 0.7;
      }

      .shift-pill.on-leave {
          background: #fff4db;
          color: #956b15;
      }

      .shift-pill.unavailable {
          background: #fdebea;
          color: #b42318;
      }

      .shift-pill.inactive {
          background: #f1f1f1;
          color: #777;
      }

      .shift-pill.off-duty {
          background: #f1f1f1;
          color: #777;
      }
  </style>
  <script>
      window.VILLA_GUIDE_DATA = {{ \Illuminate\Support\Js::from($data) }};

      window.VILLA_GUIDE_ROUTES = {
          contacts: {{ \Illuminate\Support\Js::from(route('guest-guide.contacts')) }}
      };
  </script>
  <script src="{{ asset('guest-guide/jquery.min.js') }}"></script>
  <script src="{{ asset('guest-guide/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('guest-guide/guide.js') }}"></script>
  @stack('scripts')
