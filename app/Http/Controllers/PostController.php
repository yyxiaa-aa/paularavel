<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function index()
    {
        $posts = DB::table('post')
                    ->leftJoin('statuses', 'post.status', '=', 'statuses.id')
                    ->select('post.*', 'statuses.display_name as status_display_name',
                                       'statuses.name as status_name')
                    ->get();

        $statuses = DB::table('statuses')->get();
        return view('posts.index', compact('posts', 'statuses'));
    }

    public function post(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'status'      => 'required|exists:statuses,id',
        ]);

        Log::info('
            ========================================
                    NEW POST SUBMITTED
            ========================================
            Title       : ' . $request->title . '
            Description : ' . $request->description . '
            Created By  : Guest
            Status ID   : ' . $request->status . '
            ========================================
        ');

        DB::table('post')->insert([
            'title'       => $request->title,
            'description' => $request->description,
            'created_by'  => 'Guest',
            'created_at'  => now(),
            'status'      => $request->status,
        ]);

        return redirect()->route('posts.index')->with('success', 'Post submitted!');
    }

    public function editPost($id)
    {
        $post     = DB::table('post')->where('id', $id)->first();
        $statuses = DB::table('statuses')->get();
        return view('posts.post-edit', compact('post', 'statuses'));
    }

    public function editSubmit(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'status'      => 'required|exists:statuses,id',
        ]);

        DB::table('post')
            ->where('id', $id)
            ->update([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status,
            'updated_at'  => now(),
        ]);

        Log::info('
            ========================================
                    POST UPDATED
            ========================================
            ID          : ' . $id . '
            Title       : ' . $request->title . '
            Description : ' . $request->description . '
            Status ID   : ' . $request->status . '
            ========================================
        ');
 

        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    public function deletePost($id){
    DB:: table('post')
    ->where ('id', $id)
    //andwhere ()
    //orwhere ()
    ->delete ();

    return redirect()->route ('post');
    }

public function searchPosts(Request $request) {
    $param = $request->input('param');

    $posts = DB::table('post')
        ->join('statuses', 'post.status', '=', 'statuses.id')  // ← 'post.status' not 'post.status_id'
        ->select('post.*', 'statuses.display_name as status_display_name')
        ->where('post.title', 'like', '%' . $param . '%')
        ->orWhere('post.description', 'like', '%' . $param . '%')
        ->get();

    $statuses = DB::table('statuses')->get();

    return view('posts.index', compact('posts', 'statuses'));
}

}