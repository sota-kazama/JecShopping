<?php
require_once 'DAO.php';

class SaleDetail{
    public int    $saleno;
    public string $goodscode;
    public int    $num;
}

class SaleDetailDAO{
    public function insert(SaleDetail $datail, PDO $dbh)
    {
        $sql = "INSERT INTO SaleDetail(saleno, goodscode,num)
                VALUES (:saleno, :goodscode, :num)";
        
        $stmt = $dbh->prepare($sql);

        $stmt->bindValue(':saleno', $datail->saleno, PDO::PARAM_INT);
        $stmt->bindValue(':goodscode', $datail->goodscode, PDO::PARAM_STR);
        $stmt->bindValue(':num', $datail->num, PDO::PARAM_INT);



        $stmt->execute();
    }
}