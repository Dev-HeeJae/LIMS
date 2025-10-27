<?php
/**
 * DB - Simple PHP MySQL Database Class
 * Version 3.1.4
 * 
 * DB is a simple PHP MySQL database class that makes database operations easy.
 * It provides a clean, simple interface for common database operations.
 */

class DB {
    // Default configuration values
    public static $host = 'localhost';
    public static $port = 3306;
    public static $user = 'root';
    public static $password = '';
    public static $db = '';
    public static $encoding = 'utf8';
    
    public static $success_handler = false;
    public static $error_handler = 'db_error_handler';
    public static $throw_exception_on_error = false;
    public static $nonsql_error_handler = 'db_error_handler';
    public static $throw_exception_on_nonsql_error = false;
    public static $nested_transactions = false;
    public static $usenull = true;
    public static $ssl = false;
    public static $connect_options = MYSQLI_CLIENT_COMPRESS;
    
    public static $param_char = '%';
    public static $named_param_seperator = '_';
    public static $prepared_tokens = array();
    public static $last_insert_id = 0;
    public static $num_rows = 0;
    public static $affected_rows = 0;
    public static $current_db = null;
    public static $connection = null;
    
    // Internal variables
    private static $transaction_depth = 0;
    private static $in_transaction = false;
    
    /**
     * Connect to database
     */
    public static function connect($host = null, $user = null, $password = null, $db = null, $port = null, $encoding = null) {
        if ($host === null) $host = self::$host;
        if ($user === null) $user = self::$user;
        if ($password === null) $password = self::$password;
        if ($db === null) $db = self::$db;
        if ($port === null) $port = self::$port;
        if ($encoding === null) $encoding = self::$encoding;
        
        self::$host = $host;
        self::$user = $user;
        self::$password = $password;
        self::$db = $db;
        self::$port = $port;
        self::$encoding = $encoding;
        
        if (self::$ssl) {
            self::$connection = mysqli_init();
            self::$connection->ssl_set(null, null, null, null, null);
            $result = self::$connection->real_connect($host, $user, $password, $db, $port, null, self::$connect_options);
        } else {
            self::$connection = new mysqli($host, $user, $password, $db, $port);
        }
        
        if (self::$connection->connect_error) {
            return self::nonSQLError("Could not connect to database server: " . self::$connection->connect_error);
        }
        
        self::$current_db = $db;
        self::$connection->set_charset($encoding);
        
        return true;
    }
    
    /**
     * Execute a query
     */
    public static function query($query) {
        $args = func_get_args();
        return self::queryHelper($args);
    }
    
    /**
     * Get one row
     */
    public static function queryFirstRow($query) {
        $args = func_get_args();
        $result = self::queryHelper($args);
        if (!$result) return null;
        return $result->fetch_assoc();
    }
    
    /**
     * Get one value
     */
    public static function queryFirstField($query) {
        $args = func_get_args();
        $result = self::queryHelper($args);
        if (!$result) return null;
        $row = $result->fetch_row();
        return $row ? $row[0] : null;
    }
    
    /**
     * Get all rows
     */
    public static function queryAllRows($query) {
        $args = func_get_args();
        $result = self::queryHelper($args);
        if (!$result) return array();
        
        $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }
    
    /**
     * Insert data
     */
    public static function insert($table, $data) {
        $query = "INSERT INTO `$table` SET ";
        $values = array();
        
        foreach ($data as $key => $value) {
            $query .= "`$key` = " . self::$param_char . "key_" . count($values) . ", ";
            $values["key_" . count($values)] = $value;
        }
        
        $query = rtrim($query, ', ');
        return self::query($query, $values);
    }
    
    /**
     * Update data
     */
    public static function update($table, $data, $where, $whereValues = array()) {
        $query = "UPDATE `$table` SET ";
        $values = array();
        
        foreach ($data as $key => $value) {
            $query .= "`$key` = " . self::$param_char . "key_" . count($values) . ", ";
            $values["key_" . count($values)] = $value;
        }
        
        $query = rtrim($query, ', ');
        $query .= " WHERE $where";
        
        $values = array_merge($values, $whereValues);
        return self::query($query, $values);
    }
    
    /**
     * Delete data
     */
    public static function delete($table, $where, $whereValues = array()) {
        $query = "DELETE FROM `$table` WHERE $where";
        return self::query($query, $whereValues);
    }
    
    /**
     * Get last insert ID
     */
    public static function insertId() {
        return self::$last_insert_id;
    }
    
    /**
     * Get affected rows
     */
    public static function affectedRows() {
        return self::$affected_rows;
    }
    
    /**
     * Get number of rows
     */
    public static function numRows() {
        return self::$num_rows;
    }
    
    /**
     * Replace data
     */
    public static function replace($table, $data) {
        $query = "REPLACE INTO `$table` SET ";
        $values = array();
        
        foreach ($data as $key => $value) {
            $query .= "`$key` = " . self::$param_char . "key_" . count($values) . ", ";
            $values["key_" . count($values)] = $value;
        }
        
        $query = rtrim($query, ', ');
        return self::query($query, $values);
    }
    
