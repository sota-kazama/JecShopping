<?php
require_once './helpers/MemberDAO.php';
require_once './helpers/CartDAO.php';

//セッションの開始
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


//ログイン中のとき
if (!empty($_SESSION['member'])) {
    //セッション変数の会員情報を取得する
    $member = $_SESSION['member'];

    $cartDAO = new CartDAO();
    $cartItems = $cartDAO->get_cart_by_memberid($member->memberid);

    // 数量の合計を計算
    $cartTotalQuantity = 0;
    foreach ($cartItems as $item) {
        $cartTotalQuantity += $item->num;
    }
}
?>



<header>
    <link href="css/HeaderStyle.css" rel="stylesheet" />
    <div id="logo">
        <img src="images/JecShoppingLogo.svg" alt="jecShopping ロゴ" />
    </div>
    <div id="link">
        <a href="index.php"></a>
        <?php if (isset($member)): ?>
        <form action="index.php" method="get">
            <input
                type="text"
                name="keyword"
                placeholder="商品を検索"
                required
                value="<?= htmlspecialchars($keyword ?? '') ?>"
            />
            <button type="submit">検索</button>
        </form>
        <?= $member->membername; ?>さん
        <a href="logout.php">ログアウト</a>
        <a href="cart.php">カート (<?php echo $cartTotalQuantity ?>)</a>
        <?php else: ?>
        <form action="index.php" method="get">
            <input
                type="text"
                name="keyword"
                placeholder="商品を検索"
                required
                value="<?= htmlspecialchars($keyword ?? '') ?>"
            />
            <button type="submit">検索</button>
        </form>
        <a href="login.php">ログイン</a>
        <?php endif; ?>
    </div>

    <div id="clear">
        <hr />
    </div>
</header>
