@extends('admin.layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Create Cemetery</h2>
    <form method="POST" action="{{ route('admin.cemeteries.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="county_id" class="form-label">County</label>
            <select name="county_id" id="county_id" class="form-control" >
                <option value="">Select County</option>
                @foreach ($counties as $county)
                    <option value="{{ $county->id }}">{{ $county->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Cemetery Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

			   <div class="mb-4">
			<label class="form-label">Short Description</label>
			<textarea id="short_description" name="short_description" class="form-control @error('short_description') is-invalid @enderror" rows="2">{{ old('short_description') }}</textarea>
			@error('short_description')
				<div class="invalid-feedback">{{ $message }}</div>
			@enderror
		</div>

		<div class="mb-4">
			<label class="form-label">Description</label>
			<textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description') }}</textarea>
			@error('description')
				<div class="invalid-feedback">{{ $message }}</div>
			@enderror
		</div>

        <hr>
		<div class="mb-3">
    <label for="csv_file" class="form-label">Import People CSV</label>
    <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" placeholder="">
</div>
        <h5>People Records</h5>
        <div id="people-container">
              <div class="person-row row g-2 mb-2 align-items-end">
                
                <div class="col-auto">
                  <label class="form-label">Surname</label>
                  <input name="people_data[0][surname]" class="form-control" placeholder="Surname" >
                </div>
				  <div class="col-auto">
                  <label class="form-label">Name</label>
                  <input name="people_data[0][name]" type="text" class="form-control" placeholder="Name" >
                </div>
                <div class="col-lg-1">
                  <label class="form-label">Age</label>
                  <input name="people_data[0][age]" type="number" class="form-control" placeholder="Age" min="1">
                </div>
                <div class="col-auto">
                  <label class="form-label">Birth Year</label>
                  <input name="people_data[0][birth_year]" type="number" class="form-control" placeholder="Birth Year" min="1">
                </div>
                <div class="col-auto">
                  <label class="form-label">Death Year</label>
                  <input name="people_data[0][death_year]" type="number" class="form-control" placeholder="Death Year" min="1">
                </div>
                <div class="col-auto">
                  <label class="form-label">Burial Year</label>
                  <input name="people_data[0][burial_year]" type="number" class="form-control" placeholder="Burial Year" min="1">
                </div>
                 <div class="col-auto">
                <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0">Upload Images</label>
                <small class="text-muted ms-2">
                  (Supported formats: PNG, JPG, JPEG | Recommended dimensions: 411 x 642 px)
                  
                </small>
            </div>
                 <input type="file" name="people_data[0][images][]" class="form-control" multiple accept="image/*">
                 </div>   
                <div class="col-auto">
                  <button type="button" class="btn btn-outline-danger remove-btn" style="background-color: red">×</button>
                </div>
              </div>
            </div>

        <button type="button" class="btn btn-secondary my-2" id="add-person">+ Add Person</button>

        <div>
            <button class="btn btn-primary mt-3" type="submit">Create Cemetery</button>
            <a href="{{url('admin/cemeteries')}}?{{ http_build_query(request()->query()) }}" class="btn text-white mt-3" style="background-color: rgb(47, 47, 122)"><- Back</a>
        </div>
    </form>
</div>

<script>
    let personIndex = 1;
    document.getElementById('add-person').addEventListener('click', function () {
        const container = document.getElementById('people-container');
        const row = document.createElement('div');
        row.className = 'person-row row g-2 mb-2 align-items-end';
        row.innerHTML = `
            
      <div class="col-auto">
        <input name="people_data[${personIndex}][surname]" class="form-control" placeholder="Surname" >
      </div>
	  <div class="col-auto">
        <input name="people_data[${personIndex}][name]" class="form-control" placeholder="Name" >
      </div>
      <div class="col-lg-1">
        <input name="people_data[${personIndex}][age]" type="number" class="form-control" placeholder="Age">
      </div>
      <div class="col-auto">
        <input name="people_data[${personIndex}][birth_year]" type="number" class="form-control" placeholder="Birth Year">
      </div>
      <div class="col-auto">
        <input name="people_data[${personIndex}][death_year]" type="number" class="form-control" placeholder="Death Year">
      </div>
      <div class="col-auto">
        <input name="people_data[${personIndex}][burial_year]" type="number" class="form-control" placeholder="Burial Year">
      </div>
      <div class="col-auto">
        <input name="people_data[${personIndex}][images][]" type="file" class="form-control" >
      </div>
      <div class="col-auto">
        <button type="button" class="btn btn-outline-danger remove-btn" style="background-color: red">×</button>
      </div>
        `;
        container.appendChild(row);
        personIndex++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-btn')) {
            e.target.closest('.person-row').remove();
        }
    });
</script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#short_description'))
        .catch(error => console.error(error));

    ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => console.error(error));

    // Existing JS for people section remains the same...
</script>

@endsection
