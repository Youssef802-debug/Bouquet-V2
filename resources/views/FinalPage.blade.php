@extends('layout.Mainpage')

@section('PageContent')
    <main class="container py-4 py-lg-5">
        <section aria-labelledby="bouquet-title">
            <header class="text-center mb-4">
                <p class="text-success-emphasis text-uppercase small fw-semibold mb-2">Made just for you</p>
                <h1 class="display-5 fw-light text-success-emphasis mb-2" id="bouquet-title">Your bouquet</h1>
                <p class="text-body-secondary mb-0">Your flowers, arranged in your chosen wrap.</p>
            </header>

            <figure class="mb-0">
                <div
                    class="bouquet-preview bouquet-flowers--{{ $bouquet->flowers->count() }} mx-auto"
                    role="img"
                    aria-label="A bouquet of selected flowers wrapped in {{ $bouquet->wrap->name }}"
                >
                    <img
                        class="bouquet-wrap-layer"
                        src="{{ asset('storage/' . $bouquet->wrap->image_path) }}"
                        alt=""
                    >
                    @foreach ($bouquet->flowers as $flower)
                        <img
                            class="bouquet-flower-layer bouquet-flower-layer--{{ $loop->index }}"
                            src="{{ asset('storage/' . $flower->image_path) }}"
                            alt=""
                        >
                    @endforeach
                </div>
                <figcaption class="text-center mt-3">
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-3">
                        <button
                            class="btn btn-success rounded-pill d-inline-flex align-items-center gap-2 px-4 py-2 shadow-sm"
                            type="button"
                            aria-label="Share this bouquet"
                            data-share-bouquet
                            data-share-url="{{ route('bouquet.share', $bouquet->share_token) }}"
                        >
                            <svg
                                aria-hidden="true"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <circle cx="18" cy="5" r="3"></circle>
                                <circle cx="6" cy="12" r="3"></circle>
                                <circle cx="18" cy="19" r="3"></circle>
                                <path d="m8.7 10.7 6.6-4.4m-6.6 7 6.6 4.4"></path>
                            </svg>
                            <span>Share</span>
                        </button>
                        <span class="small text-success-emphasis" data-share-status aria-live="polite"></span>
                    </div>
                    <ul class="list-unstyled d-flex flex-wrap justify-content-center gap-2 mb-0">
                        @foreach ($bouquet->flowers as $flower)
                            <li class="small text-body-secondary border rounded-pill px-3 py-1">
                                {{ $flower->name }}
                            </li>
                        @endforeach
                    </ul>
                </figcaption>
            </figure>
        </section>
    </main>
@endsection