<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

class FileFormat
{
    private static ?array $docColumns = null;

    /** @return array{label:string, class:string, icon:string, ext:string} */
    public static function of(object $doc): array
    {
        $ext = strtolower(trim((string) ($doc->extension ?? $doc->ext ?? '')));

        if ($ext === '') {
            $cols = self::columns();
            $path = '';
            foreach (['file_path', 'path', 'file'] as $c) {
                if (in_array($c, $cols, true) && ! empty($doc->{$c})) { $path = (string) $doc->{$c}; break; }
            }
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        }
        if ($ext === '' && ! empty($doc->original_name)) {
            $ext = strtolower(pathinfo((string) $doc->original_name, PATHINFO_EXTENSION));
        }
        if ($ext === '') {
            $ext = match (strtolower((string) ($doc->mime_type ?? $doc->mime ?? ''))) {
                'application/pdf' => 'pdf',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword' => 'docx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel' => 'xlsx',
                'text/plain' => 'txt',
                default => '',
            };
        }

        return self::map($ext);
    }

    public static function map(string $ext): array
    {
        return match ($ext) {
            'pdf' => ['label' => 'PDF',   'class' => 'bg-red-50 text-red-700 border-red-200',     'icon' => 'file-text', 'ext' => 'pdf'],
            'doc', 'docx' => ['label' => 'Word', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'icon' => 'file-type', 'ext' => $ext],
            'xls', 'xlsx' => ['label' => 'Excel', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => 'table', 'ext' => $ext],
            'txt' => ['label' => 'Текст', 'class' => 'bg-gray-100 text-gray-600 border-gray-200', 'icon' => 'file-text', 'ext' => 'txt'],
            default => ['label' => $ext ? mb_strtoupper($ext) : 'Файл', 'class' => 'bg-gray-100 text-gray-600 border-gray-200', 'icon' => 'file', 'ext' => $ext],
        };
    }

    public static function mime(string $ext): string
    {
        return match ($ext) {
            'pdf' => 'application/pdf',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc' => 'application/msword',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
            'txt' => 'text/plain; charset=UTF-8',
            default => 'application/octet-stream',
        };
    }

    public static function columns(): array
    {
        return self::$docColumns ??= Schema::getColumnListing('documents');
    }
}
