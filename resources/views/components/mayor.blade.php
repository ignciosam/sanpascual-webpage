<section class="mayor-card" aria-labelledby="mayor-heading">
    <div class="mayor-card__watermark" aria-hidden="true">
        <x-seal-mark class="mayor-card__watermark-seal" />
    </div>

    <div class="mayor-card__portrait-wrap">
        <figure class="mayor-card__portrait">
            <x-media-placeholder
                icon="person"
                label="Official portrait of the Municipal Mayor will be published here"
                class="mayor-card__placeholder"
            />
        </figure>
        <span class="mayor-card__portrait-note">
            <i class="bi bi-camera" aria-hidden="true"></i>
            Official portrait placeholder
        </span>
    </div>

    <div class="mayor-card__body">
        <span class="eyebrow">Message from the Mayor</span>
        <h2 id="mayor-heading">A message from our Municipal Mayor</h2>

        <div class="mayor-card__message">
            <i class="bi bi-quote mayor-card__quote-icon" aria-hidden="true"></i>
            <p>{{ $mayor['message'] }}</p>
        </div>

        <div class="mayor-card__footer">
            <div class="mayor-card__identity">
                <strong>{{ $mayor['name'] }}</strong>
                <span>{{ $mayor['position'] }}</span>
                <small>{{ $mayor['office'] }}</small>
            </div>

            <div class="mayor-card__seal">
                <span class="mayor-card__seal-image">
                    <x-seal-mark label="Municipal seal placeholder" />
                </span>
                <span class="mayor-card__seal-copy">
                    <strong>Official seal</strong>
                    <small>Placeholder</small>
                </span>
            </div>
        </div>
    </div>
</section>
