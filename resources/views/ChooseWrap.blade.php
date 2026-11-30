@extends('layout.Mainpage')

@section('PageContent')
    <div class="d-flex flex-column min-vh-100">
        <main class="container py-4 py-lg-5 flex-grow-1">
            <section aria-labelledby="wrap-title">
                <p class="text-success-emphasis text-uppercase small fw-semibold mb-2">Add the finishing touch</p>
                <h1 class="display-5 fw-light text-success-emphasis mb-2" id="wrap-title">Choose your wrap</h1>
                <p class="text-body-secondary mb-4">Choose a wrap for your bouquet.</p>

                <form data-wrap-selection action="{{ route('wrap.store') }}" method="POST" class="mb-4">
                    @csrf
                    <fieldset class="border-0 p-0 m-0">
                        <legend class="visually-hidden">Available wraps</legend>
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 g-lg-4">
                            @foreach ($wrap as $wraps)
                                <div class="col">
                                    <label class="d-block h-100">
                                        <input
                                            class="visually-hidden flower-choice-input"
                                            type="radio"
                                            name="wrap_id"
                                            value="{{ $wraps->id }}"
                                            required
                                            data-wrap-input
                                        >
                                        <span class="d-block flower-option-card wrap-option-card ratio ratio-4x3">
                                            <img
                                                class="object-fit-contain"
                                                src="{{ asset('storage/' . $wraps->image_path) }}"
                                                alt="{{ $wraps->name }}"
                                            >
                                        </span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </fieldset>

                    <div
                        class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mt-4">
                        <div>
                            <p class="small fw-semibold text-success-emphasis mb-1" id="wrap-count" aria-live="polite">
                                0 of 1 wrap selected
                            </p>
                            <p class="small text-body-secondary mb-0" id="wrap-selection-status" aria-live="polite">
                                Select a wrap to continue.
                            </p>
                        </div>
                        <button class="btn btn-success rounded-pill px-4 py-3" id="choose-bouquet" type="submit" disabled>
                            Finish your bouquet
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
@endsection