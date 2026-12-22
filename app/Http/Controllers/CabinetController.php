<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CabinetController extends Controller
{
    public function dashboard(Request $request): View
    {
        $uid = $request->user()->id;

        $chart = collect(range(6, 0))->map(fn ($i) => [
            'label' => now()->subDays($i)->format('d.m'),
            'count' => Document::where('user_id', $uid)->whereDate('created_at', now()->subDays($i)->toDateString())->count(),
        ]);

        $systemStats = null;
        if ($request->user()->role === 'admin') {
            $systemStats = [
                'users'             => \App\Models\User::count(),
                'users_today'       => \App\Models\User::whereDate('created_at', today())->count(),
                'companies'         => \App\Models\Company::count(),
                'companies_today'   => \App\Models\Company::whereDate('created_at', today())->count(),
                'documents'         => \App\Models\Document::count(),
                'documents_today'   => \App\Models\Document::whereDate('created_at', today())->count(),
                'downloads'         => \Illuminate\Support\Facades\DB::table('download_logs')->count(),
                'downloads_today'   => \Illuminate\Support\Facades\DB::table('download_logs')->whereDate('created_at', today())->count(),
            ];
        }

        $systemStats = null;
        if ($request->user()->role === 'admin') {
            $systemStats = [
                'users'             => \App\Models\User::count(),
                'users_today'       => \App\Models\User::whereDate('created_at', today())->count(),
                'companies'         => \App\Models\Company::count(),
                'companies_today'   => \App\Models\Company::whereDate('created_at', today())->count(),
                'documents'         => \App\Models\Document::count(),
                'documents_today'   => \App\Models\Document::whereDate('created_at', today())->count(),
                'downloads'         => \Illuminate\Support\Facades\DB::table('download_logs')->count(),
                'downloads_today'   => \Illuminate\Support\Facades\DB::table('download_logs')->whereDate('created_at', today())->count(),
            ];
        }

        return view('cabinet.dashboard', [
            'uploaded'  => Document::where('user_id', $uid)->count(),
            'favorites' => DB::table('company_user')->where('user_id', $uid)->count(),
            'downloads' => DB::table('download_logs')->where('user_id', $uid)->where('created_at', '>=', now()->startOfMonth())->count(),
            'recent'    => Document::with('company')->where('user_id', $uid)->latest()->limit(5)->get(),
            'chart'     => $chart,
            'systemStats' => $systemStats,
            'systemStats' => $systemStats,
        ]);
    }

    public function files(Request $request): View
    {
        $q    = trim((string) $request->input('q', ''));
        $type = (string) $request->input('type', '');
        $sort = (string) $request->input('sort', 'new');

        $documents = Document::query()->with('company')
            ->where('user_id', $request->user()->id)
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")->orWhere('number', 'like', "%{$q}%");
            }))
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($sort === 'title', fn ($query) => $query->orderBy('title'))
            ->when($sort === 'old', fn ($query) => $query->orderBy('created_at'))
            ->when(! in_array($sort, ['title', 'old'], true), fn ($query) => $query->latest())
            ->paginate(10)->withQueryString();

        return view('cabinet.files', [
            'documents' => $documents,
            'companies' => Company::orderBy('name')->get(),
            'q' => $q, 'type' => $type, 'sort' => $sort,
        ]);
    }

    public function favorites(Request $request): View
    {
        $ids = DB::table('company_user')->where('user_id', $request->user()->id)->pluck('company_id');

        return view('cabinet.favorites', [
            'companies' => Company::query()->whereIn('id', $ids)
                ->select('companies.*')
                ->selectSub(Document::selectRaw('count(*)')->whereColumn('documents.company_id', 'companies.id'), 'documents_count')
                ->orderBy('name')->get(),
            'allCompanies' => Company::orderBy('name')->get(),
        ]);
    }

    public function settings(Request $request): View
    {
        return view('cabinet.settings', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $request->user()->id],
        ], [
            'name.required'  => 'Укажите имя или название организации.',
            'email.required' => 'Введите электронную почту.',
            'email.email'    => 'Некорректный формат почты — пример: name@example.com.',
            'email.unique'   => 'Эта почта уже занята другим аккаунтом.',
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Личные данные сохранены.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'        => 'Введите текущий пароль.',
            'current_password.current_password' => 'Текущий пароль указан неверно.',
            'password.required'                => 'Придумайте новый пароль.',
            'password.min'                     => 'Новый пароль должен быть не короче 8 символов.',
            'password.confirmed'               => 'Пароли не совпадают — повторите ещё раз.',
        ]);

        $request->user()->update(['password' => Hash::make($request->input('password'))]);

        return back()->with('success', 'Пароль изменён.');
    }

    public function storeDocument(Request $request)
    {
        $data = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'title'      => ['required', 'string', 'max:255'],
            'number'     => ['nullable', 'string', 'max:100'],
            'type'       => ['nullable', 'in:contract,act,invoice,charter'],
            'file'       => ['required', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,txt'],
        ], [
            'company_id.required' => 'Выберите компанию.',
            'company_id.exists'   => 'Такой компании нет в реестре.',
            'title.required'      => 'Укажите название документа.',
            'file.required'       => 'Прикрепите файл.',
            'file.max'            => 'Файл больше 10 МБ.',
            'file.mimes'          => 'Допустимы PDF, DOC, DOCX, XLS, XLSX, TXT.',
        ]);

        $file = $request->file('file');
        $ext  = strtolower($file->getClientOriginalExtension() ?: 'txt');
        $path = $file->storeAs('documents/user_' . $request->user()->id, Str::uuid() . '.' . $ext, 'public');

        $document = new Document();
        $document->company_id = $data['company_id'];
        $document->user_id    = $request->user()->id;
        $document->title      = $data['title'];
        $document->number     = ($data['number'] ?? '') ?: 'б/н';
        $document->type       = $data['type'] ?? null;
        $document->{$this->fileColumn()} = $path;

        $columns = Schema::getColumnListing('documents');
        foreach ([
            'original_name' => $file->getClientOriginalName(),
            'file_name'     => basename($path),
            'extension'     => $ext,
            'ext'           => $ext,
            'mime_type'     => $file->getClientMimeType(),
            'mime'          => $file->getClientMimeType(),
            'file_size'     => $file->getSize(),
            'size'          => $file->getSize(),
        ] as $col => $value) {
            if (in_array($col, $columns, true)) $document->{$col} = $value;
        }
        $document->save();

        return redirect()->route('profile.files')->with('success', 'Документ «' . $document->title . '» загружен.');
    }

    public function updateDocument(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'title'  => ['required', 'string', 'max:255'],
            'number' => ['nullable', 'string', 'max:100'],
            'type'   => ['nullable', 'in:contract,act,invoice,charter'],
        ], ['title.required' => 'Укажите название документа.']);

        $document->update([
            'title'  => $data['title'],
            'number' => ($data['number'] ?? '') ?: 'б/н',
            'type'   => $data['type'] ?? null,
        ]);

        return back()->with('success', 'Документ обновлён.');
    }

    public function destroyDocument(Request $request, Document $document)
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $path = $document->{$this->fileColumn()};
        if ($path) Storage::disk('public')->delete($path);
        $document->delete();

        return back()->with('success', 'Документ удалён.');
    }

    public function toggleFavorite(Request $request, Company $company)
    {
        $uid = $request->user()->id;
        $exists = DB::table('company_user')->where('user_id', $uid)->where('company_id', $company->id)->exists();

        if ($exists) {
            DB::table('company_user')->where('user_id', $uid)->where('company_id', $company->id)->delete();
            return back()->with('success', '«' . $company->name . '» убрана из избранного.');
        }

        DB::table('company_user')->insert([
            'user_id' => $uid, 'company_id' => $company->id,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return back()->with('success', '«' . $company->name . '» добавлена в избранное.');
    }

    private function fileColumn(): string
    {
        $columns = Schema::getColumnListing('documents');
        foreach (['file_path', 'path', 'file'] as $col) {
            if (in_array($col, $columns, true)) return $col;
        }
        return 'file_path';
    }
}
