<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentPreviewController extends Controller
{
    public function show(Document $document): View
    {
        $columns = Schema::getColumnListing('documents');
        $fileCol = 'file_path';
        foreach (['file_path', 'path', 'file'] as $col) {
            if (in_array($col, $columns, true)) { $fileCol = $col; break; }
        }

        $path = (string) $document->{$fileCol};
        $ext  = strtolower($document->extension ?? pathinfo($path, PATHINFO_EXTENSION));

        return view('documents.preview', [
            'document' => $document->load('company'),
            'ext'      => $ext,
            'fileUrl'  => $path ? Storage::disk('public')->url($path) : null,
            'content'  => $document->content ?? null,
        ]);
    }
}
