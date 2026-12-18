<?php
require_once __DIR__ . "/../Dao/RecipesDao.php";
require_once __DIR__ ."/./BaseService.php";
class RecipeService extends BaseService {
    private RecipesDao $dao;

        public function __construct(RecipesDao $recipedao)
    {
    $this->dao=$recipedao;
    }
    public function getall()
    {
        return $this->dao->getALL();
    }
    public function create(recipe $recipe)
    {
        return $this->dao->create($recipe);
    }
    }
    



?>