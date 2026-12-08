{{-- Welcome popup: asks first-time visitors whether they are a new or existing
     business. Either answer just closes it. Shown once per
     browser session by resources/js/modules/business-modal.js. --}}
{{-- No close button, static backdrop and no Esc: it only closes when the
     visitor picks one of the two options. --}}
<div class="modal fade business-modal" id="businessModal" tabindex="-1" aria-labelledby="businessModalTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" data-business-modal>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <h2 class="business-modal__title" id="businessModalTitle">Are You A New Or Existing Business?</h2>
            <div class="business-modal__actions">
                <button type="button" class="btn btn-primary btn-lg" data-bs-dismiss="modal" data-business-choice="new">New Business</button>
                <button type="button" class="btn btn-outline-ink btn-lg" data-bs-dismiss="modal" data-business-choice="existing">Existing Business</button>
            </div>
        </div>
    </div>
</div>
