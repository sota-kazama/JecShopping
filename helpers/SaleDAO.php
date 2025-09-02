<?php
require_once 'DAO.php';
require_once 'CartDAO.php';
require_once 'SaleDetailDAO.php';

class SaleDAO
{
    //Saleテーブルから最新のSaleNoを取得する
    private function get_saleno()
    {
        $dbh = DAO::get_db_connect();

        $sql = "SELECT IDENT_CURRENT('Sale') AS saleno";

        $stmt = $dbh->query($sql);

        $row = $stmt->fetchObject();

        return $row->saleno;
    }

    //DBに購入データを追加する
    public function insert(int $memberid, Array $cart_list)
    {
        $dbh = DAO::get_db_connect();

        //Saleテーブルに購入情報を追加するSQL
        $sql = "INSERT INTO Sale(saledate, memberid)VALUES (:saledate, :memberid)";

        $stmt = $dbh->prepare($sql);

        $saledate = date("Y-m-d H:i:s");

        //SQLに変数の値を当てはめる
        $stmt->bindValue(':memberid', $memberid, PDO::PARAM_INT);
        $stmt->bindValue(':saledate', $saledate, PDO::PARAM_STR);

        //SQLを実行する
        $stmt->execute();

        $saleno = $this->get_saleno();

        $saleDetailDAO = new SaleDetailDAO();

        //カートの商品をSaleDetailテーブルに追加する
        foreach($cart_list as $cart){
            
            $saleDetail = new SaleDetail();

            $saleDetail ->saleno = $saleno;
            $saleDetail ->goodscode = $cart->goodscode;
            $saleDetail ->num = $cart->num;

            $saleDetailDAO->insert($saleDetail,$dbh);
        }
    }
}