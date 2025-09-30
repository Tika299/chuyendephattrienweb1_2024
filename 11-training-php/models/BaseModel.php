<?php
require_once 'configs/database.php';

abstract class BaseModel
{
    protected static $_connection;

    public function __construct()
    {
        if (!isset(self::$_connection)) {
            self::$_connection = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
            if (self::$_connection->connect_errno) {
                printf("Connect failed");
                exit();
            }
        }
    }

    /**
     * Prepare statement
     * @param $sql
     */
    protected function prepare($sql)
    {
        return self::$_connection->prepare($sql);
    }

    /**
     * Execute select statement and fetch results
     * @param $stmt
     * @return array
     */
    protected function executeSelect($stmt)
    {
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        return $rows;
    }

    /**
     * Execute non-select statement
     * @param $stmt
     * @return bool
     */
    protected function execute($stmt)
    {
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    /**
     * Query in database
     * @param $sql
     */
    protected function query($sql)
    {
        $result = self::$_connection->query($sql);
        return $result;
    }

    /**
     * Select statement
     * @param $sql
     */
    protected function select($sql)
    {
        $result = $this->query($sql);
        $rows = [];
        if (!empty($result)) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    /**
     * Delete statement
     * @param $sql
     * @return mixed
     */
    protected function delete($sql)
    {
        $result = $this->query($sql);
        return $result;
    }

    /**
     * Update statement
     * @param $sql
     * @return mixed
     */
    protected function update($sql)
    {
        $result = $this->query($sql);
        return $result;
    }

    /**
     * Insert statement
     * @param $sql
     */
    protected function insert($sql)
    {
        $result = $this->query($sql);
        return $result;
    }
}
