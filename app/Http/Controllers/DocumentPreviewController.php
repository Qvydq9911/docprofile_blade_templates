<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Support\FileFormat;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentPreviewController extends Controller
{
    public function show(Document $document): View
    {
        $cols = FileFormat::columns();
        $fileCol = 'file_path';
        foreach (['file_path', 'path', 'file'] as $c) {
            if (in_array($c, $cols, true)) { $fileCol = $c; break; }
        }

        return view('documents.preview', [
            'document' => $document->load('company'),
            'fi'       => FileFormat::of($document),
            'fileUrl'  => route('documents.file', $document),
            'content'  => $document->content ?? null,
        ]);
    }

    /** Отдаёт файл inline — iframe PDF работает независимо от APP_URL */
    public function file(Document $document): StreamedResponse
    {
        $cols = FileFormat::columns();
        $fileCol = 'file_path';
        foreach (['file_path', 'path', 'file'] as $c) {
            if (in_array($c, $cols, true)) { $fileCol = $c; break; }
        }

        $path = (string) $document->{$fileCol};
        abort_unless($path !== '' && Storage::disk('public')->exists($path), 404, 'Файл не найден');

        $fi = FileFormat::of($document);

        return Storage::disk('public')->response($path, $document->title . '.' . $fi['ext'], [
            'Content-Type'        => FileFormat::mime($fi['ext']),
            'Content-Disposition' => 'inline; filename="' . rawurlencode($document->title . '.' . $fi['ext']) . '"',
        ]);
    }
}
