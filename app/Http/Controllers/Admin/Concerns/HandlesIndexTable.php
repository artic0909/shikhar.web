<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait HandlesIndexTable
{
    /**
     * Paginate an admin index query with 10, 20, 50, or all rows per page.
     */
    protected function paginateIndex(Builder $query, Request $request, int $defaultPerPage = 10, string $pageName = 'page', string $perPageParam = 'per_page'): LengthAwarePaginator
    {
        $raw = strtolower((string) $request->query($perPageParam, (string) $defaultPerPage));

        if ($raw === 'all') {
            $total = (clone $query)->toBase()->getCountForPagination();

            return $query->paginate(max(1, $total), ['*'], $pageName)->withQueryString();
        }

        $perPage = in_array((int) $raw, [10, 20, 50], true) ? (int) $raw : $defaultPerPage;

        return $query->paginate($perPage, ['*'], $pageName)->withQueryString();
    }

    /**
     * Apply active/hidden status filter when requested.
     */
    protected function applyActiveStatusFilter(Builder $query, Request $request, string $param = 'status'): void
    {
        $status = $request->query($param);
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'hidden') {
            $query->where('is_active', false);
        }
    }

    /**
     * Apply multi-column LIKE search across the given columns.
     */
    protected function applySearchFilter(Builder $query, Request $request, array $columns, string $param = 'search'): void
    {
        $search = trim((string) $request->query($param, ''));
        if ($search === '') {
            return;
        }

        $query->where(function (Builder $q) use ($columns, $search) {
            foreach ($columns as $idx => $column) {
                if ($idx === 0) {
                    $q->where($column, 'like', "%{$search}%");
                } else {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            }
        });
    }

    /**
     * Bulk delete selected records by ID.
     */
    protected function bulkDeleteModel(Request $request, string $modelClass, string $label, string $inputName = 'ids'): RedirectResponse
    {
        $validated = $request->validate([
            $inputName => ['required', 'array', 'min:1'],
            $inputName.'.*' => ['integer'],
        ]);

        $count = $modelClass::whereIn('id', $validated[$inputName])->delete();

        return back()->with('success', "{$count} {$label} deleted.");
    }
}
