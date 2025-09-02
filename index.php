<?php
require_once './helpers/GoodsGroupDAO.php';
require_once './helpers/GoodsDAO.php';

//商品分類一覧取得
$goodsGroupDAO = new GoodsGroupDAO();
$goodsGroup_list = $goodsGroupDAO->get_goodsGroup();

$goodsDAO = new GoodsDAO();

//商品分類が選択されたとき
if (isset($_GET['keyword']) && $_GET['keyword'] !== '') {
    // 検索キーワードに一致する商品を取得する
    $keyword = $_GET['keyword'];
    $goods_list = $goodsDAO->get_goods_by_keyword($keyword);
}
//商品分類が選択されたとき
else if (isset($_GET['groupcode'])) {
    // 選択された商品分類の商品を取得する
    $groupcode = $_GET['groupcode'];
    $goods_list = $goodsDAO->get_goods_by_groupcode($groupcode);
} else {
    //おすすめ商品の取得
    $goods_list = $goodsDAO->get_recommend_goods();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>JecShopping</title>
    <link href="css/IndexStyle.css" rel = "stylesheet">
</head>

<body>
    <?php include "header.php"; ?>

    <table id ="goodsgroup">
        <?php foreach ($goodsGroup_list as $goodsgroup) : ?>
            <tr>
                <td>
                    <a href="index.php?groupcode=<?= $goodsgroup->groupcode ?>">
                        <?= $goodsgroup->groupname ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <div id="goodslist">

    <?php
    // 検索結果がある場合に「検索結果：[キーワード]」と表示する
    if (isset($keyword)) {
        // htmlspecialchars()を使ってXSS対策
        echo '<h3>検索結果：' . htmlspecialchars($keyword) . '</h3>';
    }
    ?>
        <?php foreach ($goods_list as $goods) : ?>
            <table align="left" margin-bottom:30px;">
                <tr>
                    <td>
                        <a href="goods.php?goodscode=<?= $goods->goodscode ?>">
                            <img src="images/goods/<?= $goods->goodsimage ?>">
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>
                        <a href="goods.php?goodscode=<?= $goods->goodscode ?>">
                            <?= $goods->goodsname ?>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td>
                        \<?= number_format($goods->price) ?>
                    </td>
                </tr>

                <tr>
                    <td>
                        <?= $goods->recommend ? "おすすめ" : " " ?>
                    </td>
                </tr>

            <table>
        <?php endforeach; ?>
    </div>
</body>

</html>