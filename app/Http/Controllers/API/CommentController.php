<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        //
        $comments = Comment::get();
        return response()->json([
            'status' => 'success',
            'count'  => count($comments),
            'data'   => $comments,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate Input
        $validator = Validator::make($request->all(), [
            'post_id' => 'required|integer|exists:blog_posts,id',
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'fail',
                'message' => $validator->errors(),
            ], 400);
        }

        $data['post_id'] = $request->post_id;
        $data['user_id'] = Auth::id();
        $data['content'] = $request->content;

        Comment::create($data); // It will create new record in DB

        return response()->json([
            'status'  => 'success',
            'message' => 'Comment created and waiting for admin approval',
        ], 201);

    }

    // Change Comment Status
    public function changeStatus(Request $request): JsonResponse
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'comment_id' => 'required|exists:comments,id',
            'status'     => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'fail',
                'message' => $validator->errors(),
            ], 400);
        }

        $comment         = Comment::find($request->comment_id);
        $comment->status = $request->status;
        $comment->save(); // It will update the status in comments table

        return response()->json([
            'status'  => 'success',
            'message' => 'Status updated',
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $comments = Comment::where('post_id', $id)->where('status', 'approved')->get();
        if ($comments) {
            return response()->json([
                'status' => 'success',
                'count'  => count($comments),
                'data'   => $comments,

            ], 200);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $comment = Comment::find($id);

        if ($comment) {

            Comment::destroy($id); // It will remove the comment from our DB

            return response()->json([
                'status'  => 'success',
                'message' => 'Comment Deleted Successfully',
            ], 201);
        } else {
            return response()->json([
                'status'  => 'fail',
                'message' => 'Comment Not Found',
            ], 404);
        }
    }
}
