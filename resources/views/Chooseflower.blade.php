@extends('layout.Mainpage')

@section('PageContent')

    <body>
        <div class="bg-warning-subtle d-flex flex-column">

            <main class="container py-4 py-lg-5 flex-grow-1">
                <section aria-labelledby="flower-title">
                    <p class="text-success-emphasis text-uppercase small fw-semibold mb-2">Start with a bloom</p>
                    <h1 class="display-5 fw-light text-success-emphasis mb-2" id="flower-title">Choose your flower</h1>
                    <p class="text-body-secondary mb-4">Choose up to five flowers to make your bouquet your own.</p>

                    <form data-flower-selection data-max-selections="5" action="{{ route('wrap') }}" method="POST">
                        @csrf
                        <fieldset class="border-0 p-0 m-0">
                            <legend class="visually-hidden">Available flowers</legend>
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 g-lg-4">

                                {{-- THE CARD --}}
                                @foreach ($data as $flower)
                                    <div class="col">
                                        <label class="d-block h-100">
                                            <input class="visually-hidden flower-choice-input" type="checkbox"
                                                name="flowers[]" value="{{ $flower->id }}" data-flower-input>
                                            <span
                                                class="flower-option-card card h-100 border rounded-4 shadow-sm overflow-hidden">
                                                <span class="ratio ratio-4x3 bg-warning-subtle">
                                                    <img class="object-fit-contain"
                                                        src="{{ asset('storage/' . $flower->image_path) }}"
                                                        alt="A close-up of a rose bloom">
                                                </span>
                                                <span class="card-body text-center">
                                                    <span class="d-block fs-5 fw-semibold text-success-emphasis mb-2">
                                                        {{ $flower->name }}
                                                    </span>
                                                    <span class="d-block small text-body-secondary">
                                                        {{ $flower->meaning }}
                                                    </span>
                                                </span>
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                                {{-- THE CARD  --}}
                            </div>
                        </fieldset>

                        <div
                            class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mt-4">
                            <div>
                                <p class="small fw-semibold text-success-emphasis mb-1" id="flower-count"
                                    aria-live="polite">
                                    0 of 5 flowers selected
                                </p>
                                <p class="small text-body-secondary mb-0" id="flower-selection-status" aria-live="polite">
                                    Select at least one flower to continue.
                                </p>
                            </div>
                            <button class="btn btn-success rounded-pill px-4 py-3" id="choose-wrap" type="submit" disabled>
                                Choose the wrap
                                <span class="ms-2" aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </section>
            </main>

            <footer class="container py-3 text-center text-body-secondary small">
                <span class="text-success-emphasis" aria-hidden="true">✿</span>
                A thoughtful way to send a little happiness
            </footer>
        </div>

    </body>
@endsection
