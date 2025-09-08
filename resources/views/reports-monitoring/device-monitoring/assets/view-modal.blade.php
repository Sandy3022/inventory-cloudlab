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
                        <label class="form-label">Clinic Name<span class="text-danger ms-1">*</span></label>

                        <select name="clinic_id" required class="form-control" disabled>
                            <option value="">--select clinic--</option>
                            @foreach ($clinics as $clinic)
                                <option value="{{ $clinic->id }}" {{ $clinic->id == $item->clinic_id ? 'selected' : ''}}>{{ $clinic->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Branch Name<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Branch Name" required
                            name="branch_name" value="{{ $item->branch_name }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Address" name="address" value="{{ $item->address }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Share<span class="text-danger ms-1">*</span></label>
                        <input type="text" class="form-control" placeholder="Share" name="share" value="{{ $item->share }}%" disabled>
                    </div>

						</div>
					</form>
				</div>
			</div>
		</div>
