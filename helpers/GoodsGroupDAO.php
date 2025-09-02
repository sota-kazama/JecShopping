<?php
// DB接続設定の読み込み
require_once 'DAO.php';

class GoodsGroup
{
    public int    $groupcode; //商品分類コード
    public string $groupname; //商品分類名
}



class GoodsGroupDAO
{

    public function get_goodsgroup()
    {
        $dbh = DAO::get_db_connect();

        // GoodsGroupテーブルから全データを取得するSQL
        $sql = "SELECT * FROM GoodsGroup";

        //SQLの実行
        $stmt = $dbh->prepare($sql);
        $stmt->execute();

        //取得したデータをGoodsGroupクラスの配列にする
        $data = [];
        while ($row = $stmt->fetchObject('GoodsGroup')) {
            $data[] = $row;
        }

        return $data;
    }
}
