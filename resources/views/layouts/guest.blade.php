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
                /* ========================================
           PREVIEW MODE - SCROLLING
        ======================================== */

                html,
                body {
                    width: 100%;

                    height: auto !important;
                    min-height: 100%;

                    overflow-y: auto !important;
                    overflow-x: hidden !important;

                    touch-action: pan-y;

                    -webkit-overflow-scrolling: touch;

                    overscroll-behavior-x: none;
                }


                /* ========================================
           DISABLE INTERACTIVE ELEMENTS
        ======================================== */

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


                /* ========================================
           HIDE FLOATING WIFI BUTTON
        ======================================== */

                #floatingWifiConnect {
                    display: none !important;
                }
            </style>


            <script>
                (function() {

                    'use strict';


                    /**
                     * Prevent interaction without
                     * interrupting mobile scrolling.
                     */
                    function preventInteraction(event) {

                        event.preventDefault();

                        event.stopImmediatePropagation();

                    }


                    /**
                     * Disable click interaction.
                     */
                    document.addEventListener(
                        'click',
                        preventInteraction,
                        true
                    );


                    /**
                     * Disable double click.
                     */
                    document.addEventListener(
                        'dblclick',
                        preventInteraction,
                        true
                    );


                    /**
                     * Disable form submission.
                     */
                    document.addEventListener(
                        'submit',
                        preventInteraction,
                        true
                    );


                    /**
                     * Disable context menu.
                     */
                    document.addEventListener(
                        'contextmenu',
                        preventInteraction,
                        true
                    );


                    /**
                     * Disable keyboard activation.
                     * Keep keyboard scrolling available.
                     */
                    document.addEventListener(
                        'keydown',
                        function(event) {

                            if (
                                event.key === 'Enter' ||
                                event.key === 'Tab'
                            ) {

                                preventInteraction(event);

                            }

                        },
                        true
                    );


                    /**
                     * Remove interactive elements
                     * from keyboard tab navigation.
                     */
                    document.querySelectorAll(
                        'a, button, input, textarea, select, [tabindex]'
                    ).forEach(function(element) {

                        element.setAttribute('tabindex', '-1');

                    });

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
