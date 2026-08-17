<?php
// ユーザークラスの定義
class User
{
    public $name;
    public $age;
    public function __construct($name, $age)
    {
        $this->name = $name;
        $this->age = $age;
    }

    // 自己紹介メソッド
    public function introduce()
    {
        echo "こんにちは、私の名前は{$this->name}です。{$this->age}歳です。<br>";
    }

    // 成人判定
    public function isAdult()
    {
        return $this->age >= 18;
    }
}


//ユーザー作成
$user1 = new User("田中太郎", 25);
$user2 = new User("佐藤花子", 17);
$user3 = new User("鈴木一郎", 30);


//自己紹介
echo "<h2>自己紹介</h2>";
$user1->introduce();
$user2->introduce();
$user3->introduce();


// 成人判定
echo "<h2>成人判定</h2>";
$users = [$user1, $user2, $user3];
foreach ($users as $user) {
    if ($user->isAdult()) {
        echo "{$user->name}は成人です。<br>";
    } else {
        echo "{$user->name}は未成年です。<br>";
    }
}