    /**
     * Debug mode
     */
    public static function debugMode() {
        self::$throw_exception_on_error = true;
    }
    
    /**
     * Get error message
     */
    public static function getError() {
        return self::$connection ? self::$connection->error : '';
    }
    
    /**
     * Get error number
     */
    public static function getErrno() {
        return self::$connection ? self::$connection->errno : 0;
    }
    
    /**
     * SQL evaluation
     */
    public static function sqleval($expression) {
        return new MeekroDB_Literal($expression);
    }
    
    /**
     * Start transaction
     */
    public static function startTransaction() {
        if (self::$in_transaction) {
            if (self::$nested_transactions) {
                self::$transaction_depth++;
                return true;
            } else {
                return self::error("Transaction already started");
            }
        }
        
        self::query("START TRANSACTION");
        self::$in_transaction = true;
        self::$transaction_depth = 1;
        return true;
    }
    
    /**
     * Commit transaction
     */
    public static function commit() {
        if (!self::$in_transaction) {
            return self::error("No transaction started");
        }
        
        if (self::$nested_transactions && self::$transaction_depth > 1) {
            self::$transaction_depth--;
            return true;
        }
        
        self::query("COMMIT");
        self::$in_transaction = false;
        self::$transaction_depth = 0;
        return true;
    }
    
    /**
     * Rollback transaction
     */
    public static function rollback() {
        if (!self::$in_transaction) {
            return self::error("No transaction started");
        }
        
        self::query("ROLLBACK");
        self::$in_transaction = false;
        self::$transaction_depth = 0;
        return true;
    }
    
    /**
     * Helper function for queries
     */
    private static function queryHelper($args) {
        if (count($args) == 0) return false;
        
        $query = $args[0];
        $args = array_slice($args, 1);
        
        // Replace parameters
        $query = self::parseQuery($query, $args);
        
        // Execute query
        $result = self::$connection->query($query);
        
        if (self::$connection->error) {
            return self::error("MySQL Error: " . self::$connection->error . "\nQuery: $query");
        }
        
        self::$last_insert_id = self::$connection->insert_id;
        self::$affected_rows = self::$connection->affected_rows;
        
        if (is_object($result)) {
            self::$num_rows = $result->num_rows;
        } else {
            self::$num_rows = 0;
        }
        
        return $result;
    }
    
    /**
     * Parse query and replace parameters
     */
    private static function parseQuery($query, $args) {
        $param_char = self::$param_char;
        $named_param_seperator = self::$named_param_seperator;
        
        $query = str_replace($param_char, '%', $query);
        
        $i = 0;
        while (($pos = strpos($query, '%', $i)) !== false) {
            $char = $query[$pos + 1];
            
            if ($char == 's') {
                $value = "'" . self::$connection->real_escape_string($args[$i] ?? '') . "'";
            } elseif ($char == 'i') {
                $value = intval($args[$i] ?? 0);
            } elseif ($char == 'd') {
                $value = floatval($args[$i] ?? 0);
            } elseif ($char == 'l') {
                $value = $args[$i] ?? '';
            } else {
                $i++;
                continue;
            }
            
            $query = substr_replace($query, $value, $pos, 2);
            $i = $pos + strlen($value);
        }
        
        return $query;
    }
    
    /**
     * Error handler
     */
    public static function error($message) {
        if (self::$error_handler) {
            call_user_func(self::$error_handler, $message);
        }
        
        if (self::$throw_exception_on_error) {
            throw new Exception($message);
        }
        
        return false;
    }
    
    /**
     * Non-SQL error handler
     */
    public static function nonSQLError($message) {
        if (self::$nonsql_error_handler) {
            call_user_func(self::$nonsql_error_handler, $message);
        }
        
        if (self::$throw_exception_on_nonsql_error) {
            throw new Exception($message);
        }
        
        return false;
    }
}

/**
 * Default error handler
 */
function db_error_handler($params) {
    if (isset($params['query'])) {
        echo "SQL Error: " . $params['error'] . "\nQuery: " . $params['query'];
    } else {
        echo "SQL Error: " . $params['error'];
    }
}

/**
 * MeekroDB Literal class for SQL expressions
 */
class MeekroDB_Literal {
    public $value;
    
    public function __construct($value) {
        $this->value = $value;
    }
    
    public function __toString() {
        return $this->value;
    }
}

/**
 * Initialize DB with connection parameters
 */
function meekrodb_init($host, $user, $password, $db, $port = 3306, $encoding = 'utf8') {
    DB::$host = $host;
    DB::$user = $user;
    DB::$password = $password;
    DB::$db = $db;
    DB::$port = $port;
    DB::$encoding = $encoding;
    
    return DB::connect();
}
?>