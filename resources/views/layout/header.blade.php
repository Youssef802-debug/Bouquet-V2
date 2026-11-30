<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff3cd">
    <title>Petal &amp; Paper — A bouquet, your way</title>
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bouquet-option {
            transition: transform .2s ease;
        }

        .bouquet-option:hover,
        .bouquet-option:focus-visible {
            transform: translateY(-.25rem);
        }

        .bouquet-option:active {
            transform: scale(.99);
        }

        @media (prefers-reduced-motion: reduce) {
            .bouquet-option {
                transition: none;
            }
        }
    </style>
</head>


 <nav class="container d-flex align-items-center justify-content-between gap-3 py-2" aria-label="Main navigation">
                <a class="d-inline-flex align-items-center gap-2 text-decoration-none text-success-emphasis"
                    href="/">
                    <span
                        class="d-flex align-items-center justify-content-center border border-success-subtle rounded-circle p-1"
                        aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M12 20c0-5.3 1.6-9.2 5.8-12.5M12 20c.1-4.2-1.6-7.3-5.6-9.8M12 15.5c-1.5-3.1-1.4-6.2.1-9.3 2.6 2.2 3.4 5.3 2.1 8.8M8.8 13.2c-2.8-.8-4.5-2.6-5.1-5.4 3-.1 5.1 1.3 6.4 4.1M12 20h6"
                                stroke="currentColor" stroke-width="1.25" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span class="fs-6 fw-light">petal &amp; paper</span>
                </a>
                <span class="d-none d-md-inline text-body-secondary small">Thoughtful flowers, made simple</span>
            </nav>