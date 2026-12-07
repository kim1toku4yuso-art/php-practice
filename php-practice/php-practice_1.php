<?php
// Q1 変数と文字列
$name = '安藤';
echo '私の名前は「' . $name . '」です。';
?>


// Q2 四則演算
<?php
$sum = 5 * 4;
echo $sum . "\n";

$sum = $sum / 2;
echo $sum;
?>


// Q3 日付操作
<?php
date_default_timezone_set('Asia/Tokyo');

echo '現在時刻は、' . date('Y年m月d日 H時i分s秒') .'です。';
?>


// Q4 条件分岐-1 if文
<?php
$device = 'mac';

if ($device === 'windows') {
  echo '使用OSはwindowsです。';
} else {
  if ($device ==='mac') {
    echo '使用OSは、macです。';
  } else {
    echo 'どちらでもありません。';
  }
}
?>


// Q5 条件分岐-2 三項演算子
<?php
$age = 20;

echo $age < 18 ? '未成年です。' : '成人です。';
?>

// Q6 配列
<?php
$kanto = ['東京都','神奈川県','栃木県','千葉県','茨城県','群馬県','埼玉県'];

echo $kanto[2] . 'と' . $kanto[3] . 'は関東地方の都道府県です。';
?>


// Q7 連想配列-1
<?php
$kanto = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
];

foreach ($kanto as $city) {
    echo $city . "\n";
}
?>



// Q8 連想配列-2
<?php
$kanto = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
];

foreach ($kanto as $pref => $city) {
    if ($pref === '埼玉県') {
        echo $pref . 'の県庁所在地は、' . $city . 'です。';
    }
}
?>



// Q9 連想配列-3
<?php
$prefs = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
    '愛知県' => '名古屋市',
    '大阪府' => '大阪市',
];

foreach ($prefs as $pref => $city) {
    if ($pref === '愛知県' || $pref === '大阪府') {
        echo $pref . "は関東地方ではありません。\n";
    } else {
        echo $pref . 'の県庁所在地は、' . $city . "です。\n";
    }
}
?>




// Q10 関数-1
<?php
function hello($name)
{
    return $name . "さん、こんにちは。\n";
}

echo hello('金谷');
echo hello('安藤');
?>



// Q11 関数-2
<?php
function calcTaxInPrice($price)
{
    return $price * 1.1;
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);

echo $price . '円の商品の税込価格は' . $taxInPrice . '円です。';
?>


// Q12 関数とif文
<?php
function distinguishNum($num)
{
    if ($num % 2 === 0) {
        return $num . "は偶数です。\n";
    } else {
        return $num . "は奇数です。\n";
    }
}

echo distinguishNum(11);
echo distinguishNum(24);
?>



// Q13 関数とswitch文
<?php
function evaluateGrade($grade)
{
    switch ($grade) {
        case 'A':
        case 'B':
            return "合格です。\n";
        case 'C':
            return "合格ですが追加課題があります。\n";
        case 'D':
            return "不合格です。\n";
        default:
            return "判定不明です。講師に問い合わせてください。\n";
    }
}

echo evaluateGrade('A');
echo evaluateGrade('E');
?>


?>