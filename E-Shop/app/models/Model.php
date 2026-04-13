<?php

class Model {
    protected static $table;
    protected static $primaryKey = 'id';
    
    public static function all($columns = '*', $orderBy = null, $order = 'ASC') {
        $db = Database::getInstance();
        $table = static::$table;
        
        $sql = "SELECT {$columns} FROM {$table}";
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy} {$order}";
        }
        
        return $db->select($sql);
    }
    
    public static function find($id, $columns = '*') {
        $db = Database::getInstance();
        $table = static::$table;
        $pk = static::$primaryKey;
        
        $sql = "SELECT {$columns} FROM {$table} WHERE {$pk} = ?";
        return $db->selectOne($sql, [$id]);
    }
    
    public static function where($column, $operator, $value = null, $columns = '*') {
        $db = Database::getInstance();
        $table = static::$table;
        
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $sql = "SELECT {$columns} FROM {$table} WHERE {$column} {$operator} ?";
        return $db->selectOne($sql, [$value]);
    }
    
    public static function whereAll($conditions = [], $columns = '*', $orderBy = null, $order = 'ASC') {
        $db = Database::getInstance();
        $table = static::$table;
        
        $where = [];
        $params = [];
        
        foreach ($conditions as $column => $value) {
            if (is_array($value)) {
                $where[] = "{$column} {$value[0]} ?";
                $params[] = $value[1];
            } else {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
        }
        
        $sql = "SELECT {$columns} FROM {$table}";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy} {$order}";
        }
        
        return $db->select($sql, $params);
    }
    
    public static function create($data) {
        $db = Database::getInstance();
        $table = static::$table;
        return $db->insert($table, $data);
    }
    
    public static function update($id, $data) {
        $db = Database::getInstance();
        $table = static::$table;
        $pk = static::$primaryKey;
        
        $db->update($table, $data, "{$pk} = ?", [$id]);
    }
    
    public static function delete($id) {
        $db = Database::getInstance();
        $table = static::$table;
        $pk = static::$primaryKey;
        
        $db->delete($table, "{$pk} = ?", [$id]);
    }
    
    public static function count($conditions = []) {
        $db = Database::getInstance();
        $table = static::$table;
        
        $sql = "SELECT COUNT(*) as count FROM {$table}";
        $params = [];
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $result = $db->selectOne($sql, $params);
        return $result['count'] ?? 0;
    }
    
    public static function paginate($page = 1, $perPage = 10, $conditions = [], $columns = '*', $orderBy = 'id', $order = 'DESC') {
        $db = Database::getInstance();
        $table = static::$table;
        
        $offset = ($page - 1) * $perPage;
        
        $where = [];
        $params = [];
        
        foreach ($conditions as $column => $value) {
            if (is_array($value)) {
                $where[] = "{$column} {$value[0]} ?";
                $params[] = $value[1];
            } else {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
        }
        
        $whereClause = !empty($where) ? " WHERE " . implode(' AND ', $where) : "";
        
        $countSql = "SELECT COUNT(*) as total FROM {$table}{$whereClause}";
        $total = $db->selectOne($countSql, $params)['total'] ?? 0;
        
        $sql = "SELECT {$columns} FROM {$table}{$whereClause} ORDER BY {$orderBy} {$order} LIMIT {$perPage} OFFSET {$offset}";
        $items = $db->select($sql, $params);
        
        return [
            'items' => $items,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    public static function search($query, $columns = ['*'], $searchable = []) {
        $db = Database::getInstance();
        $table = static::$table;
        
        if (empty($searchable)) {
            return [];
        }
        
        $searchConditions = [];
        $params = [];
        
        foreach ($searchable as $column) {
            $searchConditions[] = "{$column} LIKE ?";
            $params[] = "%{$query}%";
        }
        
        $whereClause = implode(' OR ', $searchConditions);
        $cols = implode(', ', $columns);
        
        $sql = "SELECT {$cols} FROM {$table} WHERE {$whereClause}";
        return $db->select($sql, $params);
    }
}
