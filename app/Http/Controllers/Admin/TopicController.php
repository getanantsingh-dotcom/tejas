<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TopicRequest;
use App\Models\{Topic, Chapter, Subject};
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index()
    {
        $topics = Topic::with('chapter.subject.course')->orderBy('chapter_id')->orderBy('position')->paginate(20);
        return view('admin.topics.index', compact('topics'));
    }

    public function create()
    {
        $chapters = Chapter::with('subject.course')->orderBy('subject_id')->orderBy('position')->get();
        return view('admin.topics.create', compact('chapters'));
    }

    public function store(TopicRequest $request)
    {
        Topic::create($request->validated());
        return redirect()->route('admin.topics.index')->with('success','Topic created');
    }

    public function edit(Topic $topic)
    {
        $chapters = Chapter::with('subject.course')->orderBy('subject_id')->orderBy('position')->get();
        return view('admin.topics.edit', compact('topic','chapters'));
    }

    public function update(TopicRequest $request, Topic $topic)
    {
        $topic->update($request->validated());
        return redirect()->route('admin.topics.index')->with('success','Topic updated');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();
        return back()->with('success','Topic deleted');
    }
}
