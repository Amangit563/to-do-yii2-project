<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "todo".
 *
 * @property int $id
 * @property string $name
 * @property int $category_id
 * @property string $created_at
 *
 * @property Category $category
 */
class Todo extends ActiveRecord
{
    public static function tableName()
    {
        return 'todo'; // ya 'todos' agar aapke DB me plural hai
    }

    public function rules()
    {
        return [
            [['name', 'category_id'], 'required'],
            [['category_id'], 'integer'],
            [['created_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function fields()
    {
        $fields = parent::fields();

        // agar tumhe sirf category_id chahiye to ye by default aa jayega
        return $fields;
    }

    public function extraFields()
    {
        return ['category'];  // 👈 yeh relation ko expand allow karega
    }
}
