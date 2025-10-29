<?php
namespace App\Http\Controllers;

use App\Models\{Progress, StudyMaterial};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProgressController extends Controller
{
    public function complete(Request $request, StudyMaterial $material)
    {
        $user = $request->user();
        Progress::updateOrCreate(
            ['student_id' => $user->id, 'material_id' => $material->id],
            ['status' => 'completed', 'completed_at' => Carbon::now()]
        );
        return back()->with('success','Marked as completed');
    }
}
