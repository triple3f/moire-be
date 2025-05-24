<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class FilterHelper
{
    public static function filterAndPaginate($query, Request $request, array $statusMap = [], string $statusField = 'status')
    {
        $limit = (int) $request->query('limit', 10);
        $page = (int) $request->query('page', 1);
        $sort = $request->query('sort');
        $search = $request->query('search');
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        // Ambil parameter lain yang bisa jadi filter kolom
        $filters = $request->except(['page', 'limit', 'sort', 'deleted_by_id', 'search', 'startDate', 'endDate']);

        // General search
        if (!empty($search)) {
            $query->where(function ($q) use ($search, $query) {
                $columns = $query->getModel()->getFillable();
                foreach ($columns as $column) {
                    if (!in_array($column, ['created_at', 'updated_at'])) {
                        $q->orWhere($column, 'LIKE', '%' . $search . '%');
                    }
                }
            });
        }

        // Specific column filters
        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                if ($key === 'created_at') {
                    try {
                        $date = Carbon::createFromFormat('d-m-Y', $value)->format('Y-m-d');
                        $query->whereDate($key, $date);
                    } catch (\Exception $e) {
                        // Invalid date format, skip
                    }
                } elseif ($key === $statusField) {
                    // Allow filter by status name or ID
                    $statusId = is_numeric($value) ? (int) $value : ($statusMap[$value] ?? null);
                    if ($statusId !== null) {
                        $query->where('status', $statusId);
                    }
                } else {
                    $query->where($key, 'LIKE', '%' . $value . '%');
                }
            }
        }

        // Date range filter for created_at
        self::applyDateRangeFilter($query, $startDate, $endDate);

        // Soft delete protection
        $table = $query->getModel()->getTable();
        $query->whereNull($table . '.deleted_by_id');

        // Sorting
        if ($sort) {
            self::applySorts($query, $sort);
        }

        // Pagination
        $total = $query->count();
        $offset = ($page - 1) * $limit;
        $data = $query->offset($offset)->limit($limit)->get();

        return [
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'totalData' => $total,
                'totalPage' => (int) ceil($total / $limit),
                'totalPerPage' => $limit,
            ],
        ];
    }


    /**
     * Apply sorting to the query based on the sort string.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $sort
     * @return void
     */
    private static function applySorts($query, $sort)
    {
        $sorts = explode(',', $sort);
        foreach ($sorts as $sortField) {
            $sortField = trim($sortField);
            if ($sortField === '') {
                continue;
            }
            $direction = 'asc';
            if (substr($sortField, 0, 1) === '-') {
                $direction = 'desc';
                $sortField = substr($sortField, 1);
            }
            if ($sortField !== '') {
                $query->orderBy($sortField, $direction);
            }
        }
    }

    /**
     * Apply date range filter for created_at column.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $startDate
     * @param string|null $endDate
     * @return void
     */
    private static function applyDateRangeFilter($query, $startDate, $endDate)
    {
        try {
            if ($startDate && $endDate) {
                $start = Carbon::createFromFormat('d-m-Y', $startDate)->startOfDay();
                $end = Carbon::createFromFormat('d-m-Y', $endDate)->endOfDay();
                $query->whereBetween('created_at', [$start, $end]);
            } elseif ($startDate) {
                $start = Carbon::createFromFormat('d-m-Y', $startDate)->startOfDay();
                $query->where('created_at', '>=', $start);
            } elseif ($endDate) {
                $end = Carbon::createFromFormat('d-m-Y', $endDate)->endOfDay();
                $query->where('created_at', '<=', $end);
            }
        } catch (\Exception $e) {
            // Optional: log error or silently ignore invalid dates
        }
    }
}
