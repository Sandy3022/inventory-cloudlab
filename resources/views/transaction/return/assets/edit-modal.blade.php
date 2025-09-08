<div class="modal fade" id="edit-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Branch</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('payor-profiling.update', $item->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body new-employee-field">

                     <div class="mb-3">
                        <label class="form-label">Payor Type<span class="text-danger ms-1">*</span></label>
                        <select name="type" required class="form-control">
                            <option value="">--select payor type--</option>
                                <option value="HMO" {{ 'HMO' == $item->type ? 'selected' : ''}}>HMO</option>
                                <option value="Corporate" {{ 'Corporate' == $item->type ? 'selected' : ''}}>Corporate</option>
                                <option value="Cash" {{ 'Cash' == $item->type ? 'selected' : ''}}>Cash</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">payor Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="payor Name" required value="{{ $item->payor }}"
                            name="payor">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Edit Payor</button>
                </div>
            </form>
        </div>
    </div>
</div>
