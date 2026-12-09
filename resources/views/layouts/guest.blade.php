<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1a453b">
    <meta name="description"
        content="Your digital villa guest guide: Wi-Fi, villa team, meals, safety and helpful information.">
    <title>
        @yield('title')
    </title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('includes.guest.script')
</head>

<body>
    @include('includes.guest.svg-file')

    @include('includes.guest.header')

    <main id="home" class="site-container container-fluid">
        @yield('contents')


        @if (request()->boolean('preview'))
            <style>
                /* ==============================
           PREVIEW MODE
        ============================== */

                html {
                    touch-action: pan-y;
                }

                a,
                button,
                input,
                textarea,
                select,
                label,
                summary,
                [role="button"],
                [onclick] {
                    pointer-events: none !important;
                    cursor: default !important;
                }

                #floatingWifiConnect {
                    display: none !important;
                }
            </style>

            <script>
                (function() {

                    'use strict';

                    /**
                     * Disable click interaction.
                     */
                    document.addEventListener(
                        'click',
                        function(event) {

                            event.preventDefault();

                            event.stopImmediatePropagation();

                        },
                        true
                    );

                    /**
                     * Disable double click.
                     */
                    document.addEventListener(
                        'dblclick',
                        function(event) {

                            event.preventDefault();

                            event.stopImmediatePropagation();

                        },
                        true
                    );

                    /**
                     * Disable form submission.
                     */
                    document.addEventListener(
                        'submit',
                        function(event) {

                            event.preventDefault();

                            event.stopImmediatePropagation();

                        },
                        true
                    );

                    /**
                     * Disable context menu.
                     */
                    document.addEventListener(
                        'contextmenu',
                        function(event) {

                            event.preventDefault();

                        },
                        true
                    );

                    /**
                     * Disable keyboard activation,
                     * but allow scrolling with keyboard.
                     */
                    document.addEventListener(
                        'keydown',
                        function(event) {

                            if (
                                event.key === 'Enter' ||
                                event.key === 'Tab'
                            ) {

                                event.preventDefault();

                                event.stopImmediatePropagation();

                            }

                        },
                        true
                    );

                })();
            </script>
        @endif

    </main>

    @include('includes.guest.footer')

    {{-- @include('includes.guest.floating-wifi')

    <form id="wifiConnectForm" method="GET" class="d-none">
        <input type="hidden" name="accepted" value="1">
    </form> --}}
</body>

</html>
