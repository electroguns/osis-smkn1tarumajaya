<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DbInsert
{
    /**
     * Create an Eloquent record and fall back to explicit MAX(id)+1 assignment
     * if the backing table was created without AUTO_INCREMENT on its primary key.
     *
     * @template TModel of Model
     * @param  class-string<TModel>  $modelClass
     * @param  array<string, mixed>  $attributes
     * @return TModel
     */
    public static function createResilient(string $modelClass, array $attributes): Model
    {
        try {
            return $modelClass::create($attributes);
        } catch (QueryException $e) {
            $probe = new $modelClass();
            $keyName = $probe->getKeyName();

            if (!self::isMissingPrimaryKeyDefault($e, $keyName)) {
                throw $e;
            }

            $table = $probe->getTable();
            $connection = $probe->getConnectionName();

            Log::warning("Table {$table} missing AUTO_INCREMENT on {$keyName}; retrying with sequential ID.", [
                'error' => $e->getMessage(),
            ]);

            for ($attempt = 1; $attempt <= 3; $attempt++) {
                $nextId = ((int) DB::connection($connection)->table($table)->max($keyName)) + 1;

                /** @var TModel $fallbackModel */
                $fallbackModel = new $modelClass();
                $fallbackModel->fill($attributes);
                $fallbackModel->setAttribute($keyName, $nextId);
                $fallbackModel->setIncrementing(false);

                try {
                    $fallbackModel->save();
                    return $fallbackModel;
                } catch (QueryException $retryEx) {
                    if ($attempt < 3 && self::isDuplicateKey($retryEx)) {
                        continue;
                    }
                    throw $retryEx;
                }
            }

            throw $e;
        }
    }

    private static function isMissingPrimaryKeyDefault(QueryException $e, string $keyName): bool
    {
        $message = $e->getMessage();
        $driverCode = (int) ($e->errorInfo[1] ?? 0);
        $escapedKey = preg_quote($keyName, '/');

        if ($driverCode === 1364 && preg_match("/Field ['\"]?{$escapedKey}['\"]? doesn't have a default value/i", $message)) {
            return true;
        }

        if (preg_match("/Field ['\"]?{$escapedKey}['\"]? does(?:n't| not) have a default value/i", $message)) {
            return true;
        }

        if (preg_match("/NOT NULL constraint failed:\s*[^.\s]+\.{$escapedKey}\b/i", $message)) {
            return true;
        }

        if ((string) $e->getCode() === '23502' && preg_match("/column\s+\"?{$escapedKey}\"?/i", $message)) {
            return true;
        }

        return false;
    }

    private static function isDuplicateKey(QueryException $e): bool
    {
        $driverCode = (int) ($e->errorInfo[1] ?? 0);
        return $driverCode === 1062 || (string) $e->getCode() === '23000';
    }
}
