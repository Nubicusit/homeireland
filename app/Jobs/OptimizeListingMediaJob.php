<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Facades\Image;

class OptimizeListingMediaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;
    public int $timeout = 120;

    protected string $filePath;
    protected int $maxWidth;
    protected int $maxHeight;

    public function __construct(string $filePath, int $maxWidth = 1200, int $maxHeight = 900)
    {
        $this->filePath = $filePath;
        $this->maxWidth = $maxWidth;
        $this->maxHeight = $maxHeight;
    }

    public function handle(): void
    {
        if (! File::exists($this->filePath)) {
            Log::warning("OptimizeListingMediaJob: File {$this->filePath} does not exist.");
            return;
        }

        try {
            $img = Image::make($this->filePath);

            // Resize only if larger than maxWidth or maxHeight
            if ($img->width() > $this->maxWidth || $img->height() > $this->maxHeight) {
                $img->resize($this->maxWidth, $this->maxHeight, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $img->save($this->filePath, 85); // 85% JPEG quality
                Log::info("Optimized listing media: {$this->filePath}");
            }
        } catch (\Throwable $e) {
            Log::error("Failed optimizing media for {$this->filePath}: " . $e->getMessage());
        }
    }
}

