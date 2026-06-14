<?php

namespace App\Models;
use App\Core\Database;
class Model {
    protected $table;

    public function requette(string $sql, array $data = [])
    {
        $db = Database::getInstance();
        $statement = $db->prepare($sql);
        $statement->execute($data);
        return $statement;
    }

    public function findAll()
    {
        $sql = "SELECT * FROM $this->table";
        return $this->requette($sql, [])->fetchAll();
    }

    public function findById()
    {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        return $this->requette($sql, [$this->id])->fetch();
    }

    public function create()
    {
        $champs = [];
        $params = [];
        $values = [];
        foreach($this as $key => $value){
            if($key !== "table" && isset($value)){                
                $champs[] = $key;
                $params[] = "?";
                $values[] = $value;
            }
        }
        $sChamps = implode(", " , $champs);
        $sParams = implode(", " , $params);
        $sql = "INSERT INTO $this->table ($sChamps) VALUES ($sParams)";
        return $this->requette($sql, $values);
    }

    public function update()
    {
        $champs = [];
        $values = [];
        foreach($this as $key => $value){
            if($key !== "table" && $key !== "id" && isset($value)){                
                $champs[] = "$key = ?";
                $values[] = $value;
            }
        }
        $sChamps = implode(", " , $champs);
        $sql = "UPDATE $this->table SET $sChamps WHERE id = ?";
        $values[] = $this->id;
        return $this->requette($sql, $values);
    }
    public function delete()
    {
        $sql = "DELETE FROM $this->table WHERE ID = ?";
        
        return $this->requette($sql, [$this->id]);
    }
}