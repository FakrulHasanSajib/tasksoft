<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\Module;
use App\Models\Content;

class CourseController extends Controller
{
    public function create() {
        return view('courses.create');
    }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string',
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255',
        ]);

        try {
            $course = Course::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'slug' => Str::slug($request->title),
            ]);

            $modulesData = $request->modules;
            foreach($modulesData as $mIndex => $moduleData) {
                $module = $course->modules()->create([
                    'title' => $moduleData['title'],
                    'description' => $moduleData['description'] ?? null,
                ]);

                if(isset($moduleData['contents'])){
                    foreach($moduleData['contents'] as $contentData){
                        $module->contents()->create([
                            'title' => $contentData['title'] ?? null,
                            'description' => $contentData['description'] ?? null,
                            'type' => $contentData['type'] ?? null,
                            'url' => $contentData['url'] ?? null,
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'course' => $course->toArray(),
                'modules' => $course->modules()->with('contents')->get()->map(function($m){
                    return [
                        'module' => $m,
                        'contents' => $m->contents
                    ];
                })
            ]);
        } catch(\Exception $e){
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteContent($id) {
        $content = Content::find($id);
        if($content) {
            $content->delete();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}
