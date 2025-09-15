<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportStoreRequest;
use App\Jobs\ProcessImportJob;
use App\Models\ImportFile;
use Inertia\Inertia;

class ImportController extends Controller
{
  public function create()
  {
    $imports = ImportFile::query()
      ->latest()
      ->orderBy('created_at', 'desc')
      ->paginate(20);

    return Inertia::render('dislocation/Import', [
      'imports' => $imports,
    ]);
  }

  public function store(ImportStoreRequest $request)
  {
    $file = $request->file('file');
    $origName = $file->getClientOriginalName();
    $stored = $file->storeAs('imports', uniqid() . '__' . $origName);

    $fileDate = $this->extractDateFromFilename($origName);

    $import = ImportFile::create([
      'user_id' => optional($request->user())->id,
      'original_name' => $origName,
      'stored_path' => $stored,
      'file_date' => $fileDate,
      'status' => ImportFile::STATUS_QUEUED,
      'meta' => ['ip' => $request->ip(), 'agent' => $request->userAgent()],
    ]);

    ProcessImportJob::dispatch($import->id);

    return redirect()->route('dislocation_imports_create')->with('success', 'Файл загружен, импорт поставлен в очередь.');
  }

  private function extractDateFromFilename(string $name): ?string
  {
    $name = mb_strtolower($name);

    if (preg_match('/(20\d{2})[-_.](\d{2})[-_.](\d{2})/', $name, $m)) {
      return sprintf('%s-%s-%s', $m[1], $m[2], $m[3]);
    }
    if (preg_match('/(\d{2})[.](\d{2})[.](20\d{2})/', $name, $m)) {
      return sprintf('%s-%s-%s', $m[3], $m[2], $m[1]);
    }
    if (preg_match('/(20\d{2})(\d{2})(\d{2})/', $name, $m)) {
      return sprintf('%s-%s-%s', $m[1], $m[2], $m[3]);
    }
    if (preg_match('/(\d{2})[-_](\d{2})[-_](20\d{2})/', $name, $m)) {
      return sprintf('%s-%s-%s', $m[3], $m[2], $m[1]);
    }

    return null;
  }
}
