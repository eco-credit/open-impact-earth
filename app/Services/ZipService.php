<?php

namespace App\Services;

use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ZipService {

    /**
     * @throws \Exception
     */
    public function extract($zipPath, $extractionPath)
    {
        $zip = new ZipArchive();

        $zipFile = $zip->open($zipPath);

        $extractionPath = Storage::disk('local')->path('uploads/'.auth()->user()->id);

        if ($zipFile) {
            $zip->extractTo($extractionPath); 
            $zip->close();
        }

        $files = Storage::allFiles('uploads/'.auth()->user()->id);

        foreach ($files as $file) {            
            $file = new File(Storage::disk('local')->path($file));

            $newPath = 'uncompressed/' . auth()->user()->id . '/media/';

            Storage::putFileAs($newPath, $file, $file->getFilename());
        }
  
        Storage::deleteDirectory('uploads/'.auth()->user()->id);
    }
}   
