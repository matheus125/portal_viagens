<?php

namespace Hcode\DB;

class Sql
{

	const HOSTNAME = "127.0.0.1";
	const USERNAME = "root";
	const PASSWORD = "#Wiccan13#";
	const DBNAME = "crud_passagens";

	private $conn;

	public function __construct()
	{
		$this->conn = new \PDO(
			"mysql:dbname=" . Sql::DBNAME . ";host=" . Sql::HOSTNAME,
			Sql::USERNAME,
			Sql::PASSWORD,
			array(\PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4")
		);

		// Se quiser garantir:
		$this->conn->exec("SET NAMES 'utf8mb4'");
	}

	private function setParams($statement, $parameters = array())
	{
		foreach ($parameters as $key => $value) {
			$this->bindParam($statement, $key, $value);
		}
	}

	private function bindParam($statement, $key, $value)
	{
		$statement->bindParam($key, $value);
	}

	public function query($rawQuery, $params = array())
	{
		$stmt = $this->conn->prepare($rawQuery);
		$this->setParams($stmt, $params);
		$stmt->execute();
	}

	public function lastInsertId(): string
	{
		return $this->conn->lastInsertId();
	}

	public function beginTransaction(): void
	{
		$this->conn->beginTransaction();
	}

	public function commit(): void
	{
		$this->conn->commit();
	}

	public function rollBack(): void
	{
		if ($this->conn->inTransaction()) {
			$this->conn->rollBack();
		}
	}

	public function select($rawQuery, $params = array()): array
	{
		$stmt = $this->conn->prepare($rawQuery);
		$this->setParams($stmt, $params);
		$stmt->execute();
		return $stmt->fetchAll(\PDO::FETCH_ASSOC);
	}
}
