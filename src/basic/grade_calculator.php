<?php

$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];

echo "<h1>成績判定システム</h1>";

// 成績を評価する関数
function getGrade($score)
{
    if ($score >= 90) {
        return ["grade" => "A", "status" => "優秀"];
    } elseif ($score >= 80) {
        return ["grade" => "B", "status" => "良好"];
    } elseif ($score >= 70) {
        return ["grade" => "C", "status" => "普通"];
    } elseif ($score >= 60) {
        return ["grade" => "D", "status" => "要努力"];
    } else {
        return ["grade" => "F", "status" => "不合格"];
    }
}


// 成績の集計
$pass_count = 0;
$fail_count = 0;
$total_score = 0;

foreach ($students as $student) {
    $total_score += $student["score"];
    if ($student["score"] >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }
}

$average_score = $total_score / count($students);

// 個別成績の表示
echo "<h2>【個別成績】</h2>";
foreach ($students as $student) {
    $grade_info = getGrade($student["score"]);
    echo "<p>{$student["name"]}: {$student["score"]}点 - 評価{$grade_info["grade"]}</p>";
}

//全体成績の表示
echo "<h2>【全体成績】</h2>";
echo "<p>合格者数: <strong>{$pass_count}人</strong></p>";
echo "<p>不合格者数: <strong>{$fail_count}人</strong></p>";
echo "<p>平均点: <strong>" . number_format($average_score, 2) . "点</strong></p>";