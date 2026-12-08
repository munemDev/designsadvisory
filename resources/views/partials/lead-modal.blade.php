<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <p class="eyebrow mb-1">Talk to a designer</p>
                    <h2 class="h3 mb-0" id="leadModalTitle" data-modal-title>Discuss your project</h2>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4">
                <x-lead-form type="discuss" prefix="lm-" submit="Send request" compact />
            </div>
        </div>
    </div>
</div>
