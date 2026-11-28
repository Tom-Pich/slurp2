<?php

namespace App\Repository;

abstract class AbstractRepository
{
	private static ?\PDO $pdo = null;
	public \PDO $db;

	 public static function getConnection(): \PDO
    {
        return self::$pdo ??= new \PDO("mysql:host=" . DB_HOST . "; dbname=" . DB_NAME . "; charset=utf8", DB_USER, DB_PASSWORD);
    }

	public function __construct()
	{
		 $this->db = self::getConnection();
	}

	public function beginTransaction(): void
	{
		$this->db->beginTransaction();
	}

	public function commit(): void
	{
		$this->db->commit();
	}

	public function rollBack(): void
	{
		if ($this->db->inTransaction()) $this->db->rollBack();
	}
}
