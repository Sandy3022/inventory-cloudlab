<div class="modal fade" id="view-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>View Branch Information</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="#">
                <div class="modal-body new-employee-field">
                    <div class="mb-3">
                    <label class="form-label">Payor Type<span class="text-danger ms-1">*</span></label>

                    <select name="type" required class="form-control" disabled>
                        <option value="">--select payor type--</option>
                        <option value="HMO" {{ 'HMO' == $item->type ? 'selected' : '' }}>HMO</option>
                        <option value="Corporate" {{ 'Corporate' == $item->type ? 'selected' : '' }}>Corporate</option>
                        <option value="Cash" {{ 'Cash' == $item->type ? 'selected' : '' }}>Cash</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">payor Name<span class="text-danger ms-1">*</span></label>
                    <input type="text" class="form-control" placeholder="payor Name" disabled
                        value="{{ $item->payor }}" name="payor">
                </div>
                </div>
            </form>

        </div>
    </div>
</div>
