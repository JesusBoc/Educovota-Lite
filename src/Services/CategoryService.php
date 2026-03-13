<?php
namespace App\Services;

class CategoryService extends DatabaseService {
    protected string $tableName = 'categorias';

    public function fetchAll(){
        $data = parent::fetchAll();

        $categories = [];
        foreach($data as $row){
            $id = (int) $row['id'];

            $categories[$id]['nombre'] = (string) $row['nombre'];
        }

        return $categories;
    }
}