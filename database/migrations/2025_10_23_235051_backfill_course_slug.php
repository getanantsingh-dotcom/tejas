<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void {
        $courses = DB::table('courses')->select('id','name','slug')->get();
        foreach ($courses as $c) {
            if (!$c->slug) {
                $base = Str::slug($c->name);
                $slug = $base;
                $i = 2;
                while (DB::table('courses')->where('slug',$slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                DB::table('courses')->where('id',$c->id)->update(['slug'=>$slug]);
            }
        }
    }
    public function down(): void {}
};
