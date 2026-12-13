<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Query dasar untuk DataTables Log (LogToko / LogRetail)
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     * @param  Request  $request
     * @param  array  $relations
     * @return Builder
     */
    protected function getFilteredLogQuery(
        string $modelClass,
        Request $request,
        array $relations = []
    ): Builder {
        $table = (new $modelClass)->getTable();

        $query = $modelClass::with($relations)
            ->select("{$table}.*") // Wajib ditambahkan agar tidak bentrok saat Yajra melakukan LEFT JOIN
            ->where("{$table}.status", '!=', 'Dikembalikan')
            ->orderBy("{$table}.updated_at", 'desc');

        if ($request->filled('tahun')) {
            $tahun = (int) $request->tahun;
            $query->whereBetween("{$table}.created_at", [
                "{$tahun}-01-01 00:00:00",
                "{$tahun}-12-31 23:59:59",
            ]);
        }

        return $query;
    }
}
