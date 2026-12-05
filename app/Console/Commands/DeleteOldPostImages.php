<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteOldPostImages extends Command
{
    protected $signature = 'posts:delete-old-images';

    protected $description = 'Delete uploaded post images that are older than 24 hours';

    public function handle()
    {
        $posts = Post::whereNotNull('post_image')
            ->where('created_at', '<=', now()->subDay())
            ->get();

        $count = 0;

        foreach ($posts as $post) {
            $directory = 'public/posts/' . $post->id;

            if (Storage::exists($directory)) {
                Storage::deleteDirectory($directory);
            }

            $post->update(['post_image' => null]);
            $count++;
        }

        $this->info("Cleared images for {$count} post(s).");
    }
}
