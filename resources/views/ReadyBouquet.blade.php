@extends('layout.Mainpage')

@section('PageContent')
    <main class="container py-4 py-lg-5">
        <section aria-labelledby="bouquet-title">
            <header class="text-center mb-4">
                <p class="text-success-emphasis text-uppercase small fw-semibold mb-2">Florist favourites</p>
                <h1 class="display-5 fw-light text-success-emphasis mb-2" id="bouquet-title">Ready-made bouquets</h1>
                <p class="text-body-secondary mb-0">Browse an arrangement and find the perfect flowers.</p>
            </header>

            @if ($data->isEmpty())
                <div class="text-center border rounded-4 bg-light p-5">
                    <p class="fs-5 text-success-emphasis mb-2">No ready-made bouquets are available yet.</p>
                    <p class="text-body-secondary mb-0">Please check back soon.</p>
                </div>
            @else
                <div class="row g-3 g-lg-4">
                    @foreach ($data as $bouquet)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <article class="h-100 bouquet-option">
                                <img
                                    class="w-100"
                                    src="{{ asset('storage/' . $bouquet->image_path) }}"
                                    alt="{{ $bouquet->name }}"
                                    style="height: 20rem; object-fit: cover;"
                                >
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection