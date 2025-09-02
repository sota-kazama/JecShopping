<?php
require_once './helpers/CartDAO.php';
require_once './helpers/MemberDAO.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (empty($_SESSION['member'])) {
    header('Location:login.php');
    exit;
}

$member = $_SESSION['member'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {

        $goodscode = $_POST['goodscode'];
        $num      = $_POST['num'];

        $cartDAO = new CartDAO();
        $cartDAO->insert($member->memberid, $goodscode, $num);
    }

    // 「変更」ボタンがクリックされたとき
    else if(isset($_POST['change'])){
        //変更すう商品コードと数量を受け取る
        $goodscode = $_POST['goodscode'];
        $num      = $_POST['num'];

        //BDの数量を変更する
        $cartDAO = new CartDAO();
        $cartDAO->update($member->memberid, $goodscode, $num);

    }

    //「削除」ボタンがクリックされたとき
    else if(isset($_POST['delete'])){
        //削除する商品コードを受け取る
        $goodscode = $_POST['goodscode'];

        //DBの商品を削除する
        $cartDAO = new CartDAO();
        $cartDAO->delete($member->memberid, $goodscode);
    }


    header("Location:" .$_SERVER['PHP_SELF']);
    exit;
}

$cartDAO = new CartDAO();
$cart_list = $cartDAO->get_cart_by_memberid($member->memberid);
?>



<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>ショッピングカート</title>
    </head>

    <body>
        <?php include "header.php" ?>

        <?php if (empty($cart_list)) : ?>
        <p>カートに商品がありません。</p>
        <?php else: ?>
        <?php foreach ($cart_list as $cart) : ?>
        <table>
            <tr>
                <td rowspan="4"><img src="images/goods/<?= ($cart->goodsimage) ?>"</td>

                <td><?= $cart->goodsname ?></td>
            </tr>

            <tr>
                <td><?= $cart->detail ?></td>
            </tr>

            <tr>
                <td><?= $cart->price ?></td>
            </tr>

            <tr>
                <td>
                    <form method="post" action="cart.php">
                        数量
                        <input type="text" name="num" value="<?= $cart->num ?>" />
                        <input type="hidden" name="goodscode" value="<?= $cart->goodscode ?>" />
                        <input type="submit" name="change" value="変更" />

                        <input type="submit" name="delete" value="削除" />
                    </form>
                </td>
            </tr>
        </table>
        <hr />
        <?php endforeach; ?>
        <form method="post" action="buy.php">
            <button type="submit">商品を購入する</button>
        </form>
        <?php endif; ?>
    </body>
</html>
