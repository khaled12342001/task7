<?php

namespace App\Services;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function create(array $data, $imageFile = null)
    {
        $image = null;

        if ($imageFile) {
            $image = $imageFile->store('posts', 'public');
        }

        return Post::create([
            'title'         => $data['title'],
            'content'          => $data['content'],
            'category_id'   => $data['category_id'],
            'user_id'       => Auth::id(),
            'status'        => $data['status'] ?? 'draft',
            'published_at'  => ($data['status'] ?? 'draft') === 'published' ? now() : null,
            'image'         => $image,
        ]);
    }

    public function update($id, array $data, $imageFile = null)
    {
        $post = Post::where('user_id', Auth::id())->find($id);

        if (!$post) return null;

        if ($imageFile) {
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $imageFile->store('posts', 'public');
        }

        $data['published_at'] =
            ($data['status'] ?? $post->status) === 'published'
                ? now()
                : null;

        $post->update($data);

        return $post;
    }

    public function delete($id)
    {
        $post = Post::where('user_id', Auth::id())->find($id);

        if (!$post) return false;

        $post->delete();
        return true;
    }

    public function getAll()
    {
        return Post::where('user_id', Auth::id())->paginate(10);
    }
}
