<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait HandlesDataTables
{
    /**
     * Apply all DataTable filters to the query.
     */
    protected function applyDataTableFilters(Builder $query, Request $request, array $columnMap)
    {
        // 2. Global Search logic
        if ($search = $request->input('search.value')) {
            $searchFields = [];
            $columns = $request->input('columns', []);

            // Prefer names sent in the request segments (most reliable)
            foreach ($columns as $colData) {
                $fieldName = $colData['name'] ?? null;
                $isSearchable = ($colData['searchable'] ?? 'true') === 'true';

                if ($fieldName && $isSearchable) {
                    // Skip known accessors/computed fields that aren't in database
                    if (! str_ends_with($fieldName, '_display') && ! str_ends_with($fieldName, '_summary') && ! str_ends_with($fieldName, '_with_id') && ! str_ends_with($fieldName, '_count')) {
                        $searchFields[] = $fieldName;
                    }
                }
            }

            // Fallback to columnMap if no fields found in request
            if (empty($searchFields)) {
                foreach ($columnMap as $key => $val) {
                    $field = is_string($key) ? $key : $val;
                    if (is_string($field) && ! str_ends_with($field, '_display') && ! str_ends_with($field, '_summary') && ! str_ends_with($field, '_with_id') && ! str_ends_with($field, '_count')) {
                        $searchFields[] = $field;
                    }
                }
            }

            if (! empty($searchFields)) {
                $query->where(function ($q) use ($search, $searchFields) {
                    foreach ($searchFields as $column) {
                        if (str_contains($column, '.')) {
                            [$relation, $col] = explode('.', $column);
                            $relationMethod = \Illuminate\Support\Str::camel($relation);
                            $q->orWhereHas($relationMethod, function ($relQ) use ($col, $search) {
                                $relQ->where($col, 'like', "%{$search}%");
                            });
                        } else {
                            $q->orWhere($column, 'like', "%{$search}%");
                        }
                    }
                });
            }
        }

        // 3. Individual Column Filters (Checkboxes)
        $columns = $request->input('columns', []);
        foreach ($columns as $idx => $colData) {
            $searchValue = $colData['search']['value'] ?? null;

            // Try to resolve the field:
            // 1. By name property sent in AJAX (most reliable)
            // 2. By numeric index in the provided map
            $field = ($colData['name'] ?? null) ?: ($columnMap[$idx] ?? null);

            if ($searchValue !== null && $searchValue !== '' && $field) {
                // Skip computed/aggregate fields that aren't real database columns
                if (str_ends_with($field, '_count') || str_ends_with($field, '_display') || str_ends_with($field, '_summary')) {
                    continue;
                }

                // Always handle as potential multi-select (separated by |)
                $values = explode('|', $searchValue);

                if (str_contains($field, '.')) {
                    [$relation, $col] = explode('.', $field);
                    $relationMethod = \Illuminate\Support\Str::camel($relation);
                    $query->whereHas($relationMethod, function ($q) use ($col, $values) {
                        $q->whereIn($col, $values);
                    });
                } else {
                    $query->whereIn($field, $values);
                }
            }
        }

        // 4. Range Filters (Dates/Numbers)
        if ($rangeFilters = $request->input('range_filters')) {
            foreach ($rangeFilters as $idx => $range) {
                $field = $columnMap[$idx] ?? null;
                if (! $field) {
                    continue;
                }

                if (isset($range['min']) && $range['min'] !== '') {
                    $query->where($field, '>=', $range['min']);
                }
                if (isset($range['max']) && $range['max'] !== '') {
                    // For dates, include the whole day
                    $val = $range['max'];
                    if (str_contains($field, 'date') || str_contains($field, '_at')) {
                        if (strlen($val) === 10) { // YYYY-MM-DD
                            $val .= ' 23:59:59';
                        }
                    }
                    $query->where($field, '<=', $val);
                }
            }
        }

        // 5. Sorting (only for display, but useful for export order too)
        $order = $request->input('order.0');
        if ($order && isset($columnMap[$order['column']])) {
            $field = $columnMap[$order['column']];
            if (! str_contains($field, '.') && ! str_contains($field, '_summary') && ! str_contains($field, '_display')) {
                $query->orderBy($field, $order['dir']);
            }
        }

        return $query;
    }

    /**
     * Handle DataTables server-side processing for any Eloquent query.
     */
    protected function dataTableResponse(Request $request, Builder $query, array $columnMap = [])
    {
        $recordsTotal = $query->clone()->count();

        // Apply filters
        $this->applyDataTableFilters($query, $request, $columnMap);

        $recordsFiltered = $query->count();

        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);

        $data = $query->skip($start)->take($length)->get()->map(function ($item) {
            $arr = $item->toArray();

            // Specialized metrics for Roles
            if ($item instanceof \Spatie\Permission\Models\Role) {
                $arr['permissions_count'] = $item->permissions()->count();
                $arr['users_count'] = $item->users()->count();
            }

            // Flag for Impersonation (User model)
            if ($item instanceof \App\Models\User && method_exists($item, 'canBeImpersonated')) {
                $arr['can_be_impersonated'] = $item->canBeImpersonated() && auth()->user()->canImpersonate();
            }

            // Flatten BelongsTo relations for DataTables.
            foreach ($item->getRelations() as $relName => $relData) {
                if ($relData) {
                    if ($relData instanceof \Illuminate\Database\Eloquent\Collection) {
                        if ($relName === 'roles' || $relName === 'permissions') {
                            $arr[$relName] = $relData->map(fn ($r) => ['id' => $r->id, 'name' => $r->name])->toArray();
                        }
                    } else {
                        $snakeName = \Illuminate\Support\Str::snake($relName);
                        $relArray = $relData->toArray();

                        // Write flat dotted keys under snake_case (backward-compat for filters/sort)
                        foreach ($relArray as $key => $val) {
                            $arr[$snakeName.'.'.$key] = $val;
                        }

                        // Also expose as a proper nested object under the camelCase name
                        // so DataTables `data: "auditType.name"` dot-traversal works.
                        if ($snakeName !== $relName) {
                            $arr[$relName] = $relArray;   // e.g. "auditType" => [...]
                        }
                    }
                }
            }

            return $arr;
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    /**
     * Export query results to Excel.
     */
    /**
     * Export query results to Excel (Fallback to basic CSV stream).
     */
    protected function exportToExcel(Request $request, Builder $query, array $columnMap, ?array $headings = null, string $filename = 'export.xlsx')
    {
        // Fallback to CSV format but with .xls extension if no specific Excel package is installed
        return $this->exportToCsv($request, $query, $columnMap, str_replace('.xlsx', '.csv', $filename));
    }

    /**
     * Export query results to PDF using DomPDF.
     */
    protected function exportToPdf(Request $request, Builder $query, array $columnMap, string $filename = 'export.pdf')
    {
        $selectedIds = $request->input('selected_ids');
        $tableName = $query->getModel()->getTable();

        if (! empty($selectedIds) && is_array($selectedIds)) {
            $data = $query->whereIn($tableName.'.id', $selectedIds)->get();
        } else {
            $this->applyDataTableFilters($query, $request, $columnMap);
            $data = $query->get();
        }

        $title = ucwords(str_replace(['_', '-'], ' ', pathinfo($filename, PATHINFO_FILENAME)));

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.datatable_pdf', [
            'data' => $data,
            'columnMap' => $columnMap,
            'title' => $title,
            'user' => auth()->user(),
        ]);
        
        $pdf->setPaper('a4', 'landscape');

        $response = response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);

        if ($request->has('download_token')) {
            $response->headers->setCookie(cookie('download_token', $request->download_token, 1, '/', null, true, false, false, 'None'));
        }

        return $response;
    }

    /**
     * Export query results to simple CSV.
     */
    protected function exportToCsv(Request $request, Builder $query, array $columnMap, string $filename = 'export.csv')
    {
        $this->applyDataTableFilters($query, $request, $columnMap);
        $data = $query->get();

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($data, $columnMap) {
            $file = fopen('php://output', 'w');

            fputcsv($file, array_values($columnMap));

            foreach ($data as $item) {
                $row = [];
                foreach ($columnMap as $dbField => $label) {
                    if (str_contains($dbField, '.')) {
                        $value = data_get($item, $dbField);
                        
                        // If null, try wildcard for HasMany/BelongsToMany collections
                        if (is_null($value)) {
                            $parts = explode('.', $dbField, 2);
                            $value = data_get($item, $parts[0] . '.*.' . $parts[1]);
                        }
                    } else {
                        $value = $item->$dbField;
                    }

                    if (is_array($value) || $value instanceof \Illuminate\Support\Collection) {
                        // Format array of strings nicely (e.g. roles)
                        $value = collect($value)->filter()->join(', ');
                    } elseif ($value instanceof \Traversable) {
                        $value = json_encode($value);
                    }

                    $row[] = $value;
                }
                fputcsv($file, $row);
            }
            fclose($file);
        };

        $response = response()->stream($callback, 200, $headers);

        if ($request->has('download_token')) {
            $response->headers->setCookie(cookie('download_token', $request->download_token, 1, '/', null, true, false, false, 'None'));
        }

        return $response;
    }

    /**
     * Specialized method to get unique values for filters.
     */
    protected function getFilterOptions(Builder $query, array $columns)
    {
        $options = [];
        $model = $query->getModel();

        foreach ($columns as $column) {
            try {
                if (str_contains($column, '.')) {
                    [$relation, $col] = explode('.', $column);
                    $relationMethod = \Illuminate\Support\Str::camel($relation);
                    if (method_exists($model, $relationMethod)) {
                        $options[$column] = $model->{$relationMethod}()->getRelated()
                            ->newQuery()->distinct()->pluck($col)->sort()->values();
                    }
                } else {
                    $options[$column] = $query->clone()->distinct()->pluck($column)->sort()->values();
                }
            } catch (\Exception $e) {
                $options[$column] = [];
            }
        }

        return response()->json($options);
    }
}
