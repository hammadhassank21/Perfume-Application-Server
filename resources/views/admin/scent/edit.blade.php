@extends('admin.layouts.main')


@section('section')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <h3 class="page-title">{{ $title ?? '' }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.scent.management') }}">
                                    Scent Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.scent.management') }}" class="btn btn-primary btn-rounded">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card customShadow">
                        <form action="{{ route('admin.scent.update', $scent->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name', $scent->name) }}"
                                            class="form-control" required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label>Brand Name</label>
                                        <input type="text" name="brand_name"
                                            value="{{ old('brand_name', $scent->brand_name) }}" class="form-control"
                                            required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label>Release Date</label>
                                        <input type="date" name="release_date"
                                            value="{{ old('release_date', $scent->release_date) }}" class="form-control"
                                            required>
                                    </div>


                                    @foreach (['winter', 'summer', 'autumn', 'spring'] as $season)
                                        @php
                                            $value = old($season, $scent->$season);
                                        @endphp
                                        <div class="col-lg-3 form-group">
                                            <label>{{ ucfirst($season) }} (1 - 100%)</label>
                                            <input type="number" name="{{ $season }}" min="1" max="100"
                                                value="{{ $value }}" class="form-control" required
                                                placeholder="Enter percentage">
                                        </div>
                                    @endforeach




                                    <div class="col-lg-12 form-group">
                                        <label for="image">Images</label>
                                        <input type="file" name="images[]" class="form-control" accept="image/*"
                                            multiple>

                                        <div id="image_preview_container">
                                            <!-- Check if there are existing images -->
                                            @if ($scent->metas->where('parent', 'images')->isNotEmpty())
                                                <div class="image-preview-container">
                                                    @foreach ($scent->metas->where('parent', 'images') as $image)
                                                        <div class="image-preview">
                                                            <img src="{{ asset('scents/' . $image->value) }}"
                                                                alt="Image" class="img-thumbnail" width="100">
                                                            <!-- Add hidden input with image id -->
                                                            <input type="hidden" name="existing_image_ids[]"
                                                                value="{{ $image->id }}">
                                                            <!-- Option to remove image -->
                                                            <button type="button"
                                                                class="btn btn-danger remove_image_button">Remove</button>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p>No images uploaded.</p>
                                            @endif
                                        </div>
                                    </div>


                                    <div class="col-lg-12 form-group">
                                        <label>Select Notes</label>
                                        <div class="row">
                                            @foreach ($notes as $note)
                                                <div class="col-md-3">
                                                    <label>
                                                        <input type="checkbox" name="notes[]" value="{{ $note->name }}"
                                                            {{ in_array($note->name, old('notes', $scent->metas->where('parent', 'notes')->pluck('value')->toArray())) ? 'checked' : '' }}>
                                                        {{ $note->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>



                                    <div class="col-lg-12 form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" class="form-control" rows="4" style="height:200px"
                                            placeholder="Please enter description...">{{ $scent->description }}</textarea>
                                    </div>









                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <input type="submit" class="btn btn-primary btn-rounded" value="Update">
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->



    <script>
        // Handle removal of existing images
        document.querySelectorAll('.remove_image_button').forEach(function(button) {
            button.addEventListener('click', function() {
                var imagePreview = this.parentElement; // The div containing the image and the button

                // Find the hidden input holding the image ID and mark it for removal
                var imageId = imagePreview.querySelector('input[name="existing_image_ids[]"]').value;

                // Create a hidden input to mark the image for deletion
                var removeInput = document.createElement('input');
                removeInput.type = 'hidden';
                removeInput.name = 'removed_image_ids[]'; // Name for the deleted images
                removeInput.value = imageId;

                // Append the hidden input to the form
                imagePreview.appendChild(removeInput);

                // Hide the image preview visually (but it will still be included in the form for deletion)
                imagePreview.style.display = 'none';
            });
        });
    </script>
@endsection
