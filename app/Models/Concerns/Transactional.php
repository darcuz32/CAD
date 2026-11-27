<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use RuntimeException;
use Throwable;

/**
 * Transacciones para los modelos: el servicio indica el trabajo y el mensaje si la transacción no se completa.
 */
trait Transactional
{
    /**
     * Ejecuta el trabajo dentro de una transacción. Si algo falla, deshace y relanza la excepción;
     * si la transacción no se completa, lanza un RuntimeException con el mensaje indicado.
     *
     * @template T
     *
     * @param callable(): T $work
     *
     * @return T
     *
     * @throws RuntimeException
     */
    public function transaction(callable $work, string $failMessage): mixed
    {
        $this->db->transStart();

        try {
            $result = $work();
        } catch (Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        $this->db->transComplete();

        if (! $this->db->transStatus()) {
            throw new RuntimeException($failMessage);
        }

        return $result;
    }
}
