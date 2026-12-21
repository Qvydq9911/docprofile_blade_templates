<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct()
    {
        // middleware подключается в маршрутах
    }

    private function log(Request $r, string $action, ?string $type = null, ?int $id = null, ?string $details = null): void
    {
        DB::table('admin_logs')->insert([
            'admin_id'    => $r->user()->id,
            'action'      => $action,
            'target_type' => $type,
            'target_id'   => $id,
            'details'     => $details,
            'ip'          => $r->ip(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }

    public function dashboard(Request $r): View
    {
        $today     = now()->toDateString();
        $weekAgo   = now()->subDays(7)->toDateString();
        $monthAgo  = now()->subDays(30)->toDateString();

        $stats = [
            'users'         => User::count(),
            'users_today'   => User::whereDate('created_at', $today)->count(),
            'users_week'    => User::where('created_at', '>=', $weekAgo)->count(),
            'users_blocked' => User::where('is_blocked', true)->count(),
            'admins'        => User::where('role', 'admin')->count(),

            'companies'     => Company::count(),
            'companies_week'=> Company::where('created_at', '>=', $weekAgo)->count(),

            'documents'     => Document::count(),
            'documents_today' => Document::whereDate('created_at', $today)->count(),
            'documents_week'  => Document::where('created_at', '>=', $weekAgo)->count(),

            'downloads'       => DB::table('download_logs')->count(),
            'downloads_today' => DB::table('download_logs')->whereDate('created_at', $today)->count(),
            'downloads_week'  => DB::table('download_logs')->where('created_at', '>=', $weekAgo)->count(),
        ];

        $chart = collect(range(6, 0))->map(fn ($i) => [
            'label' => now()->subDays($i)->format('d.m'),
            'users'     => User::whereDate('created_at', now()->subDays($i)->toDateString())->count(),
            'documents' => Document::whereDate('created_at', now()->subDays($i)->toDateString())->count(),
            'downloads' => DB::table('download_logs')->whereDate('created_at', now()->subDays($i)->toDateString())->count(),
        ]);

        $recentUsers    = User::latest()->limit(5)->get();
        $recentDocs     = Document::with('company')->latest()->limit(5)->get();
        $recentLogs     = DB::table('admin_logs')->orderByDesc('created_at')->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'chart', 'recentUsers', 'recentDocs', 'recentLogs'));
    }

    public function users(Request $r): View
    {
        $q    = trim((string) $r->input('q', ''));
        $role = (string) $r->input('role', '');
        $sort = (string) $r->input('sort', 'new');

        $users = User::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'docs', fn ($q) => $q->orderByDesc(
                Document::selectRaw('count(*)')->whereColumn('documents.user_id', 'users.id')
            ))
            ->when(! in_array($sort, ['name', 'docs'], true), fn ($q) => $q->latest())
            ->paginate(20)->withQueryString();

        return view('admin.users', compact('users', 'q', 'role', 'sort'));
    }

    public function updateUser(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 403, 'Нельзя изменять свой аккаунт через эту форму.');

        $data = $r->validate([
            'role'        => ['required', 'in:user,admin'],
            'is_blocked'  => ['nullable', 'boolean'],
            'blocked_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $wasAdmin = $user->role === 'admin';
        $nowAdmin = $data['role'] === 'admin';

        $user->update([
            'role'           => $data['role'],
            'is_blocked'     => ! empty($data['is_blocked']),
            'blocked_at'     => ! empty($data['is_blocked']) ? now() : null,
            'blocked_reason' => $data['blocked_reason'] ?? null,
        ]);

        $this->log($r, 'user_update', 'user', $user->id,
            "role: {$wasAdmin}→{$nowAdmin}, blocked: " . ($data['is_blocked'] ? 'yes' : 'no'));

        return back()->with('success', "Пользователь «{$user->name}» обновлён.");
    }

    public function resetPassword(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 403);

        $new = Str::random(12);
        $user->update(['password' => Hash::make($new)]);

        $this->log($r, 'password_reset', 'user', $user->id, "new_password={$new}");

        return back()->with('success', "Пароль сброшен. Новый пароль: {$new} (покажите пользователю один раз).");
    }

    public function deleteUser(Request $r, User $user)
    {
        abort_if($user->id === $r->user()->id, 403);
        $name = $user->name;
        $user->delete();
        $this->log($r, 'user_delete', 'user', $user->id ?? 0, "deleted {$name}");
        return back()->with('success', "Пользователь «{$name}» удалён.");
    }

    public function companies(Request $r): View
    {
        $q    = trim((string) $r->input('q', ''));
        $sort = (string) $r->input('sort', 'new');

        $companies = Company::query()
            ->select('companies.*')
            ->selectSub(Document::selectRaw('count(*)')->whereColumn('documents.company_id', 'companies.id'), 'documents_count')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('inn', 'like', "%{$q}%");
            }))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'docs', fn ($q) => $q->orderByDesc('documents_count'))
            ->when(! in_array($sort, ['name', 'docs'], true), fn ($q) => $q->latest())
            ->paginate(20)->withQueryString();

        return view('admin.companies', compact('companies', 'q', 'sort'));
    }

    public function deleteCompany(Request $r, Company $company)
    {
        $name = $company->name;
        $docs = $company->documents()->count();
        $company->delete();
        $this->log($r, 'company_delete', 'company', $company->id ?? 0, "deleted {$name} (docs: {$docs})");
        return back()->with('success', "Компания «{$name}» и {$docs} документов удалены.");
    }

    public function documents(Request $r): View
    {
        $q    = trim((string) $r->input('q', ''));
        $type = (string) $r->input('type', '');
        $ext  = (string) $r->input('ext', '');
        $sort = (string) $r->input('sort', 'new');

        $documents = Document::query()->with(['company', 'user'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('number', 'like', "%{$q}%")
                  ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%")->orWhere('inn', 'like', "%{$q}%"));
            }))
            ->when($type !== '', fn ($q) => $q->where('type', $type))
            ->when($ext !== '', fn ($q) => $q->where('extension', $ext))
            ->when($sort === 'title', fn ($q) => $q->orderBy('title'))
            ->when($sort === 'size', fn ($q) => $q->orderByDesc('file_size'))
            ->when(! in_array($sort, ['title', 'size'], true), fn ($q) => $q->latest())
            ->paginate(20)->withQueryString();

        return view('admin.documents', compact('documents', 'q', 'type', 'ext', 'sort'));
    }

    public function deleteDocument(Request $r, Document $document)
    {
        $title = $document->title;
        $fileCol = 'file_path';
        foreach (['file_path', 'path', 'file'] as $c) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('documents', $c)) { $fileCol = $c; break; }
        }
        $path = (string) $document->{$fileCol};
        if ($path) Storage::disk('public')->delete($path);
        $document->delete();
        $this->log($r, 'document_delete', 'document', $document->id ?? 0, "deleted {$title}");
        return back()->with('success', "Документ «{$title}» удалён.");
    }

    public function downloads(Request $r): View
    {
        $from = $r->input('from') ? \Carbon\Carbon::parse($r->input('from'))->toDateString() : now()->subDays(7)->toDateString();
        $to   = $r->input('to')   ? \Carbon\Carbon::parse($r->input('to'))->toDateString()   : now()->toDateString();

        $logs = DB::table('download_logs')
            ->join('documents', 'download_logs.document_id', '=', 'documents.id')
            ->leftJoin('users', 'download_logs.user_id', '=', 'users.id')
            ->leftJoin('companies', 'documents.company_id', '=', 'companies.id')
            ->whereBetween('download_logs.created_at', [$from, $to . ' 23:59:59'])
            ->select(
                'download_logs.id',
                'download_logs.created_at',
                'documents.title as doc_title',
                'documents.number as doc_number',
                'companies.name as company_name',
                'users.name as user_name',
                'users.email as user_email'
            )
            ->orderByDesc('download_logs.created_at')
            ->paginate(50)->withQueryString();

        $totals = DB::table('download_logs')
            ->selectRaw('DATE(created_at) as day, count(*) as cnt')
            ->whereBetween('created_at', [$from, $to . ' 23:59:59'])
            ->groupBy('day')->orderBy('day')->get();

        return view('admin.downloads', compact('logs', 'totals', 'from', 'to'));
    }

    public function logs(Request $r): View
    {
        $logs = DB::table('admin_logs')
            ->join('users', 'admin_logs.admin_id', '=', 'users.id')
            ->select('admin_logs.*', 'users.name as admin_name', 'users.email as admin_email')
            ->orderByDesc('admin_logs.created_at')
            ->paginate(50)->withQueryString();

        return view('admin.logs', compact('logs'));
    }
}
