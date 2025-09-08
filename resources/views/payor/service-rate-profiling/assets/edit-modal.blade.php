<div class="modal fade" id="edit-modal-{{ $item->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="page-title">
                    <h4>Edit Rate</h4>
                </div>
                <button type="button" class="close bg-danger text-white fs-16" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('service-rate-profiling.update', $item->id) }}" method="POST">
                @csrf @method('PATCH')
                  <div class="modal-body new-employee-field">
                    <div class="mb-3">
                        <label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>

                        <select name="clinic_id" required class="form-control">
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ $clinic->id == $item->clinic_id ? 'selected' : ''}}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Device Type<span class="text-danger ms-1">*</span></label>

                        <select name="device_type" required class="form-control">
                            <option value="">--select device type--</option>
                            <option value="ABPM" {{ "ABPM" == $item->device_type ? 'selected' : ''}}>ABPM</option>
                            <option value="HOLTER" {{ "HOLTER" == $item->device_type ? 'selected' : ''}}>HOLTER</option>
                            <option value="SPIROMETER" {{ "SPIROMETER" == $item->device_type ? 'selected' : ''}}>SPIROMETER</option>
                            <option value="ANKLE BRANCHIAL INDEX" {{ "ANKLE BRANCHIAL INDEX" == $item->device_type ? 'selected' : ''}}>ANKLE BRANCHIAL INDEX</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cash Rate<span class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="Cash Rate" required name="cash_rate" value="{{ $item->cash_rate }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cash Rate with Senior Citizen<span
                                class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="Cash Rate with Senior Citizen" required
                            name="cash_rate_senior" value="{{ $item->cash_rate_senior }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">HMO Rate<span class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="HMO Rate" required name="hmo_rate" value="{{ $item->hmo_rate }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">HMO Rate with Senior Citizen<span
                                class="text-danger ms-1">*</span></label>
                        <input type="number" class="form-control" placeholder="HMO Rate  with Senior Citizen" required
                            name="hmo_rate_senior" value="{{ $item->hmo_rate_senior }}">
                    </div>

                      <div class="mb-3">
                        <label class="form-label">Others<span
                                class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Others" required
                            name="others" value="{{ $item->others }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Effectivity Date<span
                                class="text-danger ms-1">*</span></label>
                        <input type="date" class="form-control" placeholder="Effectivity Date" required
                            name="effectivity_date" value="{{ $item->effectivity_date }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn me-2 btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Edit Rate</button>
                </div>
            </form>
        </div>
    </div>
</div>
