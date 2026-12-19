<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function store(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:contract,act,invoice,charter'],
            'document_date' => ['nullable', 'date'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:20480'],
        ]);

        $uploadedFile = $validated['file'];
        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        $path = $uploadedFile->store("documents/{$company->id}", 'local');

        $company->documents()->create([
            'user_id' => $request->user()?->id,
            'number' => $validated['number'],
            'title' => $validated['title'],
            'category' => $validated['category'],
            'document_date' => $validated['document_date'] ?? null,
            'file_path' => $path,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'extension' => $extension,
            'file_size' => $uploadedFile->getSize(),
        ]);

        return back()->with('status', 'Документ загружен.');
    }

    public function download(Document $document): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        $document->increment('downloads_count');

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($document->user_id === $user->id), 403);

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('status', 'Документ удалён.');
    }
}
