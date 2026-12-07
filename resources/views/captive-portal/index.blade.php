<div class="container min-vh-100 d-flex
    align-items-center justify-content-center">

    <div class="card border-0 shadow-sm" style="max-width: 420px; width: 100%;">

        <div class="card-body p-5 text-center">

            <h6 class="text-muted">
                Q RESIDENCE
            </h6>

            <h2 class="fw-bold mb-3">
                Welcome to your stay.
            </h2>

            <p class="text-muted mb-4">
                Connect to access our villa guest guide
                and discover everything you need
                during your stay.
            </p>

            <form method="POST" action="{{ route('captive-portal.connect', $wifi->id) }}">

                @csrf

                <div class="form-check text-start mb-4">

                    <input type="checkbox" class="form-check-input" name="accepted" id="accepted" value="1"
                        required>

                    <label class="form-check-label" for="accepted">

                        I agree to access the villa network.

                    </label>

                </div>

                <button type="submit" class="btn btn-dark w-100">

                    Connect & Continue

                </button>

            </form>

        </div>

    </div>

</div>
