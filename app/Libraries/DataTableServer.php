<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\HTTP\RequestInterface;

/**
 * Server-side processing for DataTables (https://datatables.net/manual/server-side).
 *
 * Usage:
 *
 *     $table = new DataTableServer(
 *         db_connect()->table('users')->select('id, username'),
 *         columns:    ['id' => 'id', 'username' => 'username'],  // DataTables `data` key => SQL column
 *         searchable: ['username'],                               // keys matched by the global search box
 *     );
 *
 *     return $this->response->setJSON($table->process($this->request, fn (array $row) => $row));
 *
 * Only keys listed in $columns can be sorted, so client input never reaches SQL directly.
 */
class DataTableServer
{
    /** Upper limit for one page, protects against `length=-1` or huge values. */
    public int $maxLength = 100;

    /**
     * @param BaseBuilder           $builder    Base query (select/joins/where), without order or limit
     * @param array<string, string> $columns    Column key (as sent by DataTables in columns[i][data]) => SQL expression
     * @param list<string>          $searchable Column keys used by the global search
     */
    public function __construct(
        protected BaseBuilder $builder,
        protected array $columns,
        protected array $searchable = [],
    ) {
    }

    /**
     * @param callable(array<string, mixed>): array<string, mixed>|null $mapRow Optional per-row transform
     *
     * @return array{draw: int, recordsTotal: int, recordsFiltered: int, data: list<array<string, mixed>>}
     */
    public function process(RequestInterface $request, ?callable $mapRow = null): array
    {
        $params = $request->getMethod() === 'POST' ? $request->getPost() : $request->getGet();

        $draw   = (int) ($params['draw'] ?? 0);
        $start  = max(0, (int) ($params['start'] ?? 0));
        $length = (int) ($params['length'] ?? 10);
        $length = ($length < 1 || $length > $this->maxLength) ? $this->maxLength : $length;
        $search = trim((string) ($params['search']['value'] ?? ''));

        $total = (clone $this->builder)->countAllResults();

        $query = clone $this->builder;

        if ($search !== '' && $this->searchable !== []) {
            $query->groupStart();
            foreach ($this->searchable as $key) {
                if (isset($this->columns[$key])) {
                    $query->orLike($this->columns[$key], $search);
                }
            }
            $query->groupEnd();
        }

        $filtered = $search === '' ? $total : (clone $query)->countAllResults();

        foreach ((array) ($params['order'] ?? []) as $order) {
            $index = (int) ($order['column'] ?? -1);
            $key   = (string) ($params['columns'][$index]['data'] ?? '');
            $dir   = strtolower((string) ($order['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';

            if ($key !== '' && isset($this->columns[$key]) && ($params['columns'][$index]['orderable'] ?? 'true') !== 'false') {
                $query->orderBy($this->columns[$key], $dir, false);
            }
        }

        $rows = $query->limit($length, $start)->get()->getResultArray();

        if ($mapRow !== null) {
            $rows = array_map($mapRow, $rows);
        }

        return [
            'draw'            => $draw,
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => array_values($rows),
        ];
    }
}
