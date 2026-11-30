@extends('layout.Mainpage')



@section("PageContent")
<body>
    <div class="bg-warning-subtle">
        

        <main class="container py-3 py-lg-4">
            <section class="row align-items-center g-4" aria-labelledby="welcome-title">
                <div class="col-12 col-lg-6">
                    <p class="text-success-emphasis text-uppercase small fw-semibold mb-3">A little joy, gathered</p>
                    <h1 class="display-2 fw-light text-success-emphasis mb-4" id="welcome-title">
                        Flowers for the moments that matter.
                    </h1>
                    <p class="lead fs-4 text-body-secondary mb-0">
                        A birthday, a thank you, or just because. Find a thoughtful bunch that says exactly what you
                        feel.
                    </p>
                </div>
                <div class="col-8 col-sm-6 col-lg-4 mx-auto">
                    <img class="img-fluid rounded-pill shadow-sm"
                        src="https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&amp;fit=crop&amp;w=1000&amp;q=85"
                        alt="A soft, sunlit arrangement of fresh flowers" fetchpriority="high">
                </div>
            </section>

            <section class="row g-3 g-lg-4 mt-3 mt-lg-4" aria-label="Choose your bouquet">
             
                <div class="col-12 col-md-6">
                    <a class="bouquet-option btn btn-light border rounded-4 shadow-sm p-4 w-100 h-100 text-start d-flex flex-column justify-content-between"
                        href="{{ route('flowers.show') }}">
                        <span
                            class="d-flex align-items-center justify-content-between text-success-emphasis text-uppercase small fw-semibold">
                            Make it personal
                            <span
                                class="d-inline-flex align-items-center justify-content-center border border-success-subtle rounded-circle p-2"
                                aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </span>
                        <span class="d-block mt-4">
                            <span class="d-block fs-2 fw-light text-success-emphasis mb-2">Create your bouquet</span>
                            <span class="d-block text-body-secondary">Choose the blooms, colours, and little
                                details.</span>
                        </span>
                    </a>
                </div>
                
                <div class="col-12 col-md-6">
                    <a class="bouquet-option btn btn-light border rounded-4 shadow-sm p-4 w-100 h-100 text-start d-flex flex-column justify-content-between"
                        href="{{route('ready.show')}}">
                        <span
                            class="d-flex align-items-center justify-content-between text-success-emphasis text-uppercase small fw-semibold">
                            Lovely, already picked
                            <span
                                class="d-inline-flex align-items-center justify-content-center border border-success-subtle rounded-circle p-2"
                                aria-hidden="true">
                                <svg width="18" height="18" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </span>
                        <span class="d-block mt-4">
                            <span class="d-block fs-2 fw-light text-success-emphasis mb-2">Use a ready-made one</span>
                            <span class="d-block text-body-secondary">Browse our florist-favourite arrangements.</span>
                        </span>
                    </a>
                </div>
            </section>
        </main>

        <footer class="container py-3 text-center text-body-secondary small">
            <span class="text-success-emphasis" aria-hidden="true">✿</span>
            A thoughtful way to send a little happiness
        </footer>
    </div>
</body>
@endsection
