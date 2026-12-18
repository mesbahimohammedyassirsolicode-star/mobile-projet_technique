<?php
require_once __DIR__ . "/../classes/recipe.php";

class RecipesDao
{
    private $datafile;

    public function __construct()
    {
        $this->datafile = __DIR__ . "/../data/data.json";
    }

    public function readdata()
    {
        $jsondata = file_get_contents($this->datafile);
        if ($jsondata === false) {
            throw new RuntimeException("The data file could not be read");
        }

        $data = json_decode($jsondata, true);
        if (!is_array($data)) {
            throw new RuntimeException("The data file contains invalid JSON");
        }

        return $data;
    }

    public function getALL()
    {
        $data = $this->readdata();
        $recipes = [];

        foreach ($data as $item) {
            $recipes[] = new Recipe(
                $item['id'],
                $item['name'],
                $item['description']
            );
        }

        return $recipes;
    }

    public function create(Recipe $recipe)
    {
        $data = $this->readdata();
        $nextId = count($data) + 1;

        $data[] = [
            "id" => $nextId,
            "name" => $recipe->getName(),
            "description" => $recipe->getDescription()
        ];

        $jsondata = json_encode($data, JSON_PRETTY_PRINT);
        if ($jsondata === false) {
            throw new RuntimeException("The recipes could not be converted to JSON");
        }

        $written = file_put_contents(
            $this->datafile,
            $jsondata,
            LOCK_EX
        );
        if ($written === false) {
            throw new RuntimeException("The data file could not be updated");
        }
    }
}