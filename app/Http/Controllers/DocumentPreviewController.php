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
        return view('documents.preview', [
            'document' => $document->load('company'),
            'fi'       => FileFormat::of($document),
            'fileUrl'  => route('documents.file', $document),
            'content'  => $document->content ?? null,
        ]);
    }

    /**
     * Отдать файл в браузер.
     *
     * Content-Disposition: attachment — файл скачивается с правильным именем
     * и расширением, чтобы Windows/браузер распознал формат.
     */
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

        // Формируем имя файла: кириллица + расширение
        // rawurlencode — чтобы кириллица не ломала заголовок
        $baseName = preg_replace('/[^a-zA-Zа-яА-ЯёЁ0-9\s\-\_]/u', '', $document->title);
        $baseName = trim(preg_replace('/\s+/u', ' ', $baseName));
        $fileName = $baseName . '.' . $fi['ext'];

        // RFC 5987: имя в UTF-8 для современных браузеров + ASCII-fallback
        $disposition = 'attachment; filename="' . preg_replace('/[^\x20-\x7E]/', '_', $fileName) . '"; '
            . "filename*=UTF-8''" . rawurlencode($fileName);

        return Storage::disk('public')->response($path, $fileName, [
            'Content-Type'        => FileFormat::mime($fi['ext']),
            'Content-Disposition' => $disposition,
            'Content-Length'      => Storage::disk('public')->size($path),
        ]);
    }
}
