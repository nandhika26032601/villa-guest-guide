  <link rel="stylesheet" href="{{ asset('guest-guide/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('guest-guide/guide.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="shortcut icon" href="{{ url('') }}/assets/media/logos/aerobupq.png">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
      rel="stylesheet">

  <style>
      :root {
          --bottom-nav-height: 70px;
          --floating-wifi-gap: 15px;
      }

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

      .wifi-network+.wifi-network {
          margin-top: 20px;
          padding-top: 20px;
          border-top: 1px solid rgba(128, 128, 128, 0.15);
      }

      .wifi-password,
      .wifi-field strong {
          overflow-wrap: anywhere;
          min-width: 0;
      }

      .wifi-network button:disabled {
          opacity: 0.5;
          cursor: not-allowed;
      }

      .beverage-list {
          display: flex;
          flex-direction: column;
          gap: 14px;
          margin-top: 22px;
      }

      /* .beverage-item {
          display: flex;
          align-items: center;
          gap: 14px;
          padding: 14px 16px;
          background: #f8faf9;
          border: 1px solid #edf1ee;
          border-radius: 16px;
          transition: all .2s ease;
      } */

      .beverage-item:hover {
          background: #eff7f3;
          border-color: #dcebe2;
      }

      .meal-item:hover {
          background: #faf7ee;
          border-color: #f3ebd7;
      }

      .beverage-icon {
          width: 44px;
          height: 44px;
          flex-shrink: 0;
          display: flex;
          align-items: center;
          justify-content: center;
          background: #e6f3ec;
          border-radius: 12px;
          font-size: 22px;
      }

      .beverage-info {
          min-width: 0;
      }

      .beverage-info strong {
          display: block;
          font-weight: 600;
          font-size: 14px;
          margin-bottom: 4px;
      }

      .beverage-info small {
          display: block;
          font-size: 12px;
          line-height: 1.6;
          color: #6b7280;
      }

      .icon {
          width: 20px;
          height: 20px;
          fill: none;
          stroke: currentColor;
          stroke-width: 1.8;
          stroke-linecap: round;
          stroke-linejoin: round;
      }

      .food-service-item {
          display: flex;
          align-items: flex-start;
          gap: 14px;
          padding: 16px 0;
          border-bottom: 1px solid rgba(128, 128, 128, 0.15);
      }

      .food-service-item:last-child {
          border-bottom: 0;
      }

      .food-service-icon {
          display: flex;
          align-items: center;
          justify-content: center;
          width: 44px;
          height: 44px;
          flex: 0 0 44px;
          border-radius: 14px;
          background: #edf5ef;
          color: #527d62;
      }

      .food-service-content {
          flex: 1;
          min-width: 0;
      }

      .food-service-heading {
          display: flex;
          align-items: center;
          justify-content: space-between;
          flex-wrap: wrap;
          gap: 8px;
      }

      .food-service-heading strong {
          font-size: 14px;
          font-weight: 600;
      }

      .food-service-time {
          font-size: 12px;
          font-weight: 500;
          padding: 5px 10px;
          border-radius: 20px;
          background: #f3f5f4;
          color: #52705d;
          white-space: nowrap;
      }

      .food-service-content p {
          margin: 5px 0 0;
          font-size: 13px;
          line-height: 1.6;
      }

      .beverage-list:not(:empty) {
          margin-top: 16px;
          padding-top: 4px;
          border-top: 1px solid rgba(128, 128, 128, 0.15);
      }

      .beverage-item {
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          padding: 12px 0;
          border-bottom: 1px solid rgba(128, 128, 128, 0.12);
      }

      .beverage-item:last-child {
          border-bottom: none;
          padding-bottom: 0;
      }

      .beverage-item .meal-info {
          flex: 1;
          min-width: 0;
      }

      .beverage-item .meal-time {
          flex-shrink: 0;
          white-space: nowrap;
      }

      /* Floating Button */
      .floating-wifi-btn {
          position: fixed;
          right: 24px;
          bottom: calc(24px + env(safe-area-inset-bottom, 0px));
          z-index: 1050;

          display: inline-flex;
          align-items: center;
          justify-content: center;
          gap: 10px;

          padding: 14px 22px;
          border: none;
          border-radius: 50px;

          background: #1a453b;
          color: #ffffff;

          font-family: inherit;
          font-size: 14px;
          font-weight: 600;

          box-shadow: 0 8px 25px rgba(26, 69, 59, 0.25);

          cursor: pointer;
          transition: all 0.25s ease;
      }

      .floating-wifi-btn:hover {
          background: #12372e;
          transform: translateY(-3px);
          color: #ffffff;
      }

      .floating-wifi-btn:active {
          transform: scale(0.96);
      }

      .floating-wifi-icon {
          display: flex;
          align-items: center;
          justify-content: center;
      }

      .floating-wifi-icon .icon {
          width: 22px;
          height: 22px;
          stroke: currentColor;
      }

      /* Tablet & iPad */
      @media (max-width: 1366px) {
          .floating-wifi-btn {
              right: 20px;
              bottom: calc(var(--bottom-nav-height) + var(--floating-wifi-gap) + env(safe-area-inset-bottom, 0px));
          }
      }

      /* Smartphone */
      @media (max-width: 575.98px) {
          .floating-wifi-btn {
              right: 16px;
              padding: 12px 18px;
              font-size: 13px;
          }

          .floating-wifi-icon .icon {
              width: 20px;
              height: 20px;
          }
      }

      /* End Floating Button */
  </style>
  <script>
      window.VILLA_GUIDE_DATA = {{ \Illuminate\Support\Js::from($data) }};

      window.VILLA_GUIDE_ROUTES = {
          contacts: {{ \Illuminate\Support\Js::from(route('guest-guide.contacts')) }}
      };
  </script>
  <script>
      window.WIFI_CONNECT_URL =
          {{ \Illuminate\Support\Js::from(
              route('captive-portal.connect', [
                  'id' => '__ID__',
              ]),
          ) }};
  </script>
  <script src="{{ asset('guest-guide/jquery.min.js') }}"></script>
  <script src="{{ asset('guest-guide/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('guest-guide/guide.js') }}"></script>
  @if (request()->boolean('preview'))
      <style>
          html,
          body {
              width: 100%;
              height: auto !important;
              min-height: 100%;
              overflow-y: auto !important;
              overflow-x: hidden !important;
              touch-action: pan-y;
              -webkit-overflow-scrolling: touch;
          }

          #floatingWifiConnect {
              display: none !important;
          }
      </style>
  @endif
  @stack('scripts')
