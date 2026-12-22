<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function store(Request $request, Company $company)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'company_id' => $company->id,
            'title' => $request->title,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Документ добавлен.');
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Документ удалён.');
    }

    public function download(Document $document)
    {
        return app(\App\Http\Controllers\DocumentPreviewController::class)->file($document);
    }
}
