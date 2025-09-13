<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Course</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h1>Create Course</h1>

    <!-- Form -->
    <form id="course-form">
        @csrf
        <input type="text" name="title" class="form-control mb-2" placeholder="Course Title" required>
        <textarea name="description" class="form-control mb-2" placeholder="Course Description"></textarea>
        <input type="text" name="category" class="form-control mb-3" placeholder="Category">

        <h3>Modules</h3>
        <div id="modules-container"></div>
        <button type="button" class="btn btn-primary my-2" id="add-module">Add Module</button>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Save</button>
            <button type="button" class="btn btn-secondary" id="cancel-course">Cancel</button>
        </div>
    </form>

    <!-- Live Preview -->
    <h2 class="mt-5">Preview</h2>
    <div id="course-preview"></div>
</div>

<script>
let moduleIndex = 0;

// Add Module
$('#add-module').click(function() {
    moduleIndex++;
    let html = `
    <div class="card mb-3 module" data-module="${moduleIndex}">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Module ${moduleIndex}</span>
            <button type="button" class="btn btn-sm btn-danger remove-module">Remove Module</button>
        </div>
        <div class="card-body">
            <input type="text" name="modules[${moduleIndex}][title]" class="form-control mb-2" placeholder="Module Title" required>
            <textarea name="modules[${moduleIndex}][description]" class="form-control mb-2" placeholder="Module Description"></textarea>
            <div class="contents-container"></div>
            <button type="button" class="btn btn-secondary btn-sm add-content">Add Content</button>
        </div>
    </div>`;
    $('#modules-container').append(html);
});

// Remove Module
$(document).on('click', '.remove-module', function() {
    $(this).closest('.module').remove();
});

// Add Content
$(document).on('click', '.add-content', function() {
    let moduleDiv = $(this).closest('.module');
    let mIndex = moduleDiv.data('module');
    let contentIndex = moduleDiv.find('.content').length;

    let html = `
    <div class="card card-body mb-2 content">
        <div class="d-flex justify-content-between align-items-center">
            <strong>Content</strong>
            <button type="button" class="btn btn-sm btn-danger remove-content">X</button>
        </div>
        <select name="modules[${mIndex}][contents][${contentIndex}][type]" class="form-select mb-2" required>
            <option value="text">Text</option>
            <option value="image">Image</option>
            <option value="video">Video</option>
        </select>
        <input type="text" name="modules[${mIndex}][contents][${contentIndex}][title]" class="form-control mb-2" placeholder="Content Title" required>
        <textarea name="modules[${mIndex}][contents][${contentIndex}][description]" class="form-control mb-2" placeholder="Content Description"></textarea>
        <input type="text" name="modules[${mIndex}][contents][${contentIndex}][url]" class="form-control mb-2" placeholder="URL / Path">
    </div>`;
    moduleDiv.find('.contents-container').append(html);
});

// Remove Content
$(document).on('click', '.remove-content', function() {
    $(this).closest('.content').remove();
});

// Cancel
$('#cancel-course').click(function() {
    if(confirm('Are you sure to cancel? All data will be lost.')) {
        $('#course-form')[0].reset();
        $('#modules-container').html('');
        $('#course-preview').html('');
        moduleIndex = 0;
    }
});

// AJAX Submit & Live Preview
$('#course-form').submit(function(e) {
    e.preventDefault();
    let form = document.getElementById('course-form');
    let formData = new FormData(form);

    $.ajax({
        url: "{{ route('courses.store') }}",
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
        success: function(response) {
            if(response.success){
                alert('Course saved to database!');
                $('#modules-container').html('');
                $('#course-form')[0].reset();
                moduleIndex = 0;

                // Live Preview
                let previewHtml = `<h3>${response.course.title}</h3>`;
                response.modules.forEach(function(module){
                    previewHtml += `<div class="card mb-3">
                        <div class="card-header">${module.module.title}</div>
                        <div class="card-body">`;
                    module.contents.forEach(function(content){
                        previewHtml += `<div class="card card-body mb-2">
                            <strong>${content.title}</strong> (${content.type})<br>
                            ${content.description ?? ''}<br>
                            ${content.url ? `<a href="${content.url}" target="_blank">Link</a>` : ''}
                        </div>`;
                    });
                    previewHtml += `</div></div>`;
                });
                $('#course-preview').html(previewHtml);
            }
        },
        error: function(xhr){
            alert('Error saving course! Check console for details.');
            console.log(xhr.responseText);
        }
    });
});
</script>
</body>
</html>
