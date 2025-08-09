<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Posts;

class PostsController extends Controller
{
    public function getAllPosts(){
        $posts = Posts::all();
        return response()->json($posts);
    }
    

    public function getPostById($id){
        $post = Posts::find($id);
        return response()->json($post);

        
    }
    public function update(Request $request, $id)
    {
        $item = Posts::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'content' => 'sometimes|string',
            'author' => 'sometimes|string',
            
        ]);
        
        $item->update($validated);
        
        return response()->json(['message' => 'Updated successfully.', 'data' => $item]);
    }
    public function delete($id)
{
    $item = Posts::findOrFail($id);
    $item->delete();

    return response()->json(['message' => 'Deleted successfully.']);
}
    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
        'author' => 'required|string',
    ]);
    

    $createdPost = Posts::create($validated);

    return response()->json([
        'message' => 'Created Successfully!',
        'data' => $createdPost
    ]);
    }
}
