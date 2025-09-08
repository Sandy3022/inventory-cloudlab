<div class="modal fade" id="delete-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="page-wrapper-new p-0">
                <div class="content p-5 px-3 text-center">
                    <span class="rounded-circle d-inline-flex p-2 bg-danger-transparent mb-2"><i
                            class="ti ti-trash fs-24 text-danger"></i></span>
                    <h4 class="fs-20 text-gray-9 fw-bold mb-2 mt-1">Delete Bank Details</h4>
                    <p class="text-gray-6 mb-0 fs-16">Are you sure you want to delete Bank Details?</p>
                    <div class="modal-footer-btn mt-3 d-flex justify-content-center">
                        <form action="{{ route('bank-profiling.destroy', $item->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="button" class="btn me-2 btn-secondary fs-13 fw-medium p-2 px-3 shadow-none"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary fs-13 fw-medium p-2 px-3">Yes Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
