<!-- resources/views/courses/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .content { border:1px dashed #aaa; margin:5px; padding:5px; position:relative;}
        .delete-content { position:absolute; right:5px; top:5px; cursor:pointer; color:red; font-weight:bold;}
    </style>
</head>
<body>
    <h1>Courses</h1>

    @foreach($courses as $course)
        <h2>{{ $course->title }} ({{ $course->category }})</h2>
        <p>{{ $course->description }}</p>

        @foreach($course->modules as $module)
            <div style="border:1px solid #000; margin:10px; padding:10px;">
                <h3>Module: {{ $module->title }}</h3>
                <p>{{ $module->description }}</p>

                @foreach($module->contents as $content)
                    <div class="content" id="content-{{ $content->id }}">
                        <span class="delete-content" data-id="{{ $content->id }}">X</span>
                        <strong>{{ $content->title }}</strong> ({{ $content->type }})<br>
                        {{ $content->description }}<br>
                        @if($content->url)
                            <a href="{{ $content->url }}" target="_blank">Link</a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    @endforeach

    <script>
        $.ajaxSetup({
            headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
        });

        $('.delete-content').click(function() {
            let contentId = $(this).data('id');
            let contentDiv = $('#content-' + contentId);

            if(confirm('Are you sure to delete this content?')) {
                $.ajax({
                    url: '/contents/' + contentId,
                    type: 'DELETE',
                    success: function(response) {
                        if(response.success) {
                            contentDiv.remove();
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
