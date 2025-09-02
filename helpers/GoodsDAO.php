<?php
require_once 'DAO.php';

class Goods
{
    public string $goodscode;
    public string $goodsname;
    public int    $price;
    public string $detail;
    public int    $groupcode;
    public bool   $recommend;
    public string $goodsimage;
}

class GoodsDAO
{


    public function get_recommend_goods()
    {
        $dbh = DAO::get_db_connect();

        $sql = "SELECT *
                FROM Goods
                WHERE recommend = 1";

        $stmt = $dbh->prepare($sql);
        $stmt->execute();

        $data = [];
        while ($row = $stmt->fetchObject('Goods')) {
            $data[] = $row;
        }

        return $data;
    }


    //引数の商品分類の商品を取得する
    public function get_goods_by_groupcode(int $groupcode)
    {

        //DBに接続する
        $dbh = DAO::get_db_connect();

        //指定された商品分類の商品を取得するSQL
        $sql = "SELECT *
                FROM Goods
                WHERE groupcode = :groupcode
                ORDER BY recommend DESC";

        $stmt = $dbh->prepare($sql);

        //SQLに変数の値を当てはめる
        $stmt->bindValue(':groupcode', $groupcode, PDO::PARAM_INT);

        //SQLを実行する
        $stmt->execute();

        //取得したデータをGoodsクラスの配列にする
        $data = [];
        while ($row = $stmt->fetchObject('Goods')) {
            $data[] = $row;
        }

        return $data;
    }


    public function get_goods_by_goodscode(string $goodscode)
    {

        //DBに接続する
        $dbh = DAO::get_db_connect();

        //指定された商品分類の商品を取得するSQL
        $sql = "SELECT *
                FROM Goods
                WHERE goodscode = :goodscode";


        $stmt = $dbh->prepare($sql);

        //SQLに変数の値を当てはめる
        $stmt->bindValue(':goodscode', $goodscode, PDO::PARAM_STR);

        //SQLを実行する
        $stmt->execute();

        $goods = $stmt->fetchObject('Goods');

        return $goods;
    }

    public function get_goods_by_keyword(string $keyword)
{
    $dbh = DAO::get_db_connect();

    // 変更後のSQL文
    $sql = "SELECT * FROM Goods WHERE goodsname LIKE ? OR detail LIKE ? ORDER BY recommend DESC";

    $stmt = $dbh->prepare($sql);

    // SQLに変数の値を当てはめる
    $searchKeyword = '%' . $keyword . '%';
    $stmt->bindValue(1, $searchKeyword, PDO::PARAM_STR);
    $stmt->bindValue(2, $searchKeyword, PDO::PARAM_STR);

    // SQLを実行する
    $stmt->execute();

    $data = [];
    while ($row = $stmt->fetchObject('Goods')) {
        $data[] = $row;
    }

    // 取得した結果を返す
    return $data;

}}
