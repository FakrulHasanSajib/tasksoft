<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Preview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <h1>Course Preview</h1>

    <div class="card shadow-sm p-4 bg-white rounded">
        <h2 class="mb-3">{{ $course->title }}</h2>
        <p>{{ $course->description }}</p>
        <span class="badge bg-secondary mb-3">{{ $course->category }}</span>

        <h4>Modules</h4>
        @foreach($course->modules as $module)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $module->title }}</strong>
            </div>
            <div class="card-body">
                <p>{{ $module->description }}</p>

                <h6>Contents</h6>
                @foreach($module->contents as $content)
                <div class="card card-body mb-2 d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $content->title }}</strong> ({{ $content->type }})<br>
                        @if($content->description) <span>{{ $content->description }}</span><br> @endif
                        @if($content->url) <a href="{{ $content->url }}" target="_blank">{{ $content->url }}</a> @endif
                    </div>
                    <!-- Optional delete button if needed -->
                    <!-- <button type="button" class="btn btn-sm btn-danger delete-content" data-id="{{ $content->id }}">X</button> -->
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>
