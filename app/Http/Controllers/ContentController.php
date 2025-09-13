<?php
// app/Http/Controllers/ContentController.php
namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function store(Request $request, $moduleId)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
        ]);

        $content = Content::create([
            'module_id' => $moduleId,
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'url' => $request->url,
        ]);

        return response()->json(['content' => $content]);
    }

    public function destroy(Content $content)
    {
        $content->delete();
        return response()->json(['success' => true]);
    }
}
