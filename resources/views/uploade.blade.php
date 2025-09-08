<form action="{{ route('import-converter') }}" method="POST" enctype="multipart/form-data">
    @csrf
<div class="row filter-row">
    

    <div class="col-sm-6 col-md-3">
        <label class="focus-label">CSV File</label>

        <div class="form-group ">
            <input type="file" name="file" required class="form-control floating">
        </div>
    </div>
   
    <div class="col-sm-6 col-md-2">
        <label class=""></label>
        <button class="btn btn-danger btn-block"> Upload SOA </button>
    </div>
</div>
</form>